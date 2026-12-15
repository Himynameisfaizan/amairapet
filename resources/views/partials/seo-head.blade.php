{{-- Centralized Dynamic SEO Partial — Amaira Pet Shop --}}
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta http-equiv="X-UA-Compatible" content="IE=edge">

{{-- Primary SEO Meta Tags --}}
<title>{{ $seo['meta_title'] ?? 'Amaira Pet Shop | Pure Breed Puppies & Pet Care' }}</title>
<meta name="description" content="{{ $seo['meta_desc'] ?? '' }}">
@if(!empty($seo['meta_key']))
<meta name="keywords" content="{{ $seo['meta_key'] }}">
@endif
<meta name="robots" content="{{ $seo['robots'] ?? 'index, follow' }}">
<meta name="author" content="{{ $seo['site_name'] ?? 'Amaira Pet Shop' }}">
<meta name="theme-color" content="#F27B29">

{{-- Protocol-Aware Canonical URL --}}
<link rel="canonical" href="{{ $seo['canonical'] ?? url()->current() }}">

{{-- Favicon --}}
<link rel="icon" type="image/png" href="{{ $faviconUrl ?? asset('assets/img/logo.png') }}">
<link rel="apple-touch-icon" href="{{ $faviconUrl ?? asset('assets/img/logo.png') }}">

{{-- Open Graph / Facebook / WhatsApp Preview --}}
<meta property="og:locale" content="en_IN">
<meta property="og:type" content="{{ $seo['og_type'] ?? 'website' }}">
<meta property="og:site_name" content="{{ $seo['site_name'] ?? 'Amaira Pet Shop' }}">
<meta property="og:title" content="{{ $seo['meta_title'] ?? '' }}">
<meta property="og:description" content="{{ $seo['meta_desc'] ?? '' }}">
<meta property="og:url" content="{{ $seo['canonical'] ?? url()->current() }}">
@if(!empty($seo['og_image']))
<meta property="og:image" content="{{ $seo['og_image'] }}">
@endif

{{-- Twitter Card --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $seo['meta_title'] ?? '' }}">
<meta name="twitter:description" content="{{ $seo['meta_desc'] ?? '' }}">
@if(!empty($seo['og_image']))
<meta name="twitter:image" content="{{ $seo['og_image'] }}">
@endif

{{-- Global PetStore & WebSite JSON-LD Schema --}}
@if(!empty($seo['global_schema_json']))
<script type="application/ld+json">
{!! $seo['global_schema_json'] !!}
</script>
@endif

{{-- Page-Specific JSON-LD Schema (from Breed / Blog / Category / Page Schemas DB) --}}
@if(!empty($seo['page_schema_json']))
<script type="application/ld+json">
{!! $seo['page_schema_json'] !!}
</script>
@endif

{{-- Optional Page Head Tags (GTM / Verification Tags from `page_schemas` table) --}}
@if(!empty($seo['page_head_scripts']))
{!! $seo['page_head_scripts'] !!}
@endif

{{-- Extra Per-Page Head Injection --}}
@stack('head')
