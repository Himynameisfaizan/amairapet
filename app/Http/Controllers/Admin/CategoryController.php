<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Category;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CategoryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));

        $categories = Category::with('parent:id,categories')
            ->withCount('products')
            ->when($search !== '', fn ($q) => $q->where('categories', 'like', "%{$search}%"))
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.categories.index', compact('categories', 'search'));
    }

    public function create(): View
    {
        $parents = Category::whereNull('parent_id')->orderBy('categories')->get();

        return view('admin.categories.form', [
            'category' => new Category(),
            'parents' => $parents,
        ]);
    }

    public function store(Request $request, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateCategory($request, null);
        $data['cate_id'] = random_int(10000, 99999);
        $data['added_on'] = now()->format('Y-m-d H:i:s');

        if ($request->hasFile('image')) {
            $data['image'] = $uploader->uploadImage($request->file('image'), 'uploads/categories', 1000);
        }

        $category = Category::create($data);
        AdminAuditLog::record('category_created', null, Category::class, $category->id);

        return redirect()->route('admin.categories.index')->with('success', 'Category successfully create ho gayi.');
    }

    public function edit(Category $category): View
    {
        $parents = Category::where('id', '!=', $category->id)
            ->whereNull('parent_id')
            ->orderBy('categories')
            ->get();

        return view('admin.categories.form', compact('category', 'parents'));
    }

    public function update(Request $request, Category $category, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateCategory($request, $category->id);

        if ($request->hasFile('image')) {
            $uploader->deleteFile($category->image);
            $data['image'] = $uploader->uploadImage($request->file('image'), 'uploads/categories', 1000);
        }

        $category->update($data);
        AdminAuditLog::record('category_updated', null, Category::class, $category->id);

        return redirect()->route('admin.categories.index')->with('success', 'Category update ho gayi.');
    }

    public function destroy(Category $category, SecureUploadService $uploader): RedirectResponse
    {
        $id = $category->id;
        $uploader->deleteFile($category->image);
        $category->delete();

        AdminAuditLog::record('category_deleted', null, Category::class, $id);

        return back()->with('success', 'Category delete ho gayi.');
    }

    private function validateCategory(Request $request, ?int $ignoreId): array
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $slug = Str::slug((string) ($request->input('slug_url') ?: $request->input('categories')));
        $request->merge(['slug_url' => $slug]);

        $validated = $request->validate([
            'categories' => ['required', 'string', 'max:255'],
            'slug_url' => [
                'required',
                'string',
                'max:255',
                Rule::unique('categories', 'slug_url')->ignore($ignoreId),
            ],
            'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
            'description' => ['nullable', 'string', 'max:2000'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
            'image' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_desc' => ['nullable', 'string', 'max:500'],
            'meta_key' => ['nullable', 'string', 'max:1000'],
            'schema_markup' => ['nullable', 'json'],
        ], [
            'schema_markup.json' => 'Schema markup valid JSON hona chahiye.',
        ]);

        unset($validated['image']);
        $validated['status'] = $request->boolean('status', true);
        $validated['display_order'] = (int) ($validated['display_order'] ?? 0);

        return $validated;
    }
}
