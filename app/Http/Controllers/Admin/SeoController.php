<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\SeoMeta;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SeoController extends Controller
{
    public function index(): View
    {
        $pages = SeoMeta::orderBy('id')->get();

        return view('admin.seo.index', compact('pages'));
    }

    public function store(Request $request, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateSeo($request);
        if ($request->hasFile('og_image')) {
            $data['og_image'] = $uploader->uploadImage($request->file('og_image'), 'uploads/seo', 1200);
        }

        $seo = SeoMeta::create($data);
        AdminAuditLog::record('seo_created', null, SeoMeta::class, $seo->id);

        return back()->with('success', 'SEO page entry add ho gayi.');
    }

    public function update(Request $request, SeoMeta $seo, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateSeo($request);

        if ($request->hasFile('og_image')) {
            $uploader->deleteFile($seo->og_image);
            $data['og_image'] = $uploader->uploadImage($request->file('og_image'), 'uploads/seo', 1200);
        }

        $seo->update($data);
        AdminAuditLog::record('seo_updated', null, SeoMeta::class, $seo->id);

        return back()->with('success', "'{$seo->page_name}' ke SEO tags update ho gaye.");
    }

    private function validateSeo(Request $request): array
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $validated = $request->validate([
            'page_name' => ['required', 'string', 'max:100'],
            'route_name' => ['nullable', 'string', 'max:100'],
            'page_url' => ['required', 'string', 'max:150'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_desc' => ['nullable', 'string', 'max:500'],
            'meta_key' => ['nullable', 'string', 'max:1000'],
            'canonical_url' => ['nullable', 'url', 'max:255'],
            'robots' => ['nullable', 'string', 'max:60'],
            'schema_markup' => ['nullable', 'json'],
            'og_image' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
        ], [
            'schema_markup.json' => 'JSON-LD Schema valid JSON hona chahiye.',
        ]);

        unset($validated['og_image']);

        return $validated;
    }
}
