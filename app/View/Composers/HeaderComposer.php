<?php

namespace App\View\Composers;

use App\Services\MediaService;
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
     * Bind dynamic Site Settings, Contact, Logos, Navigation & SEO data.
     * - Reads `site_settings` FIRST (new Admin Panel), falls back to `contacts` & `logos`.
     * - Plain-array caching ONLY (safe with Laravel 13 unserialize security).
     * - Instant refresh in local/debug mode (APP_DEBUG=true -> 0s cache).
     */
    public function compose(View $view): void
    {
        $ttlSeconds = (int) env('FRONTEND_CACHE_SECONDS', config('app.debug') ? 0 : 300);

        $loader = function () {
            $settings = $this->getSiteSettings();
            $contact  = $this->getContact($settings);
            $logos    = $this->getLogos($settings);

            return [
                'settings'     => $settings,
                'contact'      => $contact,
                'logos'        => $logos,
                'categories'   => $this->getCategories(),
                'custom_pages' => $this->getCustomPages(),
            ];
        };

        $siteData = $ttlSeconds > 0
            ? Cache::remember('amaira_global_header_data_v3', now()->addSeconds($ttlSeconds), $loader)
            : $loader();

        $settings    = is_array($siteData['settings'] ?? null) ? $siteData['settings'] : [];
        $contact     = (object) ($siteData['contact'] ?? []);
        $logos       = is_array($siteData['logos'] ?? null) ? $siteData['logos'] : [];
        $categories  = collect($siteData['categories'] ?? [])->map(fn ($row) => (object) $row);
        $customPages = collect($siteData['custom_pages'] ?? [])->map(fn ($row) => (object) $row);

        // Smart logo URL resolution via MediaService (no double uploads/uploads/ bug!)
        $fallbackLogo  = asset('assets/img/logo.png');
        $headerLogoUrl = MediaService::url($logos['header'] ?? null, 'logos', $fallbackLogo);
        $footerLogoUrl = MediaService::url($logos['footer'] ?? null, 'logos', $headerLogoUrl);
        $mobileLogoUrl = MediaService::url($logos['mobile'] ?? null, 'logos', $headerLogoUrl);
        $faviconUrl    = MediaService::url($logos['favicon'] ?? null, 'logos', $headerLogoUrl);

        // Resolve SEO once (never overwrite if already resolved by an earlier composer pass)
        $existingSeo = $view->getData()['seo'] ?? [];
        $resolvedSeo = (is_array($existingSeo) && array_key_exists('global_schema_json', $existingSeo))
            ? $existingSeo
            : $this->seoService->resolve(
                is_array($existingSeo) ? $existingSeo : [],
                $contact,
                $headerLogoUrl,
                $settings
            );

        $view->with([
            'siteSettings'   => $settings,
            'siteContact'    => $contact,
            'headerLogoUrl'  => $headerLogoUrl,
            'footerLogoUrl'  => $footerLogoUrl,
            'mobileLogoUrl'  => $mobileLogoUrl,
            'faviconUrl'     => $faviconUrl,
            'navCategories'  => $categories,
            'navCustomPages' => $customPages,
            'seo'            => $resolvedSeo,
        ]);
    }

    protected function getSiteSettings(): array
    {
        try {
            if (!Schema::hasTable('site_settings')) {
                return [];
            }

            return DB::table('site_settings')
                ->where('is_public', 1)
                ->pluck('setting_value', 'setting_key')
                ->map(fn ($v) => is_string($v) ? trim($v) : $v)
                ->toArray();
        } catch (\Throwable $e) {
            return [];
        }
    }

    /**
     * Merge `site_settings` (priority 1) + `contacts` table (priority 2) + clean fallbacks (priority 3).
     */
    protected function getContact(array $settings): array
    {
        $fallback = [
            'phone'         => '9876543210',
            'wp_number'     => '9876543210',
            'contact_email' => 'info@amairapet.com',
            'email'         => 'info@amairapet.com',
            'address'       => 'New Delhi, India',
            'working_hours' => 'Tue – Sun: 10:00 AM – 8:30 PM',
            'map'           => '',
            'facebook'      => '',
            'instagram'     => '',
            'youtube'       => '',
            'twitter'       => '',
            'linkdin'       => '',
        ];

        $row = [];
        try {
            if (Schema::hasTable('contacts')) {
                $dbRow = DB::table('contacts')->orderByDesc('id')->first();
                if ($dbRow) {
                    $row = (array) $dbRow;
                }
            }
        } catch (\Throwable $e) {
            // ignore
        }

        $pick = function (array $vals, string $default = ''): string {
            foreach ($vals as $v) {
                if (is_string($v) && trim($v) !== '') {
                    return trim($v);
                }
            }
            return $default;
        };

        $phone = $pick([$settings['contact_phone'] ?? null, $row['phone'] ?? null], $fallback['phone']);
        $email = $pick([$settings['contact_email'] ?? null, $row['contact_email'] ?? null, $row['email'] ?? null], $fallback['contact_email']);

        return [
            'phone'         => $phone,
            'wp_number'     => $pick([$settings['whatsapp_number'] ?? null, $row['wp_number'] ?? null, $phone], $fallback['wp_number']),
            'contact_email' => $email,
            'email'         => $email,
            'address'       => $pick([$settings['address_primary'] ?? null, $row['address'] ?? null], $fallback['address']),
            'working_hours' => $pick([$settings['working_hours'] ?? null, $row['working_hours'] ?? null], $fallback['working_hours']),
            'map'           => $pick([$settings['google_map_embed'] ?? null, $row['map'] ?? null], ''),
            'facebook'      => $pick([$settings['social_facebook'] ?? null, $row['facebook'] ?? null], ''),
            'instagram'     => $pick([$settings['social_instagram'] ?? null, $row['instagram'] ?? null], ''),
            'youtube'       => $pick([$settings['social_youtube'] ?? null, $row['youtube'] ?? null], ''),
            'twitter'       => $pick([$settings['social_twitter'] ?? null, $row['twitter'] ?? null], ''),
            'linkdin'       => $pick([$settings['social_linkedin'] ?? null, $row['linkdin'] ?? null], ''),
        ];
    }

    /**
     * Merge `site_settings` logo keys (priority 1) + `logos` table active rows (priority 2).
     */
    protected function getLogos(array $settings): array
    {
        $dbLogos = [];
        try {
            if (Schema::hasTable('logos')) {
                $dbLogos = DB::table('logos')
                    ->where('is_active', 1)
                    ->orderByDesc('id')
                    ->get(['location', 'logo_path'])
                    ->unique('location')
                    ->pluck('logo_path', 'location')
                    ->toArray();
            }
        } catch (\Throwable $e) {
            $dbLogos = [];
        }

        return [
            'header'  => !empty($settings['header_logo']) ? $settings['header_logo'] : ($dbLogos['header'] ?? null),
            'footer'  => !empty($settings['footer_logo']) ? $settings['footer_logo'] : ($dbLogos['footer'] ?? null),
            'mobile'  => !empty($settings['mobile_logo']) ? $settings['mobile_logo'] : ($dbLogos['mobile'] ?? null),
            'favicon' => !empty($settings['favicon'])     ? $settings['favicon']     : ($dbLogos['favicon'] ?? null),
        ];
    }

    protected function getCategories(): array
    {
        try {
            if (!Schema::hasTable('categories')) {
                return [];
            }

            $q = DB::table('categories')->where('status', 1);
            if (Schema::hasColumn('categories', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }
            if (Schema::hasColumn('categories', 'display_order')) {
                $q->orderBy('display_order', 'asc');
            }

            return $q->orderBy('id', 'asc')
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

            $q = DB::table('custom_pages')->where('status', 1);
            if (Schema::hasColumn('custom_pages', 'deleted_at')) {
                $q->whereNull('deleted_at');
            }

            return $q->orderBy('id', 'asc')
                ->limit(6)
                ->get(['id', 'page_title', 'slug_url'])
                ->map(fn ($row) => (array) $row)
                ->all();
        } catch (\Throwable $e) {
            return [];
        }
    }
}
