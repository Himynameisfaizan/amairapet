<?php

namespace App\Http\Controllers;

use App\Services\MediaService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class PageController extends Controller
{
    /**
     * Cache TTL: 0 seconds in local debug mode, 5 minutes in production.
     */
    protected function cacheTtl(): int
    {
        return (int) env('FRONTEND_CACHE_SECONDS', config('app.debug') ? 0 : 300);
    }

    /**
     * Run cached plain-array closures safely (never caches stdClass/Collections).
     */
    protected function rememberArray(string $key, \Closure $callback): array
    {
        $ttl = $this->cacheTtl();
        return $ttl > 0
            ? Cache::remember($key, now()->addSeconds($ttl), $callback)
            : $callback();
    }

    /**
     * Replace any leftover legacy brand strings in DB text with Amaira Pet Shop.
     */
    protected function cleanBrand(?string $text): string
    {
        if (!$text) return '';
        return str_ireplace(
            ['Kyra Pet Shop', 'Kyra', 'kyrapetshop.in', 'kyrapetshop12@gmail.com'],
            ['Amaira Pet Shop', 'Amaira', parse_url(url('/'), PHP_URL_HOST) ?: 'amairapetshop.com', 'info@amairapet.com'],
            $text
        );
    }

    /* ================================================================
       1. HOME PAGE
    ================================================================ */
    public function home()
    {
        $homeData = $this->rememberArray('amaira_home_full_data_v3', function () {
            return [
                'banners'         => $this->getActiveBanners(),
                'hero'            => $this->getHeroFallback(),
                'happy_customers' => $this->getHappyCustomers(12),
                'categories'      => $this->getFilterCategories(),
                'featured_breeds' => $this->getFeaturedBreeds(9),
                'total_breeds'    => $this->getTotalBreedsCount(),
                'about_us'        => $this->getAboutUs(),
                'testimonials'    => $this->getTestimonials(12),
                'gallery_items'   => $this->getGalleryItems(8),
                'latest_blogs'    => $this->getLatestBlogs(3),
                'faqs'            => $this->getFaqs(),
                'breed_options'   => $this->getBreedDropdownOptions(),
            ];
        });

        return view('pages.home', [
            'banners'        => collect($homeData['banners'])->map(fn ($r) => (object) $r),
            'hero'           => !empty($homeData['hero']) ? (object) $homeData['hero'] : null,
            'happyCustomers' => collect($homeData['happy_customers'])->map(fn ($r) => (object) $r),
            'categories'     => collect($homeData['categories'])->map(fn ($r) => (object) $r),
            'featuredBreeds' => collect($homeData['featured_breeds'])->map(fn ($r) => (object) $r),
            'totalBreeds'    => (int) ($homeData['total_breeds'] ?? 0),
            'aboutUs'        => !empty($homeData['about_us']) ? (object) $homeData['about_us'] : null,
            'testimonials'   => collect($homeData['testimonials'])->map(fn ($r) => (object) $r),
            'galleryItems'   => collect($homeData['gallery_items'])->map(fn ($r) => (object) $r),
            'latestBlogs'    => collect($homeData['latest_blogs'])->map(fn ($r) => (object) $r),
            'faqs'           => collect($homeData['faqs'])->map(fn ($r) => (object) $r),
            'breedOptions'   => $homeData['breed_options'] ?? [],
        ]);
    }

    /* ================================================================
       2. ABOUT US + DROPDOWN PAGES + CONTACT
    ================================================================ */
    public function about()
    {
        $data = $this->rememberArray('amaira_about_page_v1', function () {
            return [
                'about_us'       => $this->getAboutUs(),
                'about_sections' => $this->getAboutSections(),
                'certificates'   => $this->getCertificates(),
                'testimonials'   => $this->getTestimonials(12),
                'total_breeds'   => $this->getTotalBreedsCount(),
            ];
        });

        $aboutUs      = !empty($data['about_us']) ? (object) $data['about_us'] : null;
        $rawMetaTitle = trim((string) ($aboutUs->meta_title ?? ''));
        $safeTitle    = ($rawMetaTitle !== '' && stripos($rawMetaTitle, 'Kisan') === false)
            ? $this->cleanBrand($rawMetaTitle)
            : 'About Amaira Pet Shop | Trusted Pure Breed Puppy Care & Adoption';

        $rawMetaDesc = trim((string) ($aboutUs->meta_desc ?? ''));
        $safeDesc    = $rawMetaDesc !== ''
            ? $this->cleanBrand($rawMetaDesc)
            : 'Discover Amaira Pet Shop — committed to ethical puppy care, original vet vaccination records, live video visits, and lifetime pet parent guidance.';

        return view('pages.about', [
            'aboutUs'       => $aboutUs,
            'aboutSections' => collect($data['about_sections'])->map(fn ($r) => (object) $r),
            'certificates'  => collect($data['certificates'])->map(fn ($r) => (object) $r),
            'testimonials'  => collect($data['testimonials'])->map(fn ($r) => (object) $r),
            'totalBreeds'   => (int) ($data['total_breeds'] ?? 0),
            'seo'           => [
                'meta_title'    => $safeTitle,
                'meta_desc'     => $safeDesc,
                'meta_key'      => $this->cleanBrand($aboutUs->meta_key ?? '') ?: 'about Amaira Pet Shop, trusted pet shop Delhi NCR, pure breed puppies, vaccinated puppies',
                'schema_markup' => $aboutUs->schema_markup ?? null,
            ],
        ]);
    }

    public function healthPromise()
    {
        $data = $this->rememberArray('amaira_health_promise_v1', function () {
            return [
                'certificates' => $this->getCertificates(),
                'faqs'         => $this->getFaqs(),
                'total_breeds' => $this->getTotalBreedsCount(),
            ];
        });

        return view('pages.health-promise', [
            'certificates' => collect($data['certificates'])->map(fn ($r) => (object) $r),
            'faqs'         => collect($data['faqs'])->map(fn ($r) => (object) $r),
            'totalBreeds'  => (int) ($data['total_breeds'] ?? 0),
            'seo'          => [
                'meta_title' => 'Health & Vaccination Promise | Amaira Pet Shop',
                'meta_desc'  => 'Learn how Amaira Pet Shop guarantees healthy, vet-checked, dewormed, and age-vaccinated pure breed puppies with original vaccination cards and lifetime care support.',
                'meta_key'   => 'puppy vaccination schedule India, vet checked puppies, puppy health guarantee, Amaira Pet Shop health promise',
            ],
        ]);
    }

    public function happyParents()
    {
        $data = $this->rememberArray('amaira_happy_parents_v1', function () {
            return [
                'happy_customers' => $this->getHappyCustomers(24),
                'testimonials'    => $this->getTestimonials(18),
                'videos'          => $this->getVideos(12),
                'total_breeds'    => $this->getTotalBreedsCount(),
            ];
        });

        return view('pages.happy-parents', [
            'happyCustomers' => collect($data['happy_customers'])->map(fn ($r) => (object) $r),
            'testimonials'   => collect($data['testimonials'])->map(fn ($r) => (object) $r),
            'videos'         => collect($data['videos'])->map(fn ($r) => (object) $r),
            'totalBreeds'    => (int) ($data['total_breeds'] ?? 0),
            'seo'            => [
                'meta_title' => 'Happy Pet Parents & Verified Google Reviews | Amaira Pet Shop',
                'meta_desc'  => 'Explore real puppy handover photos, verified Google reviews, and smiling dog parent stories from families who chose Amaira Pet Shop.',
                'meta_key'   => 'Amaira Pet Shop reviews, happy dog parents Delhi NCR, verified pet shop testimonials, puppy adoption stories India',
            ],
        ]);
    }

    public function customPage(string $slug)
    {
        $pageData = null;

        if (Schema::hasTable('custom_pages')) {
            $q = DB::table('custom_pages')->where('slug_url', $slug)->where('status', 1);
            if (Schema::hasColumn('custom_pages', 'deleted_at')) $q->whereNull('deleted_at');
            $row = $q->first();
            if ($row) {
                $pageData = (object) [
                    'title'            => $row->page_title,
                    'subtitle'         => $row->subtitle ?? null,
                    'breadcrumb_title' => $row->breadcrumb_title ?: $row->page_title,
                    'slug'             => $row->slug_url,
                    'featured_image'   => $row->featured_image ?? null,
                    'content'          => $row->content,
                    'meta_title'       => $row->meta_title ?? null,
                    'meta_desc'        => $row->meta_desc ?? null,
                    'meta_key'         => $row->meta_key ?? null,
                    'schema_markup'    => $row->schema_markup ?? null,
                    'updated_at'       => $row->updated_at ?? $row->created_at ?? null,
                ];
            }
        }

        if (!$pageData && Schema::hasTable('pages')) {
            $q = DB::table('pages')->where('slug', $slug)->where('status', 1);
            if (Schema::hasColumn('pages', 'deleted_at')) $q->whereNull('deleted_at');
            $row = $q->first();
            if ($row) {
                $pageData = (object) [
                    'title'            => $row->title,
                    'subtitle'         => $row->subtitle ?? null,
                    'breadcrumb_title' => $row->title,
                    'slug'             => $row->slug,
                    'featured_image'   => $row->image_primary ?? null,
                    'content'          => $row->content,
                    'meta_title'       => $row->meta_title ?? null,
                    'meta_desc'        => $row->meta_description ?? null,
                    'meta_key'         => $row->meta_keywords ?? null,
                    'schema_markup'    => $row->schema_markup ?? null,
                    'updated_at'       => $row->updated_at ?? $row->created_at ?? null,
                ];
            }
        }

        abort_if(!$pageData, 404);

        return view('pages.custom-page', [
            'page'           => $pageData,
            'featuredBreeds' => collect($this->getFeaturedBreeds(4))->map(fn ($r) => (object) $r),
            'seo'            => [
                'meta_title'    => ($pageData->meta_title ?: $pageData->title) . ' | Amaira Pet Shop',
                'meta_desc'     => $pageData->meta_desc ?: Str::limit(trim(strip_tags((string) $pageData->content)), 160),
                'meta_key'      => $pageData->meta_key,
                'schema_markup' => $pageData->schema_markup,
                'og_image'      => !empty($pageData->featured_image) ? MediaService::url($pageData->featured_image, 'pages') : null,
            ],
        ]);
    }

    public function contact()
    {
        $data = $this->rememberArray('amaira_contact_page_v1', function () {
            return [
                'breed_options' => $this->getBreedDropdownOptions(),
                'faqs'          => $this->getFaqs(),
                'testimonials'  => $this->getTestimonials(3),
            ];
        });

        return view('pages.contact', [
            'breedOptions' => $data['breed_options'] ?? [],
            'faqs'         => collect($data['faqs'])->map(fn ($r) => (object) $r),
            'testimonials' => collect($data['testimonials'])->map(fn ($r) => (object) $r),
            'seo'          => [
                'meta_title' => 'Contact Amaira Pet Shop | Book a Store Visit or Live Video Call',
                'meta_desc'  => 'Get in touch with Amaira Pet Shop for puppy availability, live WhatsApp video calls, vaccination records, transparent pricing, and store visiting hours.',
                'meta_key'   => 'contact Amaira Pet Shop, Amaira Pet Shop phone number, book puppy video call, pet shop visit Delhi NCR',
            ],
        ]);
    }

    /* ================================================================
       3. GALLERY PAGE (/gallery)
    ================================================================ */
    public function gallery()
    {
        $data = $this->rememberArray('amaira_gallery_page_v1', function () {
            return [
                'puppy_photos'    => $this->getGalleryItems(40),
                'happy_customers' => $this->getHappyCustomers(24),
                'videos'          => $this->getVideos(8),
                'total_breeds'    => $this->getTotalBreedsCount(),
            ];
        });

        return view('pages.gallery', [
            'puppyPhotos'    => collect($data['puppy_photos'])->map(fn ($r) => (object) $r),
            'happyCustomers' => collect($data['happy_customers'])->map(fn ($r) => (object) $r),
            'videos'         => collect($data['videos'])->map(fn ($r) => (object) $r),
            'totalBreeds'    => (int) ($data['total_breeds'] ?? 0),
            'seo'            => [
                'meta_title' => 'Puppy Photo Gallery & Real Family Moments | Amaira Pet Shop',
                'meta_desc'  => 'Explore real photos of our healthy pure breed puppies, smiling dog parent handovers, and adorable store moments at Amaira Pet Shop.',
                'meta_key'   => 'Amaira Pet Shop gallery, puppy photos Delhi NCR, cute dog breeds photos, happy pet parents India',
            ],
        ]);
    }

    /* ================================================================
       4. BLOG LISTING PAGE (/blog)
    ================================================================ */
    public function blog(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $blogs = collect();
        if (Schema::hasTable('blogs')) {
            $q = DB::table('blogs')->where('status', 1);
            if (Schema::hasColumn('blogs', 'deleted_at')) $q->whereNull('deleted_at');

            if ($search !== '') {
                $q->where(function ($w) use ($search) {
                    $w->where('title', 'like', "%{$search}%")
                      ->orWhere('description', 'like', "%{$search}%")
                      ->orWhere('meta_key', 'like', "%{$search}%");
                });
            }

            if (Schema::hasColumn('blogs', 'published_at')) {
                $q->orderByDesc('published_at');
            }
            $blogs = $q->orderByDesc('blog_id')->paginate(9)->withQueryString();
        }

        $popularBreeds = collect($this->getFeaturedBreeds(4))->map(fn ($r) => (object) $r);

        return view('pages.blog', [
            'blogs'         => $blogs,
            'search'        => $search,
            'popularBreeds' => $popularBreeds,
            'seo'           => [
                'meta_title' => $search !== ''
                    ? "Blog Search: \"{$search}\" | Amaira Pet Shop"
                    : 'Dog Care Tips, Diet Guides & Breed Blogs | Amaira Pet Shop',
                'meta_desc'  => 'Read practical guides on dog breeds, puppy diet, potty training, Delhi summer care, and vaccination tips curated by Amaira Pet Shop.',
                'meta_key'   => 'dog care blog India, puppy feeding tips, best dog breeds Delhi, potty training puppy, Amaira Pet Shop blog',
                'robots'     => $search !== '' ? 'noindex, follow' : 'index, follow',
            ],
        ]);
    }

    /* ================================================================
       5. SINGLE BLOG DETAIL PAGE (/blog/{slug})
    ================================================================ */
    public function blogDetail(string $slug)
    {
        $q = DB::table('blogs')->where('slug', $slug)->where('status', 1);
        if (Schema::hasColumn('blogs', 'deleted_at')) $q->whereNull('deleted_at');
        $blog = $q->firstOrFail();

        // Increment view counter safely
        try {
            if (Schema::hasColumn('blogs', 'views_count')) {
                DB::table('blogs')->where('blog_id', $blog->blog_id)->increment('views_count');
            }
        } catch (\Throwable $e) {}

        // Related blogs (excluding current)
        $relatedBlogs = collect();
        try {
            $rq = DB::table('blogs')->where('status', 1)->where('blog_id', '!=', $blog->blog_id);
            if (Schema::hasColumn('blogs', 'deleted_at')) $rq->whereNull('deleted_at');
            $relatedBlogs = $rq->orderByDesc('blog_id')->limit(3)->get();
        } catch (\Throwable $e) {}

        $popularBreeds = collect($this->getFeaturedBreeds(4))->map(fn ($r) => (object) $r);

        $cleanTitle = $this->cleanBrand($blog->meta_title ?: $blog->title);
        $cleanDesc  = $this->cleanBrand($blog->meta_desc ?: Str::limit(trim(strip_tags((string) $blog->description)), 160));
        $cleanKey   = $this->cleanBrand($blog->meta_key ?? '');
        $ogImage    = MediaService::url($blog->image ?? null, 'blogs');

        return view('pages.blog-detail', [
            'blog'          => $blog,
            'relatedBlogs'  => $relatedBlogs,
            'popularBreeds' => $popularBreeds,
            'seo'           => [
                'meta_title'    => $cleanTitle,
                'meta_desc'     => $cleanDesc,
                'meta_key'      => $cleanKey,
                'schema_markup' => $this->cleanBrand($blog->schema_markup ?? ''),
                'og_type'       => 'article',
                'og_image'      => $ogImage,
            ],
        ]);
    }

    /* ================================================================
       6. ALL BREEDS LISTING PAGE (/breeds)
    ================================================================ */
    public function breeds(Request $request)
    {
        $search   = trim((string) $request->query('q', ''));
        $catSlug  = trim((string) $request->query('category', ''));
        $sort     = trim((string) $request->query('sort', 'latest'));

        $allCategories = collect($this->getAllActiveCategories())->map(fn ($r) => (object) $r);
        $activeCategory = $catSlug !== ''
            ? $allCategories->firstWhere('slug_url', $catSlug)
            : null;

        $breeds = collect();
        if (Schema::hasTable('products')) {
            $q = DB::table('products')
                ->where('status', 1)
                ->where(fn ($w) => $w->whereNull('is_disabled')->orWhere('is_disabled', 0));

            if (Schema::hasColumn('products', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }

            if ($search !== '') {
                $q->where(function ($inner) use ($search) {
                    $inner->where('pro_name', 'like', "%{$search}%")
                          ->orWhere('brand_name', 'like', "%{$search}%")
                          ->orWhere('temper', 'like', "%{$search}%")
                          ->orWhere('size', 'like', "%{$search}%");
                });
            }

            if ($activeCategory) {
                $hasCatId = Schema::hasColumn('products', 'category_id');
                $q->where(function ($w) use ($activeCategory, $hasCatId) {
                    $w->where('pro_cate', $activeCategory->cate_id);
                    if ($hasCatId) {
                        $w->orWhere('category_id', $activeCategory->id);
                    }
                });
            }

            match ($sort) {
                'name_asc'  => $q->orderBy('pro_name', 'asc'),
                'name_desc' => $q->orderBy('pro_name', 'desc'),
                default     => $q->orderByDesc('id'),
            };

            $breeds = $q->paginate(12)->withQueryString();
        }

        $totalBreeds = $this->getTotalBreedsCount();

        return view('pages.breeds', [
            'breeds'         => $breeds,
            'categories'     => $allCategories,
            'activeCategory' => $activeCategory,
            'search'         => $search,
            'sort'           => $sort,
            'totalBreeds'    => $totalBreeds,
            'seo'            => $search !== '' ? [
                'meta_title' => "Search results for \"{$search}\" | Amaira Pet Shop",
                'robots'     => 'noindex, follow',
            ] : [
                'meta_title' => $activeCategory
                    ? ($activeCategory->categories . ' Puppies | Amaira Pet Shop')
                    : 'Pure Breed Dog Puppies for Sale in Delhi NCR | Amaira Pet Shop',
                'meta_desc'  => 'Explore vet-checked, vaccinated pure breed puppies at Amaira Pet Shop. Filter by toy, apartment, family, guard, and exotic breeds with transparent health records.',
            ],
        ]);
    }

    /* ================================================================
       7. CATEGORY LISTING PAGE (/category/{slug})
    ================================================================ */
    public function category(string $slug)
    {
        $catQ = DB::table('categories')->where('slug_url', $slug)->where('status', 1);
        if (Schema::hasColumn('categories', 'deleted_at')) $catQ->whereNull('deleted_at');
        $category = $catQ->firstOrFail();

        $prodQ = DB::table('products')
            ->where('status', 1)
            ->where(fn ($w) => $w->whereNull('is_disabled')->orWhere('is_disabled', 0));
        if (Schema::hasColumn('products', 'deleted_at')) $prodQ->whereNull('deleted_at');

        $hasCatId = Schema::hasColumn('products', 'category_id');
        $prodQ->where(function ($w) use ($category, $hasCatId) {
            $w->where('pro_cate', $category->cate_id);
            if ($hasCatId) {
                $w->orWhere('category_id', $category->id);
            }
        });

        $breeds        = $prodQ->orderByDesc('id')->paginate(12);
        $allCategories = collect($this->getAllActiveCategories())->map(fn ($r) => (object) $r);

        return view('pages.category', [
            'category'      => $category,
            'breeds'        => $breeds,
            'allCategories' => $allCategories,
            'seo'           => [
                'meta_title'    => $this->cleanBrand($category->meta_title ?: ($category->categories . ' Puppies | Amaira Pet Shop')),
                'meta_desc'     => $this->cleanBrand($category->meta_desc ?: ('Explore healthy, vaccinated ' . $category->categories . ' puppies at Amaira Pet Shop with original vet records and live video preview.')),
                'meta_key'      => $this->cleanBrand($category->meta_key ?? ''),
                'schema_markup' => $category->schema_markup ?? null,
            ],
        ]);
    }

    /* ================================================================
       8. SINGLE BREED DETAIL PAGE (/breed/{slug})
    ================================================================ */
    public function breedDetail(string $slug)
    {
        $q = DB::table('products')->where('slug_url', $slug)->where('status', 1);
        if (Schema::hasColumn('products', 'deleted_at')) $q->whereNull('deleted_at');
        $breed = $q->firstOrFail();

        // Category badge lookup
        $category = null;
        if (Schema::hasTable('categories')) {
            $category = DB::table('categories')
                ->where(function ($w) use ($breed) {
                    if (!empty($breed->category_id)) $w->where('id', $breed->category_id);
                    if (!empty($breed->pro_cate))    $w->orWhere('cate_id', $breed->pro_cate);
                })
                ->first();
        }

        // Multi-angle gallery images from `product_images`
        $galleryImages = collect();
        if (Schema::hasTable('product_images')) {
            $galleryImages = DB::table('product_images')
                ->whereIn('product_id', array_filter([$breed->id, $breed->pro_id ?? null]))
                ->orderBy('id', 'asc')
                ->get(['id', 'image_path']);
        }

        // Breed videos from `product_videos`
        $breedVideos = collect();
        if (Schema::hasTable('product_videos')) {
            $breedVideos = DB::table('product_videos')
                ->whereIn('product_id', array_filter([$breed->id, $breed->pro_id ?? null]))
                ->orderByDesc('id')
                ->limit(8)
                ->get(['id', 'video_title', 'youtube_url', 'video_code']);
        }

        // Approved breed reviews from `product_reviews`
        $reviews = collect();
        if (Schema::hasTable('product_reviews')) {
            $reviews = DB::table('product_reviews')
                ->whereIn('product_id', array_filter([$breed->id, $breed->pro_id ?? null]))
                ->where('status', 1)
                ->orderByDesc('id')
                ->get(['id', 'reviewer_name', 'rating', 'review_text', 'created_at']);
        }

        // Related breeds (same category first, then latest active breeds)
        $relatedBreeds = collect();
        if (Schema::hasTable('products')) {
            $rq = DB::table('products')
                ->where('status', 1)
                ->where('id', '!=', $breed->id)
                ->where(fn ($w) => $w->whereNull('is_disabled')->orWhere('is_disabled', 0));
            if (Schema::hasColumn('products', 'deleted_at')) $rq->whereNull('deleted_at');

            $sameCat = (clone $rq)
                ->where(function ($w) use ($breed) {
                    if (!empty($breed->category_id)) $w->where('category_id', $breed->category_id);
                    if (!empty($breed->pro_cate))    $w->orWhere('pro_cate', $breed->pro_cate);
                })
                ->orderByDesc('id')
                ->limit(4)
                ->get();

            if ($sameCat->count() < 4) {
                $excludeIds = $sameCat->pluck('id')->push($breed->id)->all();
                $more = (clone $rq)
                    ->whereNotIn('id', $excludeIds)
                    ->orderByDesc('id')
                    ->limit(4 - $sameCat->count())
                    ->get();
                $relatedBreeds = $sameCat->merge($more);
            } else {
                $relatedBreeds = $sameCat;
            }
        }

        $ogImage = MediaService::url($breed->pro_img ?? null, 'products');

        return view('pages.breed-detail', [
            'breed'         => $breed,
            'category'      => $category,
            'galleryImages' => $galleryImages,
            'breedVideos'   => $breedVideos,
            'reviews'       => $reviews,
            'relatedBreeds' => $relatedBreeds,
            'seo'           => [
                'meta_title'    => $this->cleanBrand($breed->meta_title ?: ($breed->pro_name . ' | Amaira Pet Shop')),
                'meta_desc'     => $this->cleanBrand($breed->meta_desc ?: Str::limit(trim(strip_tags((string) $breed->short_desc)), 160)),
                'meta_key'      => $this->cleanBrand($breed->meta_key ?? ''),
                'schema_markup' => $this->cleanBrand($breed->schema_markup ?? ''),
                'og_type'       => 'product',
                'og_image'      => $ogImage,
            ],
        ]);
    }

    /* ================================================================
       9. STORE BREED REVIEW (POST /breed/{slug}/review -> `product_reviews`)
    ================================================================ */
    public function storeBreedReview(Request $request, string $slug)
    {
        $breed = DB::table('products')->where('slug_url', $slug)->where('status', 1)->firstOrFail();

        $validated = $request->validate([
            'reviewer_name'  => ['required', 'string', 'max:100'],
            'reviewer_email' => ['nullable', 'email', 'max:150'],
            'rating'         => ['required', 'integer', 'min:1', 'max:5'],
            'review_text'    => ['required', 'string', 'min:8', 'max:1200'],
        ], [
            'reviewer_name.required' => 'Please enter your name.',
            'review_text.required'   => 'Please write a short review about your experience.',
        ]);

        try {
            if (Schema::hasTable('product_reviews')) {
                DB::table('product_reviews')->insert([
                    'product_id'     => $breed->id,
                    'reviewer_name'  => trim($validated['reviewer_name']),
                    'reviewer_email' => trim((string) ($validated['reviewer_email'] ?? '')),
                    'rating'         => (int) $validated['rating'],
                    'review_text'    => trim($validated['review_text']),
                    'status'         => 0, // Pending admin approval for spam safety
                    'created_at'     => now(),
                ]);
            }
        } catch (\Throwable $e) {
            return redirect(url('/breed/' . $slug) . '#breed-reviews')
                ->withInput()
                ->with('review_error', 'Could not submit your review right now. Please try again.');
        }

        return redirect(url('/breed/' . $slug) . '#breed-reviews')
            ->with('review_success', 'Thank you, ' . trim($validated['reviewer_name']) . '! Your review has been submitted and will appear after quick verification.');
    }

    /* ================================================================
       10. STORE INQUIRY (Home, Contact & Breed Detail Form)
    ================================================================ */
    public function storeInquiry(Request $request)
    {
        $validated = $request->validate([
            'name'            => ['required', 'string', 'max:120'],
            'phone'           => ['required', 'string', 'min:10', 'max:20'],
            'email'           => ['nullable', 'email', 'max:150'],
            'breed'           => ['nullable', 'string', 'max:150'],
            'visit_type'      => ['nullable', 'string', 'max:80'],
            'city'            => ['nullable', 'string', 'max:100'],
            'message'         => ['nullable', 'string', 'max:1500'],
            'redirect_anchor' => ['nullable', 'string', 'max:60'],
        ], [
            'name.required'  => 'Please enter your name.',
            'phone.required' => 'Please enter a valid 10-digit phone or WhatsApp number.',
        ]);

        $cleanPhone = substr(preg_replace('/\D+/', '', $validated['phone']), -10);
        $breedName  = trim((string) ($validated['breed'] ?? ''));
        $visitType  = trim((string) ($validated['visit_type'] ?? ''));
        $city       = trim((string) ($validated['city'] ?? ''));

        $subject = implode(' | ', array_filter([
            $breedName !== '' ? "Breed: {$breedName}" : 'Puppy Inquiry',
            $visitType !== '' ? $visitType : null,
        ]));

        $fullMessage = trim((string) ($validated['message'] ?? ''));
        if ($city !== '') {
            $fullMessage = "City/Area: {$city}" . ($fullMessage !== '' ? "\n" . $fullMessage : '');
        }

        $matchedProductId = ($breedName !== '' && Schema::hasTable('products'))
            ? DB::table('products')->where('pro_name', $breedName)->value('id')
            : null;

        $anchor = preg_replace('/[^a-zA-Z0-9\-_]/', '', (string) ($validated['redirect_anchor'] ?? 'inquiry-section'));
        $target = strtok(url()->previous(), '#') . '#' . ($anchor ?: 'inquiry-section');

        try {
            if (Schema::hasTable('inquiries')) {
                $payload = [
                    'name'       => trim($validated['name']),
                    'email'      => trim((string) ($validated['email'] ?? '')),
                    'phone'      => $cleanPhone,
                    'subject'    => $subject,
                    'message'    => $fullMessage,
                    'status'     => 0,
                    'created_at' => now(),
                    'updated_at' => now(),
                ];

                if (Schema::hasColumn('inquiries', 'product_id'))  $payload['product_id']  = $matchedProductId;
                if (Schema::hasColumn('inquiries', 'source_page')) $payload['source_page'] = strtok(url()->previous(), '#');
                if (Schema::hasColumn('inquiries', 'ip_address'))  $payload['ip_address']  = $request->ip();

                DB::table('inquiries')->insert($payload);
            }
        } catch (\Throwable $e) {
            return redirect($target)->withInput()->with('inquiry_error', 'Could not submit inquiry right now. Please call or WhatsApp us directly.');
        }

        return redirect($target)->with('inquiry_success', 'Thank you, ' . trim($validated['name']) . '! Our Amaira Pet Shop specialist will contact you shortly with live puppy photos & vaccination details.');
    }

    /* ================================================================
       11. DEBUG-ONLY DB & MEDIA HEALTH CHECK (/db-check)
    ================================================================ */
    public function dbCheck()
    {
        abort_unless(config('app.debug'), 404);

        $sampleBanner   = $this->getActiveBanners()[0] ?? null;
        $sampleProduct  = $this->getFeaturedBreeds(1)[0] ?? null;
        $sampleGallery  = $this->getGalleryItems(1)[0] ?? null;
        $sampleBlog     = $this->getLatestBlogs(1)[0] ?? null;
        $headerLogoPath = Schema::hasTable('site_settings')
            ? DB::table('site_settings')->where('setting_key', 'header_logo')->value('setting_value')
            : null;

        return response()->json([
            'database_connected' => true,
            'database_name'      => DB::connection()->getDatabaseName(),
            'counts' => [
                'active_banners'      => count($this->getActiveBanners()),
                'happy_customers'     => count($this->getHappyCustomers(24)),
                'all_categories'      => count($this->getAllActiveCategories()),
                'active_products'     => $this->getTotalBreedsCount(),
                'active_testimonials' => count($this->getTestimonials(20)),
                'active_videos'       => count($this->getVideos(20)),
                'active_gallery'      => count($this->getGalleryItems(40)),
                'active_blogs'        => count($this->getLatestBlogs(20)),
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

    /* ================================================================
       INTERNAL DATA FETCHERS (Plain Arrays Only — 100% Cache-Safe)
    ================================================================ */

    protected function getActiveBanners(): array
    {
        try {
            if (!Schema::hasTable('banners')) return [];
            $q = DB::table('banners')->where('status', 1);
            if (Schema::hasColumn('banners', 'deleted_at')) $q->whereNull('deleted_at');
            if (Schema::hasColumn('banners', 'placement'))  $q->where('placement', 'hero');

            $now = now();
            if (Schema::hasColumn('banners', 'start_date')) {
                $q->where(fn ($w) => $w->whereNull('start_date')->orWhere('start_date', '0000-00-00 00:00:00')->orWhere('start_date', '<=', $now));
            }
            if (Schema::hasColumn('banners', 'end_date')) {
                $q->where(fn ($w) => $w->whereNull('end_date')->orWhere('end_date', '0000-00-00 00:00:00')->orWhere('end_date', '>=', $now));
            }

            $cols = ['id', 'banner_path', 'title', 'description', 'link_url'];
            foreach (['mobile_banner_path', 'subtitle', 'button_text'] as $opt) {
                if (Schema::hasColumn('banners', $opt)) $cols[] = $opt;
            }
            return $q->orderBy('display_order', 'asc')->orderByDesc('id')->limit(6)->get($cols)->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getHeroFallback(): array
    {
        try {
            if (!Schema::hasTable('hero_section')) return [];
            $q = DB::table('hero_section');
            if (Schema::hasColumn('hero_section', 'status')) $q->where('status', 1);
            $row = $q->orderBy('id', 'asc')->first();
            return $row ? (array) $row : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getHappyCustomers(int $limit = 12): array
    {
        $items = [];
        try {
            if (Schema::hasTable('gallery_items')) {
                $rows = DB::table('gallery_items')
                    ->where('album', 'happy_customers')->where('status', 1)->whereNull('deleted_at')
                    ->orderBy('display_order', 'asc')->orderByDesc('id')->limit($limit)
                    ->get(['id', 'image_path', 'title', 'alt_text'])->map(fn ($r) => (array) $r)->all();
                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        try {
            if (Schema::hasTable('gallery') && Schema::hasColumn('gallery', 'album') && count($items) < $limit) {
                $rows = DB::table('gallery')
                    ->where('album', 'happy_customers')->where('status', 1)->whereNull('deleted_at')
                    ->orderBy('display_order', 'asc')->orderByDesc('ID')->limit($limit - count($items))
                    ->get(['ID as id', 'image_path', 'title', 'alt_text'])->map(fn ($r) => (array) $r)->all();
                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        try {
            if (Schema::hasTable('happy_customers') && count($items) < $limit) {
                $rows = DB::table('happy_customers')
                    ->where('status', 1)->orderByDesc('id')->limit($limit - count($items))
                    ->get(['id', 'image_path'])->map(fn ($r) => (array) $r)->all();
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
            if (Schema::hasColumn('categories', 'deleted_at')) $base->whereNull('deleted_at');

            $grouped = (clone $base)
                ->whereBetween('cate_id', [101, 106])
                ->orderBy('display_order', 'asc')->orderBy('cate_id', 'asc')
                ->get(['id', 'cate_id', 'categories', 'slug_url'])->map(fn ($r) => (array) $r)->all();

            if (!empty($grouped)) return $grouped;

            return $base->orderBy('display_order', 'asc')->orderBy('id', 'asc')->limit(8)
                ->get(['id', 'cate_id', 'categories', 'slug_url'])->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getAllActiveCategories(): array
    {
        try {
            if (!Schema::hasTable('categories')) return [];
            $q = DB::table('categories')->where('status', 1);
            if (Schema::hasColumn('categories', 'deleted_at'))    $q->whereNull('deleted_at');
            if (Schema::hasColumn('categories', 'display_order')) $q->orderBy('display_order', 'asc');
            return $q->orderBy('id', 'asc')
                ->get(['id', 'cate_id', 'categories', 'slug_url', 'image'])
                ->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getFeaturedBreeds(int $limit = 9): array
    {
        try {
            if (!Schema::hasTable('products')) return [];
            $q = DB::table('products')->where('status', 1)->where(fn ($w) => $w->whereNull('is_disabled')->orWhere('is_disabled', 0));
            if (Schema::hasColumn('products', 'deleted_at')) $q->whereNull('deleted_at');

            $cols = ['id', 'pro_id', 'pro_name', 'brand_name', 'pro_cate', 'short_desc', 'pro_img', 'slug_url', 'gender', 'age', 'size', 'temper'];
            foreach (['category_id', 'trending', 'new_arrival'] as $opt) {
                if (Schema::hasColumn('products', $opt)) $cols[] = $opt;
            }
            if (Schema::hasColumn('products', 'display_order')) $q->orderBy('display_order', 'asc');

            return $q->orderByDesc('id')->limit($limit)->get($cols)->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getTotalBreedsCount(): int
    {
        try {
            if (!Schema::hasTable('products')) return 0;
            $q = DB::table('products')->where('status', 1);
            if (Schema::hasColumn('products', 'deleted_at')) $q->whereNull('deleted_at');
            return (int) $q->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }

    protected function getAboutUs(): array
    {
        try {
            if (Schema::hasTable('pages')) {
                $page = DB::table('pages')->where('slug', 'about-us')->where('status', 1)->whereNull('deleted_at')->first();
                if ($page) {
                    $plain = trim(strip_tags((string) ($page->content ?? '')));
                    if ($plain !== '' && stripos($plain, 'Update your About Us content from the Admin Panel') === false) {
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

    protected function getAboutSections(): array
    {
        try {
            if (!Schema::hasTable('about_sections')) return [];
            $q = DB::table('about_sections');
            if (Schema::hasColumn('about_sections', 'status'))     $q->where('status', 1);
            if (Schema::hasColumn('about_sections', 'deleted_at')) $q->whereNull('deleted_at');

            return $q->orderBy('section_order', 'asc')
                ->get()
                ->filter(fn ($row) => stripos((string) ($row->content ?? ''), 'Kisan Trading Co.') === false)
                ->map(fn ($r) => (array) $r)
                ->values()
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getCertificates(): array
    {
        try {
            if (!Schema::hasTable('certificates')) return [];
            return DB::table('certificates')->where('status', 1)->orderByDesc('cert_id')->limit(8)
                ->get(['cert_id as id', 'title', 'image'])->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getTestimonials(int $limit = 12): array
    {
        try {
            if (!Schema::hasTable('testimonials')) return [];
            $q = DB::table('testimonials')->where('status', 1);
            if (Schema::hasColumn('testimonials', 'featured'))      $q->orderByDesc('featured');
            if (Schema::hasColumn('testimonials', 'display_order')) $q->orderBy('display_order', 'asc');
            return $q->orderByDesc('test_id')->limit($limit)->get()->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getVideos(int $limit = 12): array
    {
        try {
            if (!Schema::hasTable('videos')) return [];
            return DB::table('videos')->where('status', 1)->orderByDesc('video_id')->limit($limit)
                ->get(['video_id as id', 'title', 'youtube_url', 'video_code', 'section_type'])
                ->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getGalleryItems(int $limit = 8): array
    {
        $items = [];
        try {
            if (Schema::hasTable('gallery_items')) {
                $rows = DB::table('gallery_items')
                    ->where('status', 1)->whereNull('deleted_at')->whereIn('album', ['gallery', 'general'])
                    ->orderBy('display_order', 'asc')->orderByDesc('id')->limit($limit)
                    ->get(['id', 'image_path', 'title', 'alt_text'])->map(fn ($r) => (array) $r)->all();
                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        try {
            if (Schema::hasTable('gallery') && count($items) < $limit) {
                $q = DB::table('gallery');
                if (Schema::hasColumn('gallery', 'status'))        $q->where('status', 1);
                if (Schema::hasColumn('gallery', 'deleted_at'))    $q->whereNull('deleted_at');
                if (Schema::hasColumn('gallery', 'album'))         $q->whereIn('album', ['general', 'gallery']);
                if (Schema::hasColumn('gallery', 'display_order')) $q->orderBy('display_order', 'asc');

                $cols = ['ID as id', 'image_name', 'image_path'];
                if (Schema::hasColumn('gallery', 'title'))    $cols[] = 'title';
                if (Schema::hasColumn('gallery', 'alt_text')) $cols[] = 'alt_text';

                $rows = $q->orderByDesc('ID')->limit($limit - count($items))->get($cols)->map(fn ($r) => (array) $r)->all();
                $items = array_merge($items, $rows);
            }
        } catch (\Throwable $e) {}

        return $items;
    }

    protected function getLatestBlogs(int $limit = 3): array
    {
        try {
            if (!Schema::hasTable('blogs')) return [];
            $q = DB::table('blogs')->where('status', 1);
            if (Schema::hasColumn('blogs', 'deleted_at')) $q->whereNull('deleted_at');

            $cols = ['blog_id', 'title', 'slug', 'author', 'image', 'description', 'created_at'];
            if (Schema::hasColumn('blogs', 'excerpt'))      $cols[] = 'excerpt';
            if (Schema::hasColumn('blogs', 'published_at')) $cols[] = 'published_at';
            if (Schema::hasColumn('blogs', 'published_at')) $q->orderByDesc('published_at');

            return $q->orderByDesc('blog_id')->limit($limit)->get($cols)->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getFaqs(): array
    {
        try {
            if (!Schema::hasTable('faqs')) return [];
            $q = DB::table('faqs')->where('status', 1);
            if (Schema::hasColumn('faqs', 'deleted_at')) $q->whereNull('deleted_at');
            return $q->orderBy('display_order', 'asc')->orderBy('id', 'asc')->limit(12)
                ->get(['id', 'question', 'answer', 'category'])->map(fn ($r) => (array) $r)->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getBreedDropdownOptions(): array
    {
        try {
            if (!Schema::hasTable('products')) return [];
            $q = DB::table('products')->where('status', 1);
            if (Schema::hasColumn('products', 'deleted_at')) $q->whereNull('deleted_at');
            return $q->orderBy('pro_name', 'asc')->pluck('pro_name')->filter()->unique()->values()->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}