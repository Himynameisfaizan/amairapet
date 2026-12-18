<?php

namespace App\Http\Controllers;

use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PageController extends Controller
{
    /**
     * Complete Home Page — 100% DB-driven across ALL 10 sections.
     * - Plain-array caching (safe with Laravel 13 unserialize security).
     * - Respects `deleted_at` (soft deletes), `display_order`, `status`, `category_id`, `faqs`, `testimonials`, `pages`.
     * - Instant refresh when APP_DEBUG=true (0s cache), 5 min cache in production.
     */
    public function home()
    {
        $ttlSeconds = (int) env('FRONTEND_CACHE_SECONDS', config('app.debug') ? 0 : 300);

        $loader = function () {
            return [
                'banners'         => $this->getActiveBanners(),
                'hero'            => $this->getHeroFallback(),
                'happy_customers' => $this->getHappyCustomers(),
                'categories'      => $this->getFilterCategories(),
                'featured_breeds' => $this->getFeaturedBreeds(),
                'total_breeds'    => $this->getTotalBreedsCount(),
                'about_us'        => $this->getAboutUs(),
                'testimonials'    => $this->getTestimonials(),
                'gallery_items'   => $this->getGalleryItems(),
                'latest_blogs'    => $this->getLatestBlogs(),
                'faqs'            => $this->getFaqs(),
                'breed_options'   => $this->getBreedDropdownOptions(),
            ];
        };

        $homeData = $ttlSeconds > 0
            ? Cache::remember('amaira_home_full_data_v3', now()->addSeconds($ttlSeconds), $loader)
            : $loader();

        $banners        = collect($homeData['banners'])->map(fn ($row) => (object) $row);
        $hero           = !empty($homeData['hero']) ? (object) $homeData['hero'] : null;
        $happyCustomers = collect($homeData['happy_customers'])->map(fn ($row) => (object) $row);
        $categories     = collect($homeData['categories'])->map(fn ($row) => (object) $row);
        $featuredBreeds = collect($homeData['featured_breeds'])->map(fn ($row) => (object) $row);
        $totalBreeds    = (int) ($homeData['total_breeds'] ?? 0);
        $aboutUs        = !empty($homeData['about_us']) ? (object) $homeData['about_us'] : null;
        $testimonials   = collect($homeData['testimonials'])->map(fn ($row) => (object) $row);
        $galleryItems   = collect($homeData['gallery_items'])->map(fn ($row) => (object) $row);
        $latestBlogs    = collect($homeData['latest_blogs'])->map(fn ($row) => (object) $row);
        $faqs           = collect($homeData['faqs'])->map(fn ($row) => (object) $row);
        $breedOptions   = $homeData['breed_options'] ?? [];

        return view('pages.home', compact(
            'banners',
            'hero',
            'happyCustomers',
            'categories',
            'featuredBreeds',
            'totalBreeds',
            'aboutUs',
            'testimonials',
            'galleryItems',
            'latestBlogs',
            'faqs',
            'breedOptions'
        ));
    }

    /**
     * Debug-Only Live DB & Media Path Health Check (Only works when APP_DEBUG=true)
     * Visit: /db-check to verify exact DB rows & whether uploaded image files exist on disk!
     */
    public function dbCheck()
    {
        abort_unless(config('app.debug'), 404);

        $sampleBanner   = $this->getActiveBanners()[0] ?? null;
        $sampleProduct  = $this->getFeaturedBreeds()[0] ?? null;
        $sampleGallery  = $this->getGalleryItems()[0] ?? null;
        $sampleBlog     = $this->getLatestBlogs()[0] ?? null;
        $headerLogoPath = Schema::hasTable('site_settings')
            ? DB::table('site_settings')->where('setting_key', 'header_logo')->value('setting_value')
            : null;

        return response()->json([
            'database_connected' => true,
            'database_name'      => DB::connection()->getDatabaseName(),
            'counts' => [
                'active_banners'      => count($this->getActiveBanners()),
                'happy_customers'     => count($this->getHappyCustomers()),
                'filter_categories'   => count($this->getFilterCategories()),
                'active_products'     => $this->getTotalBreedsCount(),
                'active_testimonials' => count($this->getTestimonials()),
                'active_gallery'      => count($this->getGalleryItems()),
                'active_blogs'        => count($this->getLatestBlogs()),
                'active_faqs'         => count($this->getFaqs()),
            ],
            'image_checks' => [
                'header_logo' => [
                    'db_value'       => $headerLogoPath,
                    'exists_on_disk' => MediaService::existsOnDisk($headerLogoPath, 'logos'),
                    'resolved_url'   => MediaService::url($headerLogoPath, 'logos'),
                ],
                'sample_banner' => [
                    'db_value'       => $sampleBanner['banner_path'] ?? null,
                    'exists_on_disk' => MediaService::existsOnDisk($sampleBanner['banner_path'] ?? null, 'banners'),
                    'resolved_url'   => MediaService::url($sampleBanner['banner_path'] ?? null, 'banners'),
                ],
                'sample_product' => [
                    'db_value'       => $sampleProduct['pro_img'] ?? null,
                    'exists_on_disk' => MediaService::existsOnDisk($sampleProduct['pro_img'] ?? null, 'products'),
                    'resolved_url'   => MediaService::url($sampleProduct['pro_img'] ?? null, 'products'),
                ],
                'sample_gallery' => [
                    'db_value'       => $sampleGallery['image_path'] ?? null,
                    'exists_on_disk' => MediaService::existsOnDisk($sampleGallery['image_path'] ?? null, 'gallery'),
                    'resolved_url'   => MediaService::url($sampleGallery['image_path'] ?? null, 'gallery'),
                ],
                'sample_blog' => [
                    'db_value'       => $sampleBlog['image'] ?? null,
                    'exists_on_disk' => MediaService::existsOnDisk($sampleBlog['image'] ?? null, 'blogs'),
                    'resolved_url'   => MediaService::url($sampleBlog['image'] ?? null, 'blogs'),
                ],
            ],
            'storage_symlink_exists' => is_link(public_path('storage')) || is_dir(public_path('storage')),
            'public_uploads_exists'  => is_dir(public_path('uploads')),
        ], 200, [], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    }

    /**
     * Handle Inquiry Form -> saves cleanly to `inquiries` table (with product_id, source_page & ip_address).
     */
    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'name'    => ['required', 'string', 'max:120'],
            'phone'   => ['required', 'string', 'min:10', 'max:20'],
            'email'   => ['nullable', 'email', 'max:150'],
            'breed'   => ['nullable', 'string', 'max:150'],
            'message' => ['nullable', 'string', 'max:1500'],
        ], [
            'name.required'  => 'Please enter your name.',
            'phone.required' => 'Please enter a valid 10-digit phone or WhatsApp number.',
        ]);

        $cleanPhone = substr(preg_replace('/\D+/', '', $validated['phone']), -10);
        $breedName  = trim((string) ($validated['breed'] ?? ''));
        $subject    = $breedName !== '' ? "Puppy Inquiry: {$breedName}" : 'General Puppy Inquiry';

        $matchedProductId = null;
        if ($breedName !== '' && Schema::hasTable('products')) {
            $matchedProductId = DB::table('products')
                ->where('pro_name', $breedName)
                ->value('id');
        }

        try {
            if (Schema::hasTable('inquiries')) {
                $payload = [
                    'name'       => trim($validated['name']),
                    'email'      => trim((string) ($validated['email'] ?? '')),
                    'phone'      => $cleanPhone,
                    'subject'    => $subject,
                    'message'    => trim((string) ($validated['message'] ?? '')),
                    'status'     => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn('inquiries', 'product_id')) {
                    $payload['product_id'] = $matchedProductId;
                }
                if (Schema::hasColumn('inquiries', 'source_page')) {
                    $payload['source_page'] = url()->previous();
                }
                if (Schema::hasColumn('inquiries', 'ip_address')) {
                    $payload['ip_address'] = $request->ip();
                }

                DB::table('inquiries')->insert($payload);
            }
        } catch (\Throwable $e) {
            return redirect()
                ->to(url()->previous() . '#inquiry-section')
                ->withInput()
                ->with('inquiry_error', 'Could not submit inquiry right now. Please call or WhatsApp us directly.');
        }

        return redirect()
            ->to(url()->previous() . '#inquiry-section')
            ->with('inquiry_success', 'Thank you, ' . trim($validated['name']) . '! Our Amaira Pet Shop specialist will contact you shortly with live puppy photos & vaccination details.');
    }

    /**
     * About Page
     */
    public function about()
    {
        $aboutArr = $this->getAboutUs();
        $about    = !empty($aboutArr) ? (object) $aboutArr : null;

        return view('pages.about', [
            'about' => $about,
            'seo'   => [
                'meta_title'    => $about->meta_title ?? null,
                'meta_desc'     => $about->meta_desc ?? null,
                'meta_key'      => $about->meta_key ?? null,
                'schema_markup' => $about->schema_markup ?? null,
            ],
        ]);
    }

    /**
     * All Breeds / Search Listing
     */
    public function breeds(Request $request)
    {
        $query = trim((string) $request->query('q', ''));

        $breeds = Schema::hasTable('products')
            ? DB::table('products')
                ->where('status', 1)
                ->when(Schema::hasColumn('products', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
                ->when($query !== '', function ($q) use ($query) {
                    $q->where(function ($inner) use ($query) {
                        $inner->where('pro_name', 'like', "%{$query}%")
                              ->orWhere('brand_name', 'like', "%{$query}%")
                              ->orWhere('temper', 'like', "%{$query}%");
                    });
                })
                ->orderByDesc('id')
                ->paginate(12)
            : collect();

        return view('pages.breeds', [
            'breeds' => $breeds,
            'search' => $query,
            'seo'    => $query !== '' ? [
                'meta_title' => "Search results for \"{$query}\" | Amaira Pet Shop",
                'robots'     => 'noindex, follow',
            ] : [],
        ]);
    }

    /**
     * Single Breed Detail Page
     */
    public function breedDetail(string $slug)
    {
        $q = DB::table('products')
            ->where('slug_url', $slug)
            ->where('status', 1);
        if (Schema::hasColumn('products', 'deleted_at')) {
            $q->whereNull('deleted_at');
        }

        $breed = $q->firstOrFail();

        return view('pages.breed-detail', [
            'breed' => $breed,
            'seo'   => [
                'meta_title'    => $breed->meta_title ?: ($breed->pro_name . ' | Amaira Pet Shop'),
                'meta_desc'     => $breed->meta_desc ?: strip_tags((string) $breed->short_desc),
                'meta_key'      => $breed->meta_key,
                'schema_markup' => $breed->schema_markup,
                'og_type'       => 'product',
                'og_image'      => MediaService::url($breed->pro_img ?? null, 'products'),
            ],
        ]);
    }

    /**
     * Single Category Page (supports both `category_id` & legacy `pro_cate`)
     */
    public function category(string $slug)
    {
        $catQ = DB::table('categories')
            ->where('slug_url', $slug)
            ->where('status', 1);
        if (Schema::hasColumn('categories', 'deleted_at')) {
            $catQ->whereNull('deleted_at');
        }
        $category = $catQ->firstOrFail();

        $prodQ = DB::table('products')->where('status', 1);
        if (Schema::hasColumn('products', 'deleted_at')) {
            $prodQ->whereNull('deleted_at');
        }

        $hasCatId = Schema::hasColumn('products', 'category_id');
        $prodQ->where(function ($w) use ($category, $hasCatId) {
            $w->where('pro_cate', $category->cate_id);
            if ($hasCatId) {
                $w->orWhere('category_id', $category->id);
            }
        });

        $breeds = $prodQ->get();

        return view('pages.category', [
            'category' => $category,
            'breeds'   => $breeds,
            'seo'      => [
                'meta_title'    => $category->meta_title ?: ($category->categories . ' | Amaira Pet Shop'),
                'meta_desc'     => $category->meta_desc,
                'meta_key'      => $category->meta_key,
                'schema_markup' => $category->schema_markup,
            ],
        ]);
    }

    /**
     * Single Blog Detail Page
     */
    public function blogDetail(string $slug)
    {
        $q = DB::table('blogs')
            ->where('slug', $slug)
            ->where('status', 1);
        if (Schema::hasColumn('blogs', 'deleted_at')) {
            $q->whereNull('deleted_at');
        }

        $blog = $q->firstOrFail();

        return view('pages.blog-detail', [
            'blog' => $blog,
            'seo'  => [
                'meta_title'    => $blog->meta_title ?: ($blog->title . ' | Amaira Pet Shop'),
                'meta_desc'     => $blog->meta_desc,
                'meta_key'      => $blog->meta_key,
                'schema_markup' => $blog->schema_markup,
                'og_type'       => 'article',
                'og_image'      => MediaService::url($blog->image ?? null, 'blogs'),
            ],
        ]);
    }

    /* ================================================================
       INTERNAL DATA FETCHERS (100% Plain Arrays, Soft-Delete Aware)
    ================================================================ */

    protected function getActiveBanners(): array
    {
        try {
            if (!Schema::hasTable('banners')) return [];

            $q = DB::table('banners')->where('status', 1);

            if (Schema::hasColumn('banners', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            if (Schema::hasColumn('banners', 'placement')) {
                $q->where('placement', 'hero');
            }

            // Respect scheduled start_date / end_date if populated
            $now = now();
            if (Schema::hasColumn('banners', 'start_date')) {
                $q->where(function ($w) use ($now) {
                    $w->whereNull('start_date')
                      ->orWhere('start_date', '0000-00-00 00:00:00')
                      ->orWhere('start_date', '<=', $now);
                });
            }
            if (Schema::hasColumn('banners', 'end_date')) {
                $q->where(function ($w) use ($now) {
                    $w->whereNull('end_date')
                      ->orWhere('end_date', '0000-00-00 00:00:00')
                      ->orWhere('end_date', '>=', $now);
                });
            }

            $cols = ['id', 'banner_path', 'title', 'description', 'link_url'];
            foreach (['mobile_banner_path', 'subtitle', 'button_text'] as $opt) {
                if (Schema::hasColumn('banners', $opt)) {
                    $cols[] = $opt;
                }
            }

            return $q->orderBy('display_order', 'asc')
                ->orderByDesc('id')
                ->limit(6)
                ->get($cols)
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getHeroFallback(): array
    {
        try {
            if (!Schema::hasTable('hero_section')) return [];

            $q = DB::table('hero_section');
            if (Schema::hasColumn('hero_section', 'status')) {
                $q->where('status', 1);
            }

            $row = $q->orderBy('id', 'asc')->first();
            return $row ? (array) $row : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getHappyCustomers(): array
    {
        $items = [];

        // 1. New Admin Panel `gallery_items` where album = 'happy_customers'
        try {
            if (Schema::hasTable('gallery_items')) {
                $rows = DB::table('gallery_items')
                    ->where('album', 'happy_customers')
                    ->where('status', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('display_order', 'asc')
                    ->orderByDesc('id')
                    ->limit(12)
                    ->get(['id', 'image_path', 'title', 'alt_text'])
                    ->map(fn ($row) => (array) $row)
                    ->all();
                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        // 2. Updated `gallery` table where album = 'happy_customers'
        try {
            if (Schema::hasTable('gallery') && Schema::hasColumn('gallery', 'album')) {
                $rows = DB::table('gallery')
                    ->where('album', 'happy_customers')
                    ->where('status', 1)
                    ->whereNull('deleted_at')
                    ->orderBy('display_order', 'asc')
                    ->orderByDesc('ID')
                    ->limit(12)
                    ->get(['ID as id', 'image_path', 'title', 'alt_text'])
                    ->map(fn ($row) => (array) $row)
                    ->all();
                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        // 3. Legacy `happy_customers` table
        try {
            if (Schema::hasTable('happy_customers') && count($items) < 12) {
                $rows = DB::table('happy_customers')
                    ->where('status', 1)
                    ->orderByDesc('id')
                    ->limit(12 - count($items))
                    ->get(['id', 'image_path'])
                    ->map(fn ($row) => (array) $row)
                    ->all();
                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        return $items;
    }

    protected function getFilterCategories(): array
    {
        try {
            if (!Schema::hasTable('categories')) return [];

            $base = DB::table('categories')->where('status', 1);
            if (Schema::hasColumn('categories', 'deleted_at')) {
                $base->whereNull('deleted_at');
            }

            // Prefer grouped parent categories (cate_id 101-106) if active
            $grouped = (clone $base)
                ->whereBetween('cate_id', [101, 106])
                ->orderBy('display_order', 'asc')
                ->orderBy('cate_id', 'asc')
                ->get(['id', 'cate_id', 'categories', 'slug_url'])
                ->map(fn ($row) => (array) $row)
                ->all();

            if (!empty($grouped)) {
                return $grouped;
            }

            return $base->orderBy('display_order', 'asc')
                ->orderBy('id', 'asc')
                ->limit(8)
                ->get(['id', 'cate_id', 'categories', 'slug_url'])
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getFeaturedBreeds(): array
    {
        try {
            if (!Schema::hasTable('products')) return [];

            $q = DB::table('products')
                ->where('status', 1)
                ->where(function ($w) {
                    $w->whereNull('is_disabled')->orWhere('is_disabled', 0);
                });

            if (Schema::hasColumn('products', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }

            $cols = [
                'id', 'pro_id', 'pro_name', 'brand_name', 'pro_cate',
                'short_desc', 'pro_img', 'slug_url', 'gender', 'age', 'size', 'temper',
            ];
            if (Schema::hasColumn('products', 'category_id')) {
                $cols[] = 'category_id';
            }
            if (Schema::hasColumn('products', 'trending')) {
                $cols[] = 'trending';
            }
            if (Schema::hasColumn('products', 'new_arrival')) {
                $cols[] = 'new_arrival';
            }

            if (Schema::hasColumn('products', 'display_order')) {
                $q->orderBy('display_order', 'asc');
            }

            return $q->orderByDesc('id')
                ->limit(9)
                ->get($cols)
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getTotalBreedsCount(): int
    {
        try {
            if (!Schema::hasTable('products')) return 0;

            $q = DB::table('products')->where('status', 1);
            if (Schema::hasColumn('products', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            return (int) $q->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    /**
     * Reads from `pages` (slug = 'about-us') if updated via CKEditor in new Admin Panel,
     * otherwise seamlessly falls back to `about_us` table.
     */
    protected function getAboutUs(): array
    {
        try {
            if (Schema::hasTable('pages')) {
                $page = DB::table('pages')
                    ->where('slug', 'about-us')
                    ->where('status', 1)
                    ->whereNull('deleted_at')
                    ->first();

                if ($page) {
                    $plainContent = trim(strip_tags((string) ($page->content ?? '')));
                    $isDefaultPlaceholder = stripos($plainContent, 'Update your About Us content from the Admin Panel') !== false;

                    if (!$isDefaultPlaceholder && $plainContent !== '') {
                        return [
                            'title'             => $page->title,
                            'subtitle'          => $page->subtitle,
                            'short_description' => $page->short_description,
                            'content'           => $page->content,
                            'image1'            => $page->image_primary,
                            'image2'            => $page->image_secondary,
                            'image3'            => null,
                            'cta_text'          => null,
                            'cta_link'          => null,
                            'meta_title'        => $page->meta_title,
                            'meta_desc'         => $page->meta_description,
                            'meta_key'          => $page->meta_keywords,
                            'schema_markup'     => $page->schema_markup,
                        ];
                    }
                }
            }

            if (Schema::hasTable('about_us')) {
                $row = DB::table('about_us')->orderBy('id', 'asc')->first();
                return $row ? (array) $row : [];
            }
        } catch (\Throwable $e) {
            return [];
        }

        return [];
    }

    /**
     * Fetches active Testimonials from `testimonials` table (featured first, then display_order).
     */
    protected function getTestimonials(): array
    {
        try {
            if (!Schema::hasTable('testimonials')) return [];

            $q = DB::table('testimonials')->where('status', 1);

            if (Schema::hasColumn('testimonials', 'featured')) {
                $q->orderByDesc('featured');
            }
            if (Schema::hasColumn('testimonials', 'display_order')) {
                $q->orderBy('display_order', 'asc');
            }

            return $q->orderByDesc('test_id')
                ->limit(12)
                ->get()
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Fetches active, NON-DELETED Gallery photos from `gallery_items` + `gallery`.
     */
    protected function getGalleryItems(): array
    {
        $items = [];

        // 1. New Admin Panel `gallery_items` table
        try {
            if (Schema::hasTable('gallery_items')) {
                $rows = DB::table('gallery_items')
                    ->where('status', 1)
                    ->whereNull('deleted_at')
                    ->whereIn('album', ['gallery', 'general'])
                    ->orderBy('display_order', 'asc')
                    ->orderByDesc('id')
                    ->limit(8)
                    ->get(['id', 'image_path', 'title', 'alt_text'])
                    ->map(fn ($row) => (array) $row)
                    ->all();
                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        // 2. Main `gallery` table (strictly filters `status = 1` AND `deleted_at IS NULL`)
        try {
            if (Schema::hasTable('gallery') && count($items) < 8) {
                $q = DB::table('gallery');

                if (Schema::hasColumn('gallery', 'status')) {
                    $q->where('status', 1);
                }
                if (Schema::hasColumn('gallery', 'deleted_at')) {
                    $q->whereNull('deleted_at');
                }
                if (Schema::hasColumn('gallery', 'album')) {
                    $q->whereIn('album', ['general', 'gallery']);
                }
                if (Schema::hasColumn('gallery', 'display_order')) {
                    $q->orderBy('display_order', 'asc');
                }

                $cols = ['ID as id', 'image_name', 'image_path'];
                if (Schema::hasColumn('gallery', 'title'))    $cols[] = 'title';
                if (Schema::hasColumn('gallery', 'alt_text')) $cols[] = 'alt_text';

                $rows = $q->orderByDesc('ID')
                    ->limit(8 - count($items))
                    ->get($cols)
                    ->map(fn ($row) => (array) $row)
                    ->all();

                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        return $items;
    }

    protected function getLatestBlogs(): array
    {
        try {
            if (!Schema::hasTable('blogs')) return [];

            $q = DB::table('blogs')->where('status', 1);
            if (Schema::hasColumn('blogs', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }

            $cols = ['blog_id', 'title', 'slug', 'author', 'image', 'description', 'created_at'];
            if (Schema::hasColumn('blogs', 'excerpt'))      $cols[] = 'excerpt';
            if (Schema::hasColumn('blogs', 'published_at')) $cols[] = 'published_at';

            if (Schema::hasColumn('blogs', 'published_at')) {
                $q->orderByDesc('published_at');
            }

            return $q->orderByDesc('blog_id')
                ->limit(3)
                ->get($cols)
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Fetches active FAQs from `faqs` table (ordered by display_order).
     */
    protected function getFaqs(): array
    {
        try {
            if (!Schema::hasTable('faqs')) return [];

            $q = DB::table('faqs')->where('status', 1);
            if (Schema::hasColumn('faqs', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }

            return $q->orderBy('display_order', 'asc')
                ->orderBy('id', 'asc')
                ->limit(12)
                ->get(['id', 'question', 'answer', 'category'])
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getBreedDropdownOptions(): array
    {
        try {
            if (!Schema::hasTable('products')) return [];

            $q = DB::table('products')->where('status', 1);
            if (Schema::hasColumn('products', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }

            return $q->orderBy('pro_name', 'asc')
                ->pluck('pro_name')
                ->filter()
                ->unique()
                ->values()
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
