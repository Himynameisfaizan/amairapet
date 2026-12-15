<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class PageController extends Controller
{
    /**
     * Home Page — Fetches Hero Banners, Happy Families, Categories & Featured Puppies
     * Uses plain-array caching so Laravel's unserialize security never throws incomplete object errors.
     */
    public function home()
    {
        $homeData = Cache::remember('amaira_home_part1_data_v1', now()->addMinutes(10), function () {
            return [
                'banners'         => $this->getActiveBanners(),
                'hero'            => $this->getHeroFallback(),
                'happy_customers' => $this->getHappyCustomers(),
                'categories'      => $this->getFilterCategories(),
                'featured_breeds' => $this->getFeaturedBreeds(),
                'total_breeds'    => $this->getTotalBreedsCount(),
            ];
        });

        // Hydrate plain arrays back to objects/collections cleanly
        $banners        = collect($homeData['banners'])->map(fn ($row) => (object) $row);
        $hero           = !empty($homeData['hero']) ? (object) $homeData['hero'] : null;
        $happyCustomers = collect($homeData['happy_customers'])->map(fn ($row) => (object) $row);
        $categories     = collect($homeData['categories'])->map(fn ($row) => (object) $row);
        $featuredBreeds = collect($homeData['featured_breeds'])->map(fn ($row) => (object) $row);
        $totalBreeds    = (int) ($homeData['total_breeds'] ?? 0);

        return view('pages.home', compact(
            'banners',
            'hero',
            'happyCustomers',
            'categories',
            'featuredBreeds',
            'totalBreeds'
        ));
    }

    /**
     * About Page — pulls dynamic meta from `about_us` or falls back to `meta` table
     */
    public function about()
    {
        $about = Schema::hasTable('about_us') ? DB::table('about_us')->first() : null;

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
     * Single Breed Detail Page — full dynamic SEO from `products` table
     */
    public function breedDetail(string $slug)
    {
        $breed = DB::table('products')
            ->where('slug_url', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('pages.breed-detail', [
            'breed' => $breed,
            'seo'   => [
                'meta_title'    => $breed->meta_title ?: ($breed->pro_name . ' | Amaira Pet Shop'),
                'meta_desc'     => $breed->meta_desc ?: strip_tags((string) $breed->short_desc),
                'meta_key'      => $breed->meta_key,
                'schema_markup' => $breed->schema_markup,
                'og_type'       => 'product',
                'og_image'      => !empty($breed->pro_img)
                    ? asset('uploads/' . ltrim($breed->pro_img, '/'))
                    : null,
            ],
        ]);
    }

    /**
     * Single Category Page — full dynamic SEO from `categories` table
     */
    public function category(string $slug)
    {
        $category = DB::table('categories')
            ->where('slug_url', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $breeds = DB::table('products')
            ->where('pro_cate', $category->cate_id)
            ->where('status', 1)
            ->get();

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
     * Single Blog Detail Page — full dynamic SEO from `blogs` table
     */
    public function blogDetail(string $slug)
    {
        $blog = DB::table('blogs')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        return view('pages.blog-detail', [
            'blog' => $blog,
            'seo'  => [
                'meta_title'    => $blog->meta_title ?: ($blog->title . ' | Amaira Pet Shop'),
                'meta_desc'     => $blog->meta_desc,
                'meta_key'      => $blog->meta_key,
                'schema_markup' => $blog->schema_markup,
                'og_type'       => 'article',
                'og_image'      => !empty($blog->image)
                    ? asset('uploads/blogs/' . ltrim($blog->image, '/'))
                    : null,
            ],
        ]);
    }

    /* ================================================================
       INTERNAL DATA FETCHERS (Always return plain arrays for safe cache)
    ================================================================ */

    protected function getActiveBanners(): array
    {
        try {
            if (!Schema::hasTable('banners')) {
                return [];
            }

            return DB::table('banners')
                ->where('status', 1)
                ->orderBy('display_order', 'asc')
                ->orderByDesc('id')
                ->limit(5)
                ->get(['id', 'banner_path', 'title', 'description', 'link_url'])
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getHeroFallback(): array
    {
        try {
            if (!Schema::hasTable('hero_section')) {
                return [];
            }

            $row = DB::table('hero_section')->orderBy('id', 'asc')->first();
            return $row ? (array) $row : [];
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getHappyCustomers(): array
    {
        try {
            if (!Schema::hasTable('happy_customers')) {
                return [];
            }

            return DB::table('happy_customers')
                ->where('status', 1)
                ->orderByDesc('id')
                ->limit(12)
                ->get(['id', 'image_path'])
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getFilterCategories(): array
    {
        try {
            if (!Schema::hasTable('categories')) {
                return [];
            }

            // Prefer grouped categories (cate_id 101-106) if available, otherwise top active categories
            $grouped = DB::table('categories')
                ->where('status', 1)
                ->whereBetween('cate_id', [101, 106])
                ->orderBy('cate_id', 'asc')
                ->get(['id', 'cate_id', 'categories', 'slug_url'])
                ->map(fn ($row) => (array) $row)
                ->all();

            if (!empty($grouped)) {
                return $grouped;
            }

            return DB::table('categories')
                ->where('status', 1)
                ->orderBy('id', 'asc')
                ->limit(6)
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
            if (!Schema::hasTable('products')) {
                return [];
            }

            return DB::table('products')
                ->where('status', 1)
                ->where(function ($q) {
                    $q->whereNull('is_disabled')->orWhere('is_disabled', 0);
                })
                ->orderByDesc('id')
                ->limit(9)
                ->get([
                    'id',
                    'pro_id',
                    'pro_name',
                    'brand_name',
                    'pro_cate',
                    'short_desc',
                    'pro_img',
                    'slug_url',
                    'gender',
                    'age',
                    'size',
                    'temper',
                ])
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getTotalBreedsCount(): int
    {
        try {
            if (!Schema::hasTable('products')) {
                return 0;
            }

            return (int) DB::table('products')->where('status', 1)->count();
        } catch (\Throwable $e) {
            return 0;
        }
    }
}