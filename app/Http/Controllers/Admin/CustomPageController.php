<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CustomPage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class CustomPageController extends Controller
{
    /**
     * List all custom / location SEO pages in Admin Panel.
     */
    public function index(Request $request)
    {
        $search = trim((string) $request->query('q', ''));
        $status = $request->query('status', '');

        $pages = CustomPage::query()
            ->when($search !== '', function ($q) use ($search) {
                $q->where(function ($w) use ($search) {
                    $w->where('page_title', 'like', "%{$search}%")
                      ->orWhere('slug_url', 'like', "%{$search}%")
                      ->orWhere('breadcrumb_title', 'like', "%{$search}%");
                });
            })
            ->when($status !== '' && in_array($status, ['0', '1'], true), fn ($q) => $q->where('status', (int) $status))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.custom-pages.index', compact('pages', 'search', 'status'));
    }

    /**
     * Show Create Custom Page form.
     */
    public function create()
    {
        $page = new CustomPage(['status' => 1]);
        return view('admin.custom-pages.create', compact('page'));
    }

    /**
     * Store newly created Custom / Location SEO Page in `custom_pages`.
     */
    public function store(Request $request)
    {
        $validated = $this->validatePage($request);

        $slug = $this->makeUniqueSlug($validated['slug_url'] ?: $validated['page_title']);
        $imagePath = $this->handleImageUpload($request);

        CustomPage::create([
            'page_title'       => trim($validated['page_title']),
            'subtitle'         => trim((string) ($validated['subtitle'] ?? '')) ?: null,
            'breadcrumb_title' => trim((string) ($validated['breadcrumb_title'] ?? '')) ?: trim($validated['page_title']),
            'slug_url'         => $slug,
            'featured_image'   => $imagePath,
            'content'          => $validated['content'],
            'meta_title'       => trim((string) ($validated['meta_title'] ?? '')) ?: null,
            'meta_desc'        => trim((string) ($validated['meta_desc'] ?? '')) ?: null,
            'meta_key'         => trim((string) ($validated['meta_key'] ?? '')) ?: null,
            'schema_markup'    => trim((string) ($validated['schema_markup'] ?? '')) ?: null,
            'status'           => $request->boolean('status', true) ? 1 : 0,
        ]);

        $this->clearFrontendCaches();

        return redirect()
            ->route('admin.custom-pages.index')
            ->with('success', 'Custom SEO page created successfully! Live URL: /locations/' . $slug);
    }

    /**
     * Show Edit form for an existing Custom Page.
     */
    public function edit(CustomPage $customPage)
    {
        return view('admin.custom-pages.edit', ['page' => $customPage]);
    }

    /**
     * Update an existing Custom Page.
     */
    public function update(Request $request, CustomPage $customPage)
    {
        $validated = $this->validatePage($request, $customPage->id);

        $slug = $this->makeUniqueSlug($validated['slug_url'] ?: $validated['page_title'], $customPage->id);
        $imagePath = $customPage->featured_image;

        if ($request->boolean('remove_image') && $imagePath) {
            $this->deleteOldImage($imagePath);
            $imagePath = null;
        }

        if ($request->hasFile('featured_image')) {
            if ($imagePath) {
                $this->deleteOldImage($imagePath);
            }
            $imagePath = $this->handleImageUpload($request);
        }

        $customPage->update([
            'page_title'       => trim($validated['page_title']),
            'subtitle'         => trim((string) ($validated['subtitle'] ?? '')) ?: null,
            'breadcrumb_title' => trim((string) ($validated['breadcrumb_title'] ?? '')) ?: trim($validated['page_title']),
            'slug_url'         => $slug,
            'featured_image'   => $imagePath,
            'content'          => $validated['content'],
            'meta_title'       => trim((string) ($validated['meta_title'] ?? '')) ?: null,
            'meta_desc'        => trim((string) ($validated['meta_desc'] ?? '')) ?: null,
            'meta_key'         => trim((string) ($validated['meta_key'] ?? '')) ?: null,
            'schema_markup'    => trim((string) ($validated['schema_markup'] ?? '')) ?: null,
            'status'           => $request->boolean('status', false) ? 1 : 0,
        ]);

        $this->clearFrontendCaches();

        return redirect()
            ->route('admin.custom-pages.index')
            ->with('success', 'Custom SEO page updated successfully!');
    }

    /**
     * Quick Active / Draft status toggle.
     */
    public function toggleStatus(CustomPage $customPage)
    {
        $customPage->update(['status' => $customPage->status ? 0 : 1]);
        $this->clearFrontendCaches();

        return back()->with('success', 'Page status updated.');
    }

    /**
     * Soft delete Custom Page.
     */
    public function destroy(CustomPage $customPage)
    {
        $customPage->delete();
        $this->clearFrontendCaches();

        return redirect()
            ->route('admin.custom-pages.index')
            ->with('success', 'Custom page moved to trash.');
    }

    /* ================================================================
       INTERNAL HELPERS
    ================================================================ */

    protected function validatePage(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'page_title'       => ['required', 'string', 'max:255'],
            'subtitle'         => ['nullable', 'string', 'max:255'],
            'breadcrumb_title' => ['nullable', 'string', 'max:255'],
            'slug_url'         => [
                'nullable',
                'string',
                'max:255',
                Rule::unique('custom_pages', 'slug_url')->ignore($ignoreId)->whereNull('deleted_at'),
            ],
            'featured_image'   => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:3072'],
            'content'          => ['required', 'string'],
            'meta_title'       => ['nullable', 'string', 'max:255'],
            'meta_desc'        => ['nullable', 'string', 'max:500'],
            'meta_key'         => ['nullable', 'string', 'max:1000'],
            'schema_markup'    => ['nullable', 'string'],
            'status'           => ['nullable'],
        ]);
    }

    protected function makeUniqueSlug(string $source, ?int $ignoreId = null): string
    {
        $base = Str::slug($source) ?: 'location-page';
        $slug = $base;
        $counter = 2;

        while (
            CustomPage::withTrashed()
                ->where('slug_url', $slug)
                ->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))
                ->exists()
        ) {
            $slug = $base . '-' . $counter;
            $counter++;
        }

        return $slug;
    }

    protected function handleImageUpload(Request $request): ?string
    {
        if (!$request->hasFile('featured_image')) {
            return null;
        }

        $file = $request->file('featured_image');
        $ext  = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $name = 'page_' . Str::uuid()->toString() . '.' . $ext;

        $destDir = public_path('uploads/pages');
        if (!is_dir($destDir)) {
            @mkdir($destDir, 0755, true);
        }

        $file->move($destDir, $name);

        return 'uploads/pages/' . $name;
    }

    protected function deleteOldImage(string $relativePath): void
    {
        $fullPath = public_path(ltrim($relativePath, '/'));
        if (is_file($fullPath)) {
            @unlink($fullPath);
        }
    }

    protected function clearFrontendCaches(): void
    {
        Cache::forget('amaira_global_header_data_v3');
        Cache::forget('amaira_locations_directory_v1');
    }
}
