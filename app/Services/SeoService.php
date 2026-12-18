<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoService
{
    protected const DEFAULT_SITE_NAME = 'Amaira Pet Shop';
    protected const DEFAULT_TITLE     = 'Amaira Pet Shop | Healthy Pure Breed Puppies & Trusted Pet Care';
    protected const DEFAULT_DESC      = 'Discover healthy, vet-checked and vaccinated pure breed puppies at Amaira Pet Shop. Transparent health records, breed guidance and lifetime pet parent support.';
    protected const DEFAULT_KEYWORDS  = 'Amaira Pet Shop, puppies for sale, pure breed puppies, dog shop near me, buy puppies online, vaccinated puppies, pet shop Delhi NCR';
    protected const DEFAULT_IMAGE     = 'assets/img/logo.png';

    /**
     * Resolve complete SEO payload for any page.
     *
     * Priority:
     * 1. Explicit $overrides passed from Controller (Breed, Blog, Category, Custom Page, About)
     * 2. `seo_metas` table (new Admin Panel) if non-placeholder
     * 3. `meta` & `page_schemas` table (legacy / updated route_name & page_url)
     * 4. `site_settings` + Amaira Pet Shop smart defaults
     */
    public function resolve(
        array $overrides = [],
        ?object $contact = null,
        ?string $logoUrl = null,
        array $siteSettings = []
    ): array {
        $siteName = trim((string) ($siteSettings['site_name'] ?? '')) ?: self::DEFAULT_SITE_NAME;

        $seoMetaRow   = $this->fetchFromSeoMetas();
        $legacyMeta   = $this->fetchFromLegacyMeta();
        $dbPageSchema = $this->fetchPageSchemaFromDb();

        // Ignore generic boilerplate values seeded as "Client Website"
        $isPlaceholder = fn (?string $val) => !$val
            || stripos($val, 'Client Website') !== false
            || trim($val) === 'Welcome to our website.'
            || trim($val) === 'Learn more about us.'
            || trim($val) === 'Browse our catalog.';

        $seoMetaTitle = ($seoMetaRow && !$isPlaceholder($seoMetaRow->meta_title ?? null)) ? $seoMetaRow->meta_title : null;
        $seoMetaDesc  = ($seoMetaRow && !$isPlaceholder($seoMetaRow->meta_description ?? null)) ? $seoMetaRow->meta_description : null;
        $seoMetaKey   = ($seoMetaRow && !empty(trim((string) ($seoMetaRow->meta_keywords ?? '')))) ? $seoMetaRow->meta_keywords : null;

        $title = $this->firstNonEmpty([
            $overrides['meta_title'] ?? null,
            $overrides['title'] ?? null,
            $seoMetaTitle,
            $legacyMeta->meta_title ?? null,
            self::DEFAULT_TITLE,
        ]);

        $description = $this->firstNonEmpty([
            $overrides['meta_desc'] ?? null,
            $overrides['description'] ?? null,
            $seoMetaDesc,
            $legacyMeta->meta_desc ?? null,
            self::DEFAULT_DESC,
        ]);

        $keywords = $this->firstNonEmpty([
            $overrides['meta_key'] ?? null,
            $overrides['keywords'] ?? null,
            $seoMetaKey,
            $legacyMeta->meta_key ?? null,
            self::DEFAULT_KEYWORDS,
        ]);

        $canonicalOverride = $this->firstNonEmpty([
            $overrides['canonical'] ?? null,
            $seoMetaRow->canonical_url ?? null,
            $legacyMeta->canonical_url ?? null,
        ]);

        $canonical = $canonicalOverride !== ''
            ? $this->normalizeCanonical($canonicalOverride)
            : $this->buildCanonicalUrl();

        $rawOgImage = $this->firstNonEmpty([
            $overrides['og_image'] ?? null,
            $seoMetaRow->og_image ?? null,
            $legacyMeta->og_image ?? null,
        ]);

        $ogImage = $rawOgImage !== ''
            ? MediaService::url($rawOgImage, 'logos', $logoUrl ?: asset(self::DEFAULT_IMAGE))
            : ($logoUrl ?: asset(self::DEFAULT_IMAGE));

        $robots = $this->firstNonEmpty([
            $overrides['robots'] ?? null,
            $seoMetaRow->robots ?? null,
            $legacyMeta->robots ?? null,
            'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1',
        ]);

        $ogType = $overrides['og_type'] ?? 'website';

        // Page-specific Schema or Head Scripts
        $rawCustomSchema = $this->firstNonEmpty([
            $overrides['schema_markup'] ?? null,
            $overrides['schema'] ?? null,
            $seoMetaRow->schema_markup ?? null,
            $legacyMeta->schema_markup ?? null,
            $dbPageSchema->schema_markup ?? null,
        ]);

        $parsedCustom = $this->parseSchemaInput($rawCustomSchema);

        // Append global GTM & Google Site Verification from `site_settings`
        $extraHeadHtmlParts = array_filter([
            $parsedCustom['raw_html'] ?? null,
            trim((string) ($siteSettings['gtm_head_script'] ?? '')) ?: null,
        ]);

        $gsv = trim((string) ($siteSettings['google_site_verification'] ?? ''));
        if ($gsv !== '') {
            $extraHeadHtmlParts[] = str_contains($gsv, '<meta')
                ? $gsv
                : '<meta name="google-site-verification" content="' . e($gsv) . '">';
        }

        $globalSchemaJson = $this->buildGlobalSchema($contact, $ogImage, $siteName);

        return [
            'site_name'          => $siteName,
            'meta_title'         => strip_tags(trim($title)),
            'meta_desc'          => Str::limit(strip_tags(trim($description)), 320, ''),
            'meta_key'           => strip_tags(trim($keywords)),
            'canonical'          => $canonical,
            'robots'             => $robots,
            'og_type'            => $ogType,
            'og_image'           => $ogImage,
            'global_schema_json' => $globalSchemaJson,
            'page_schema_json'   => $parsedCustom['json'],
            'page_head_scripts'  => !empty($extraHeadHtmlParts) ? implode("\n", $extraHeadHtmlParts) : null,
        ];
    }

    public function buildCanonicalUrl(): string
    {
        return $this->normalizeCanonical(url()->current());
    }

    public function normalizeCanonical(string $url): string
    {
        $parsed = parse_url($url);
        if (!$parsed || empty($parsed['host'])) {
            return $url;
        }

        $host = strtolower($parsed['host']);
        $isLocal = in_array($host, ['localhost', '127.0.0.1', '::1'], true)
            || str_ends_with($host, '.test')
            || str_ends_with($host, '.local')
            || filter_var($host, FILTER_VALIDATE_IP);

        $scheme = $parsed['scheme'] ?? (Request::isSecure() ? 'https' : 'http');
        $port   = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $path   = $parsed['path'] ?? '/';

        if (!$isLocal) {
            $scheme   = filter_var(env('SEO_FORCE_HTTPS', true), FILTER_VALIDATE_BOOLEAN) ? 'https' : $scheme;
            $forceWww = filter_var(env('SEO_FORCE_WWW', false), FILTER_VALIDATE_BOOLEAN);

            if ($forceWww && !str_starts_with($host, 'www.')) {
                $host = 'www.' . $host;
            } elseif (!$forceWww && str_starts_with($host, 'www.') && filter_var(env('SEO_STRIP_WWW', false), FILTER_VALIDATE_BOOLEAN)) {
                $host = substr($host, 4);
            }
            $port = '';
        }

        $cleanPath = ($path === '/' || $path === '') ? '/' : rtrim($path, '/');

        return "{$scheme}://{$host}{$port}{$cleanPath}";
    }

    protected function fetchFromSeoMetas(): ?object
    {
        try {
            if (!Schema::hasTable('seo_metas')) {
                return null;
            }

            $routeName = Route::currentRouteName();
            if (!$routeName) {
                return null;
            }

            return DB::table('seo_metas')
                ->where('route_name', $routeName)
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function fetchFromLegacyMeta(): ?object
    {
        try {
            if (!Schema::hasTable('meta')) {
                return null;
            }

            $routeName  = Route::currentRouteName();
            $candidates = $this->getRouteLookupCandidates();
            $hasRouteCol = Schema::hasColumn('meta', 'route_name');

            return DB::table('meta')
                ->where(function ($q) use ($candidates, $routeName, $hasRouteCol) {
                    $q->whereIn('page_url', $candidates);
                    if ($hasRouteCol && $routeName) {
                        $q->orWhere('route_name', $routeName);
                    }
                })
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function fetchPageSchemaFromDb(): ?object
    {
        try {
            if (!Schema::hasTable('page_schemas')) {
                return null;
            }

            return DB::table('page_schemas')
                ->whereIn('page_url', $this->getRouteLookupCandidates())
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    protected function getRouteLookupCandidates(): array
    {
        $path = trim(Request::path(), '/');

        if ($path === '' || $path === '/') {
            return ['/', 'home', 'index', 'index.php'];
        }

        $map = [
            'about'      => ['about', 'about-us', 'about.php'],
            'about-us'   => ['about-us', 'about', 'about.php'],
            'breeds'     => ['breeds', 'products', 'products.php'],
            'products'   => ['products', 'breeds', 'products.php'],
            'blog'       => ['blog', 'blogs', 'blog.php'],
            'blogs'      => ['blogs', 'blog', 'blog.php'],
            'contact'    => ['contact', 'contact-us', 'contact.php'],
            'contact-us' => ['contact-us', 'contact', 'contact.php'],
            'gallery'    => ['gallery', 'gallery.php'],
        ];

        return $map[$path] ?? [$path, $path . '.php'];
    }

    protected function parseSchemaInput(?string $input): array
    {
        $result = ['json' => null, 'raw_html' => null];
        if (empty($input)) {
            return $result;
        }

        $trimmed = trim($input);

        if (str_contains($trimmed, '<script') || str_contains($trimmed, '<meta')) {
            $result['raw_html'] = $trimmed;
            return $result;
        }

        $decoded = json_decode($trimmed, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            $result['json'] = json_encode($decoded, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
        }

        return $result;
    }

    protected function buildGlobalSchema(?object $contact, string $logoUrl, string $siteName): string
    {
        $siteUrl     = $this->normalizeCanonical(url('/'));
        $baseNoSlash = rtrim($siteUrl, '/');

        $sameAs = array_values(array_filter([
            $contact->facebook ?? null,
            $contact->instagram ?? null,
            $contact->youtube ?? null,
            $contact->twitter ?? null,
            $contact->linkdin ?? null,
        ]));

        $petStore = [
            '@type'       => 'PetStore',
            '@id'         => $baseNoSlash . '/#petstore',
            'name'        => $siteName,
            'url'         => $siteUrl,
            'logo'        => $logoUrl,
            'image'       => $logoUrl,
            'description' => self::DEFAULT_DESC,
            'priceRange'  => '₹₹',
        ];

        if (!empty($contact->phone)) {
            $petStore['telephone'] = '+91-' . preg_replace('/\D+/', '', $contact->phone);
        }
        if (!empty($contact->contact_email ?: ($contact->email ?? null))) {
            $petStore['email'] = $contact->contact_email ?: $contact->email;
        }
        if (!empty($contact->address)) {
            $petStore['address'] = [
                '@type'          => 'PostalAddress',
                'streetAddress'  => $contact->address,
                'addressCountry' => 'IN',
            ];
        }
        if (!empty($contact->working_hours)) {
            $petStore['openingHours'] = $contact->working_hours;
        }
        if (!empty($sameAs)) {
            $petStore['sameAs'] = $sameAs;
        }

        $graph = [
            '@context' => 'https://schema.org',
            '@graph'   => [
                $petStore,
                [
                    '@type'           => 'WebSite',
                    '@id'             => $baseNoSlash . '/#website',
                    'url'             => $siteUrl,
                    'name'            => $siteName,
                    'inLanguage'      => 'en-IN',
                    'publisher'       => ['@id' => $baseNoSlash . '/#petstore'],
                    'potentialAction' => [
                        '@type'       => 'SearchAction',
                        'target'      => $baseNoSlash . '/breeds?q={search_term_string}',
                        'query-input' => 'required name=search_term_string',
                    ],
                ],
            ],
        ];

        return json_encode($graph, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    }

    protected function firstNonEmpty(array $values): string
    {
        foreach ($values as $value) {
            if (is_string($value) && trim($value) !== '') {
                return trim($value);
            }
        }
        return '';
    }
}
