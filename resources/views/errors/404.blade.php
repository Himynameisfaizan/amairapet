@php
    $seo = [
        'meta_title' => '404 — Page Not Found | Amaira Pet Shop',
        'meta_desc'  => 'The page you are looking for could not be found. Browse healthy pure breed puppies, service locations, or contact Amaira Pet Shop.',
        'robots'     => 'noindex, follow',
    ];
    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $homeHref    = url('/');
    $breedsHref  = url('/breeds');
    $locHref     = url('/locations');
    $blogHref    = url('/blog');
    $contactHref = url('/contact');
@endphp

@extends('layouts.app')

@section('content')
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] py-16 lg:py-24">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute -bottom-24 -right-24 w-96 h-96 rounded-full bg-[#A84B36]/12 blur-3xl"></div>

    <div class="relative max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center">

        {{-- Playful Paw & 404 Emblem --}}
        <div class="inline-flex items-center justify-center gap-3 sm:gap-5 mb-6">
            <span class="text-7xl sm:text-9xl font-extrabold text-[#4A231E] tracking-tighter leading-none">4</span>
            <div class="w-20 h-20 sm:w-28 sm:h-28 rounded-full bg-gradient-to-br from-[#F27B29] to-[#A84B36] shadow-[0_18px_40px_rgba(242,123,41,0.35)] flex items-center justify-center amaira-float-slow">
                <svg class="w-11 h-11 sm:w-14 sm:h-14 text-white" fill="currentColor" viewBox="0 0 24 24">
                    <path d="M12 13.5c-2.8 0-5.5 2.2-5.5 4.8 0 1.4 1.1 2.2 2.5 2.2 1.1 0 2-.5 3-.5s1.9.5 3 .5c1.4 0 2.5-.8 2.5-2.2 0-2.6-2.7-4.8-5.5-4.8zm-5.2-1.8c1.1 0 2-1.1 2-2.4s-.9-2.4-2-2.4-2 1.1-2 2.4.9 2.4 2 2.4zm10.4 0c1.1 0 2-1.1 2-2.4s-.9-2.4-2-2.4-2 1.1-2 2.4.9 2.4 2 2.4zM9.8 8.3c1.1 0 2-1.1 2-2.4s-.9-2.4-2-2.4-2 1.1-2 2.4.9 2.4 2 2.4zm4.4 0c1.1 0 2-1.1 2-2.4s-.9-2.4-2-2.4-2 1.1-2 2.4.9 2.4 2 2.4z"/>
                </svg>
            </div>
            <span class="text-7xl sm:text-9xl font-extrabold text-[#4A231E] tracking-tighter leading-none">4</span>
        </div>

        <span class="block text-xs font-extrabold uppercase tracking-widest text-[#A84B36]">
            Oops! Even Our Best Sniffer Dogs Couldn’t Find This Page
        </span>

        <h1 class="mt-3 text-3xl sm:text-4xl lg:text-5xl font-extrabold text-[#4A231E] leading-tight">
            This Page Has Wandered Off!
        </h1>

        <p class="mt-3 text-sm sm:text-base text-[#6B443B] max-w-xl mx-auto leading-relaxed">
            The link may have moved or been mistyped. Don’t worry—search for a puppy breed below or jump straight to our most popular pages at {{ $siteName }}.
        </p>

        {{-- Instant Breed Search Bar --}}
        <form action="{{ $breedsHref }}" method="GET" class="mt-8 max-w-xl mx-auto flex items-center gap-2">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-[#A84B36] absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q"
                       placeholder="Search dog breeds (e.g. Golden Retriever, Shih Tzu, Husky)..."
                       class="w-full pl-11 pr-4 py-3.5 rounded-full bg-white border border-[#E7CFC0] text-sm text-[#4A231E] placeholder-[#9B7A70] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20 shadow-sm">
            </div>
            <button type="submit"
                    class="px-6 py-3.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-sm font-extrabold shadow-md cursor-pointer shrink-0">
                Search
            </button>
        </form>

        {{-- 4 Helpful Recovery Cards --}}
        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 text-left">
            <a href="{{ $homeHref }}" class="group rounded-3xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] p-5 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                <span class="w-10 h-10 rounded-xl bg-[#FFF0E4] text-[#F27B29] group-hover:bg-[#F27B29] group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                </span>
                <h2 class="mt-4 text-base font-extrabold text-[#4A231E] group-hover:text-[#F27B29]">Back to Home</h2>
                <p class="mt-1 text-xs text-[#6B443B]">Start fresh from our homepage.</p>
            </a>

            <a href="{{ $breedsHref }}" class="group rounded-3xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] p-5 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                <span class="w-10 h-10 rounded-xl bg-[#FFF0E4] text-[#A84B36] group-hover:bg-[#A84B36] group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/></svg>
                </span>
                <h2 class="mt-4 text-base font-extrabold text-[#4A231E] group-hover:text-[#F27B29]">Browse Puppies</h2>
                <p class="mt-1 text-xs text-[#6B443B]">Explore all vet-checked pure breeds.</p>
            </a>

            <a href="{{ $locHref }}" class="group rounded-3xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] p-5 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                <span class="w-10 h-10 rounded-xl bg-[#FFF0E4] text-[#F27B29] group-hover:bg-[#F27B29] group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </span>
                <h2 class="mt-4 text-base font-extrabold text-[#4A231E] group-hover:text-[#F27B29]">Locations &amp; Guides</h2>
                <p class="mt-1 text-xs text-[#6B443B]">See cities &amp; areas we serve.</p>
            </a>

            <a href="{{ $contactHref }}" class="group rounded-3xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] p-5 shadow-xs hover:shadow-lg hover:-translate-y-1 transition-all">
                <span class="w-10 h-10 rounded-xl bg-[#EBF9F0] text-[#1D8F4E] group-hover:bg-[#25D366] group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </span>
                <h2 class="mt-4 text-base font-extrabold text-[#4A231E] group-hover:text-[#F27B29]">Talk to Us</h2>
                <p class="mt-1 text-xs text-[#6B443B]">Book a store visit or live video call.</p>
            </a>
        </div>

        {{-- Direct Instant Help Strip --}}
        <div class="mt-10 inline-flex flex-wrap items-center justify-center gap-3 px-6 py-3.5 rounded-full bg-[#4A231E] text-white text-xs sm:text-sm font-semibold shadow-lg">
            <span>Need help finding a specific puppy right now?</span>
            <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', I need help finding a puppy on your website.') }}"
               target="_blank" rel="noopener noreferrer"
               class="px-4 py-1.5 rounded-full bg-[#25D366] hover:bg-[#1fb857] text-white font-extrabold transition-colors">
                WhatsApp Us →
            </a>
        </div>
    </div>
</section>
@endsection
