<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Services\HtmlSanitizerService;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $categoryId = $request->input('category_id');
        $status = $request->input('status');

        $products = Product::with('category:id,categories')
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('pro_name', 'like', "%{$search}%")
                    ->orWhere('slug_url', 'like', "%{$search}%")
                    ->orWhere('brand_name', 'like', "%{$search}%");
            }))
            ->when($categoryId, fn ($q) => $q->where('category_id', (int) $categoryId))
            ->when($status !== null && $status !== '', fn ($q) => $q->where('status', (int) $status))
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        $categories = Category::orderBy('categories')->get(['id', 'categories']);

        return view('admin.products.index', compact('products', 'categories', 'search', 'categoryId', 'status'));
    }

    public function create(): View
    {
        $categories = Category::where('status', 1)->orderBy('categories')->get();

        return view('admin.products.form', [
            'product' => new Product(),
            'categories' => $categories,
        ]);
    }

    public function store(Request $request, HtmlSanitizerService $sanitizer, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateProduct($request, null, $sanitizer);
        $data['pro_id'] = random_int(10000, 99999);
        $data['added_on'] = now()->format('M d, Y');

        if ($request->hasFile('pro_img')) {
            $data['pro_img'] = $uploader->uploadImage($request->file('pro_img'), 'uploads/products', 1400);
        }

        $product = Product::create($data);
        $this->storeGalleryImages($request, $product, $uploader);

        AdminAuditLog::record('product_created', null, Product::class, $product->id);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', config('cms.labels.catalog_singular', 'Product') . ' successfully add ho gaya.');
    }

    public function edit(Product $product): View
    {
        $product->load('images');
        $categories = Category::orderBy('categories')->get();

        return view('admin.products.form', compact('product', 'categories'));
    }

    public function update(Request $request, Product $product, HtmlSanitizerService $sanitizer, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateProduct($request, $product->id, $sanitizer);

        if ($request->hasFile('pro_img')) {
            $uploader->deleteFile($product->pro_img);
            $data['pro_img'] = $uploader->uploadImage($request->file('pro_img'), 'uploads/products', 1400);
        }

        $product->update($data);
        $uploadedGallery = $this->storeGalleryImages($request, $product, $uploader);

        AdminAuditLog::record('product_updated', null, Product::class, $product->id, null, [
            'featured_updated' => $request->hasFile('pro_img'),
            'gallery_added' => $uploadedGallery,
        ]);

        return redirect()
            ->route('admin.products.edit', $product)
            ->with('success', config('cms.labels.catalog_singular', 'Product') . ' successfully update ho gaya.');
    }

    public function destroy(Product $product, SecureUploadService $uploader): RedirectResponse
    {
        $id = $product->id;
        $uploader->deleteFile($product->pro_img);
        foreach ($product->images as $img) {
            $uploader->deleteFile($img->image_path);
            $img->delete();
        }
        $product->delete();

        AdminAuditLog::record('product_deleted', null, Product::class, $id);

        return back()->with('success', config('cms.labels.catalog_singular', 'Product') . ' delete ho gaya.');
    }

    public function destroyGalleryImage(ProductImage $image, SecureUploadService $uploader): RedirectResponse
    {
        $uploader->deleteFile($image->image_path);
        $image->delete();

        return back()->with('success', 'Gallery photo remove ho gayi.');
    }

    private function validateProduct(Request $request, ?int $ignoreId, HtmlSanitizerService $sanitizer): array
    {
        $slug = Str::slug((string) ($request->input('slug_url') ?: $request->input('pro_name')));
        $request->merge(['slug_url' => $slug]);

        $validated = $request->validate([
            'pro_name' => ['required', 'string', 'max:255'],
            'slug_url' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'slug_url')->ignore($ignoreId),
            ],
            'brand_name' => ['nullable', 'string', 'max:255'],
            'category_id' => ['nullable', 'integer', 'exists:categories,id'],
            'short_desc' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'mrp' => ['nullable', 'numeric', 'min:0'],
            'selling_price' => ['nullable', 'numeric', 'min:0'],
            'stock' => ['nullable', 'integer', 'min:0'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
            'new_arrival' => ['nullable', 'boolean'],
            'trending' => ['nullable', 'boolean'],
            'pro_img' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,avif,jfif', 'max:5120'],
            'gallery_images' => ['nullable', 'array', 'max:15'],
            'gallery_images.*' => ['file', 'mimes:jpg,jpeg,png,webp,avif,jfif', 'max:5120'],
            'attrs' => ['nullable', 'array'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_desc' => ['nullable', 'string', 'max:2000'],
            'meta_key' => ['nullable', 'string', 'max:2000'],
            'schema_markup' => ['nullable', 'string', 'max:20000'],
        ]);

        $category = ! empty($validated['category_id']) ? Category::find($validated['category_id']) : null;

        $rawAttrs = $request->input('attrs', []);
        $cleanAttrs = [];
        foreach (array_keys(config('cms.catalog_attributes', [])) as $attrKey) {
            if (isset($rawAttrs[$attrKey])) {
                $cleanAttrs[$attrKey] = trim(strip_tags((string) $rawAttrs[$attrKey]));
            }
        }

        // Prevent raw <script> injection inside schema_markup without blocking legacy text
        $safeSchema = isset($validated['schema_markup'])
            ? trim(preg_replace('#</?script[^>]*>#i', '', (string) $validated['schema_markup']))
            : null;

        unset($validated['pro_img'], $validated['gallery_images'], $validated['attrs']);

        return array_merge($validated, [
            'pro_cate' => $category?->cate_id ?? 0,
            'short_desc' => $sanitizer->clean($validated['short_desc'] ?? null),
            'description' => $sanitizer->clean($validated['description'] ?? null),
            'schema_markup' => $safeSchema,
            'status' => $request->boolean('status', true),
            'new_arrival' => $request->boolean('new_arrival', false),
            'trending' => $request->boolean('trending', false),
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'stock' => (int) ($validated['stock'] ?? 0),
            'attributes' => $cleanAttrs,
            'gender' => $cleanAttrs['gender'] ?? null,
            'age' => $cleanAttrs['age'] ?? null,
            'size' => $cleanAttrs['size'] ?? null,
            'temper' => $cleanAttrs['temper'] ?? null,
        ]);
    }

    private function storeGalleryImages(Request $request, Product $product, SecureUploadService $uploader): int
    {
        if (! $request->hasFile('gallery_images')) {
            return 0;
        }

        $hasLegacyImageCol = Schema::hasColumn('product_images', 'image');
        $hasLegacyProIdCol = Schema::hasColumn('product_images', 'pro_id');

        $count = 0;
        foreach ($request->file('gallery_images') as $index => $file) {
            $path = $uploader->uploadImage($file, 'uploads/products', 1400);

            $row = [
                'product_id' => $product->id,
                'image_path' => $path,
                'alt_text' => $product->pro_name,
                'is_primary' => 0,
                'display_order' => $index,
                'created_at' => now(),
                'updated_at' => now(),
            ];

            if ($hasLegacyImageCol) {
                $row['image'] = $path;
            }
            if ($hasLegacyProIdCol) {
                $row['pro_id'] = $product->pro_id ?? $product->id;
            }

            DB::table('product_images')->insert($row);
            $count++;
        }

        return $count;
    }
}