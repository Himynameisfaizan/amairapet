<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

class SeoService
{
    /**
     * Brand defaults for Amaira Pet Shop
     */
    protected const SITE_NAME = 'Amaira Pet Shop';
    protected const DEFAULT_TITLE = 'Amaira Pet Shop | Pure Breed Puppies & Trusted Pet Care';
    protected const DEFAULT_DESC = 'Discover healthy, vet-checked and vaccinated pure breed puppies at Amaira Pet Shop. Transparent health records, breed guidance and lifetime pet parent support.';
    protected const DEFAULT_KEYWORDS = 'Amaira Pet Shop, puppies for sale, pure breed puppies, dog shop near me, buy puppies online, vaccinated puppies, pet shop Delhi NCR';
    protected const DEFAULT_IMAGE = 'assets/img/logo.png';

    /**
     * Build complete SEO payload for any page.
     *
     * Priority:
     * 1. Explicit $overrides passed from Controller (Breed, Blog, Category, Custom Page, About)
     * 2. Database `meta` & `page_schemas` table lookup by route / page_url
     * 3. Smart Amaira Pet Shop fallback defaults
     */
    public function resolve(array $overrides = [], ?object $contact = null, ?string $logoUrl = null): array
    {
        $dbMeta = $this->fetchPageMetaFromDb();
        $dbPageSchema = $this->fetchPageSchemaFromDb();

        $title = $this->firstNonEmpty([
            $overrides['meta_title'] ?? null,
            $overrides['title'] ?? null,
            $dbMeta->meta_title ?? null,
            self::DEFAULT_TITLE,
        ]);

        $description = $this->firstNonEmpty([
            $overrides['meta_desc'] ?? null,
            $overrides['description'] ?? null,
            $dbMeta->meta_desc ?? null,
            self::DEFAULT_DESC,
        ]);

        $keywords = $this->firstNonEmpty([
            $overrides['meta_key'] ?? null,
            $overrides['keywords'] ?? null,
            $dbMeta->meta_key ?? null,
            self::DEFAULT_KEYWORDS,
        ]);

        $canonical = !empty($overrides['canonical'])
            ? $this->normalizeCanonical($overrides['canonical'])
            : $this->buildCanonicalUrl();

        $ogImage = !empty($overrides['og_image'])
            ? $overrides['og_image']
            : ($logoUrl ?: asset(self::DEFAULT_IMAGE));

        $robots = $overrides['robots'] ?? 'index, follow, max-image-preview:large, max-snippet:-1, max-video-preview:-1';
        $ogType = $overrides['og_type'] ?? 'website';

        // Parse page-specific schema (supports raw JSON-LD or <script>/<meta> head tags)
        $rawCustomSchema = $this->firstNonEmpty([
            $overrides['schema_markup'] ?? null,
            $overrides['schema'] ?? null,
            $dbPageSchema->schema_markup ?? null,
        ]);

        $parsedCustom = $this->parseSchemaInput($rawCustomSchema);

        // Global Organization / PetStore + WebSite JSON-LD
        $globalSchemaJson = $this->buildGlobalSchema($contact, $ogImage);

        return [
            'site_name'          => self::SITE_NAME,
            'meta_title'         => strip_tags(trim($title)),
            'meta_desc'          => Str::limit(strip_tags(trim($description)), 320, ''),
            'meta_key'           => strip_tags(trim($keywords)),
            'canonical'          => $canonical,
            'robots'             => $robots,
            'og_type'            => $ogType,
            'og_image'           => $ogImage,
            'global_schema_json' => $globalSchemaJson,
            'page_schema_json'   => $parsedCustom['json'],
            'page_head_scripts'  => $parsedCustom['raw_html'],
        ];
    }

    /**
     * Protocol-aware Canonical URL with optional www enforcement (skips localhost/IPs).
     */
    public function buildCanonicalUrl(): string
    {
        return $this->normalizeCanonical(url()->current());
    }

    /**
     * Enforce HTTPS + optional www on live domains, clean trailing slash.
     */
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
        $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $path = $parsed['path'] ?? '/';

        if (!$isLocal) {
            $scheme = filter_var(env('SEO_FORCE_HTTPS', true), FILTER_VALIDATE_BOOLEAN) ? 'https' : $scheme;
            $forceWww = filter_var(env('SEO_FORCE_WWW', false), FILTER_VALIDATE_BOOLEAN);

            if ($forceWww && !str_starts_with($host, 'www.')) {
                $host = 'www.' . $host;
            } elseif (!$forceWww && str_starts_with($host, 'www.') && filter_var(env('SEO_STRIP_WWW', false), FILTER_VALIDATE_BOOLEAN)) {
                $host = substr($host, 4);
            }
            $port = '';
        }

        // Keep "/" for homepage, strip trailing slash for inner pages
        $cleanPath = ($path === '/' || $path === '') ? '/' : rtrim($path, '/');

        return "{$scheme}://{$host}{$port}{$cleanPath}";
    }

    /**
     * Match current Laravel route/path against `meta` table (supports Laravel slugs & legacy *.php keys).
     */
    protected function fetchPageMetaFromDb(): ?object
    {
        try {
            if (!Schema::hasTable('meta')) {
                return null;
            }

            return DB::table('meta')
                ->whereIn('page_url', $this->getRouteLookupCandidates())
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }

    /**
     * Match current Laravel route/path against `page_schemas` table.
     */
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

    /**
     * Maps current path to possible DB keys (compatible with `meta` & `page_schemas` tables).
     */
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

    /**
     * Smart schema parser:
     * - Valid JSON-LD string -> returns formatted JSON to wrap in <script type="application/ld+json">
     * - Raw HTML (<script> / <meta>) -> returns raw HTML block (e.g. GTM, verification tags)
     * - Invalid plain text -> safely ignored so it never breaks JSON-LD validation!
     */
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

    /**
     * Global PetStore + WebSite JSON-LD Schema driven by `contacts` table.
     */
    protected function buildGlobalSchema(?object $contact, string $logoUrl): string
    {
        $siteUrl = $this->normalizeCanonical(url('/'));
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
            'name'        => self::SITE_NAME,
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
                    'name'            => self::SITE_NAME,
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