<?php

namespace App\View\Composers;

use App\Services\SeoService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HeaderComposer
{
    public function __construct(protected SeoService $seoService)
    {
    }

    /**
     * Bind dynamic Header & SEO data to layouts/partials automatically.
     * Only plain PHP arrays are cached so Laravel's unserialize security
     * (allowed_classes => false) never converts stdClass/Collection into __PHP_Incomplete_Class.
     */
    public function compose(View $view): void
    {
        $siteData = Cache::remember('amaira_global_header_data_v2', now()->addMinutes(15), function () {
            return [
                'contact'      => $this->getContact(),
                'logos'        => $this->getLogos(),
                'categories'   => $this->getCategories(),
                'custom_pages' => $this->getCustomPages(),
            ];
        });

        // Convert plain arrays back to objects/collections AFTER reading from cache
        $contact     = (object) ($siteData['contact'] ?? []);
        $logos       = is_array($siteData['logos'] ?? null) ? $siteData['logos'] : [];
        $categories  = collect($siteData['categories'] ?? [])->map(fn ($row) => (object) $row);
        $customPages = collect($siteData['custom_pages'] ?? [])->map(fn ($row) => (object) $row);

        // Build full header logo URL with graceful fallback to public/assets/img/logo.png
        $headerLogoUrl = !empty($logos['header'])
            ? asset('uploads/' . ltrim($logos['header'], '/'))
            : asset('assets/img/logo.png');

        $faviconUrl = !empty($logos['favicon'])
            ? asset('uploads/' . ltrim($logos['favicon'], '/'))
            : asset('assets/img/logo.png');

       // Merge controller-provided $seo overrides once (never overwrite already-resolved SEO)
        $existingSeo = $view->getData()['seo'] ?? [];
        $resolvedSeo = (is_array($existingSeo) && array_key_exists('global_schema_json', $existingSeo))
           ? $existingSeo
             : $this->seoService->resolve(
        is_array($existingSeo) ? $existingSeo : [],
        $contact,
        $headerLogoUrl
    );

        $view->with([
            'siteContact'    => $contact,
            'headerLogoUrl'  => $headerLogoUrl,
            'faviconUrl'     => $faviconUrl,
            'navCategories'  => $categories,
            'navCustomPages' => $customPages,
            'seo'            => $resolvedSeo,
        ]);
    }

    protected function getContact(): array
    {
        $fallback = [
            'phone'         => '9876543210',
            'wp_number'     => '9876543210',
            'contact_email' => 'info@amairapetshop.com',
            'email'         => 'info@amairapetshop.com',
            'address'       => 'New Delhi, India',
            'working_hours' => 'Tue – Sun: 10:00 AM – 8:30 PM',
            'facebook'      => '',
            'instagram'     => '',
            'youtube'       => '',
            'twitter'       => '',
            'linkdin'       => '',
        ];

        try {
            if (!Schema::hasTable('contacts')) {
                return $fallback;
            }

            $row = DB::table('contacts')->orderByDesc('id')->first();
            return $row ? array_merge($fallback, (array) $row) : $fallback;
        } catch (\Throwable $e) {
            return $fallback;
        }
    }

    protected function getLogos(): array
    {
        try {
            if (!Schema::hasTable('logos')) {
                return [];
            }

            return DB::table('logos')
                ->where('is_active', 1)
                ->pluck('logo_path', 'location')
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getCategories(): array
    {
        try {
            if (!Schema::hasTable('categories')) {
                return [];
            }

            return DB::table('categories')
                ->where('status', 1)
                ->orderBy('id', 'asc')
                ->limit(12)
                ->get(['id', 'cate_id', 'categories', 'slug_url', 'image'])
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }

    protected function getCustomPages(): array
    {
        try {
            if (!Schema::hasTable('custom_pages')) {
                return [];
            }

            return DB::table('custom_pages')
                ->where('status', 1)
                ->orderBy('id', 'asc')
                ->limit(6)
                ->get(['id', 'page_title', 'slug_url'])
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}