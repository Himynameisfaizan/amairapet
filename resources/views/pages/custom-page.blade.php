@extends('layouts.app')

@section('content')
@php
    use App\Services\MediaService;

    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $locHref     = \Illuminate\Support\Facades\Route::has('locations.index') ? route('locations.index') : url('/locations');
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
    $contactHref = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');
    $inquiryAct  = \Illuminate\Support\Facades\Route::has('inquiry.store') ? route('inquiry.store') : url('/inquiry');

    $cleanBrand  = fn (?string $t) => $t
        ? str_ireplace(['Kyra Pet Shop', 'Kyra', 'https://kyrapetshop.in'], [$siteName, 'Amaira', url('/')], $t)
        : '';

    $title       = $cleanBrand($page->title);
    $subtitle    = $cleanBrand($page->subtitle ?? '');
    $crumbLabel  = $cleanBrand($page->breadcrumb_title ?: $page->title);
    $bodyHtml    = $cleanBrand($page->content ?? '');
    $updatedDate = !empty($page->updated_at) ? date('F d, Y', strtotime($page->updated_at)) : date('F d, Y');
    $readMins    = max(2, (int) ceil(max(150, str_word_count(strip_tags($bodyHtml))) / 180));
    $currentUrl  = url()->current();

    $fbCover     = 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1200&q=85';
    $hasCustomCover = !empty($page->featured_image) && MediaService::existsOnDisk($page->featured_image, 'pages');
    $coverImg    = $hasCustomCover ? MediaService::url($page->featured_image, 'pages', $fbCover) : null;

    // Auto WebPage + BreadcrumbList JSON-LD fallback if DB schema_markup is empty/invalid
    $hasValidDbSchema = !empty($page->schema_markup) && json_decode(trim((string) $page->schema_markup)) !== null;
    $autoSchema = [
        '@context' => 'https://schema.org',
        '@graph'   => [
            [
                '@type'       => 'WebPage',
                '@id'         => $currentUrl,
                'url'         => $currentUrl,
                'name'        => $title,
                'description' => \Illuminate\Support\Str::limit(trim(strip_tags($bodyHtml)), 160),
                'inLanguage'  => 'en-IN',
                'publisher'   => ['@type' => 'Organization', 'name' => $siteName, 'url' => url('/')],
            ],
            [
                '@type'           => 'BreadcrumbList',
                'itemListElement' => [
                    ['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => url('/')],
                    ['@type' => 'ListItem', 'position' => 2, 'name' => 'Locations & Guides', 'item' => $locHref],
                    ['@type' => 'ListItem', 'position' => 3, 'name' => $crumbLabel, 'item' => $currentUrl],
                ],
            ],
        ],
    ];
@endphp

@if(!$hasValidDbSchema)
@push('head')
<script type="application/ld+json">
{!! json_encode($autoSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush
@endif

{{-- Top Reading Progress Bar (Exact Blog Detail Experience) --}}
<div id="customReadProgress" class="fixed top-0 left-0 z-[80] h-1 bg-gradient-to-r from-[#F27B29] to-[#A84B36] w-0 transition-all duration-100"></div>

{{-- 1. EDITORIAL HEADER --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-12 lg:pt-14 lg:pb-16 border-b border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="inline-flex flex-wrap items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-6">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <a href="{{ $locHref }}" class="hover:text-[#F27B29]">Locations &amp; Guides</a>
            <span>/</span>
            <span class="text-[#A84B36] capitalize line-clamp-1">{{ \Illuminate\Support\Str::limit($crumbLabel, 48) }}</span>
        </nav>

        <div class="max-w-4xl">
            <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-[#8C685D]">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5 text-[#F27B29]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    {{ $crumbLabel }}
                </span>
                <span>Updated {{ $updatedDate }}</span>
                <span>•</span>
                <span class="text-[#F27B29]">{{ $readMins }} min read</span>
                <span>•</span>
                <span>Verified by {{ $siteName }}</span>
            </div>

            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#4A231E] leading-[1.15] capitalize">
                {{ $title }}
            </h1>

            @if($subtitle !== '')
                <p class="mt-3 text-base sm:text-lg text-[#6B443B] leading-relaxed">
                    {{ $subtitle }}
                </p>
            @endif
        </div>
    </div>
</section>

{{-- 2. MAIN EDITORIAL BODY + STICKY TRUST & INQUIRY SIDEBAR --}}
<section class="py-12 lg:py-20 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            {{-- Main Content Column (Matches Blog Detail Design) --}}
            <article class="lg:col-span-8">

                {{-- Featured Cover Image (Shown cleanly when uploaded in Admin Panel) --}}
                @if($coverImg)
                    <div class="rounded-[2rem] overflow-hidden border-4 border-white shadow-[0_20px_50px_rgba(74,35,30,0.12)] bg-[#FFF0E4] aspect-[16/9] mb-8">
                        <img src="{{ $coverImg }}" onerror="this.onerror=null;this.src='{{ $fbCover }}';"
                             alt="{{ $title }}" class="w-full h-full object-cover">
                    </div>
                @endif

                {{-- Auto Quick Jump Table of Contents (Generated from H2 headings) --}}
                <div id="customTocBox" class="hidden mb-8 rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#A84B36] mb-3">Quick Jump Inside This Guide</p>
                    <ul id="customTocList" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm font-semibold text-[#4A231E]"></ul>
                </div>

                {{-- Rich CKEditor Article Body --}}
                <div id="customArticleBody" class="rounded-[2rem] bg-white border border-[#F2E2D6] p-6 sm:p-10 shadow-xs amaira-richtext space-y-4 text-sm sm:text-base text-[#5C3A32] leading-[1.8]">
                    {!! $bodyHtml !!}
                </div>

                {{-- Verified Trust & Share Box --}}
                <div class="mt-8 rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">Trusted Local Pet Care</p>
                        <p class="text-base font-extrabold text-[#4A231E] mt-0.5">{{ $siteName }} Puppy Adoption Team</p>
                        <p class="text-xs text-[#6B443B]">100% vet-checked puppies • Original vaccination cards • Live video call before booking.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="https://wa.me/?text={{ urlencode($title . ' - ' . $currentUrl) }}" target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2.5 rounded-full bg-[#25D366] text-white text-xs font-bold shadow-xs hover:bg-[#1fb857] transition-colors">
                            Share on WhatsApp
                        </a>
                        <button type="button" id="copyCustomLinkBtn"
                                class="px-4 py-2.5 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:border-[#F27B29] text-xs font-bold cursor-pointer">
                            Copy Link
                        </button>
                    </div>
                </div>
            </article>

            {{-- Right Sticky Trust + Quick Callback + Popular Breeds Sidebar --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">

                {{-- Deep Espresso Trust Promise Card --}}
                <div class="rounded-3xl bg-[#4A231E] text-white p-7 shadow-xl space-y-4 relative overflow-hidden">
                    <div aria-hidden="true" class="absolute -bottom-14 -right-14 w-40 h-40 rounded-full bg-[#F27B29]/25 blur-2xl"></div>
                    <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-[11px] font-extrabold uppercase tracking-wider">
                        {{ $siteName }} Promise
                    </span>
                    <h2 class="text-xl font-extrabold leading-snug">Looking for a Healthy, Vaccinated Puppy?</h2>
                    <ul class="space-y-2 text-xs text-[#F0DCD0]">
                        <li>✓ Original vet-stamped vaccination booklet</li>
                        <li>✓ Live WhatsApp video call before booking</li>
                        <li>✓ Safe doorstep handover &amp; lifetime diet advice</li>
                    </ul>
                    <div class="pt-2 space-y-2.5 relative">
                        <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', I visited your page "' . $title . '" and want to enquire about available puppies.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#1fb857] text-white text-xs sm:text-sm font-extrabold transition-colors">
                            WhatsApp Puppy Advisor
                        </a>
                        <a href="{{ $contactHref }}"
                           class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-xs sm:text-sm font-extrabold">
                            Book a Store Visit
                        </a>
                    </div>
                </div>

                {{-- Compact Quick Callback Form (Saves directly to `inquiries`) --}}
                <div id="inquiry-section" class="rounded-3xl bg-white border border-[#F2E2D6] shadow-sm p-6">
                    <p class="text-[11px] font-extrabold uppercase tracking-wider text-[#F27B29]">Instant Callback</p>
                    <h3 class="mt-1 text-lg font-extrabold text-[#4A231E]">Request Available Puppy List</h3>

                    @if(session('inquiry_success'))
                        <div class="mt-3 p-3 rounded-xl bg-[#EBF9F0] border border-[#BFEAD0] text-xs font-semibold text-[#17693B]">
                            {{ session('inquiry_success') }}
                        </div>
                    @endif

                    <form action="{{ $inquiryAct }}" method="POST" class="mt-4 space-y-3">
                        @csrf
                        <input type="hidden" name="breed" value="{{ $crumbLabel }}">
                        <input type="hidden" name="redirect_anchor" value="inquiry-section">

                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your Name *"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                        <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="10-digit WhatsApp / Phone *"
                               class="w-full px-3.5 py-2.5 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                        <textarea name="message" rows="2" placeholder="Which breed are you looking for?"
                                  class="w-full px-3.5 py-2.5 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">{{ old('message') }}</textarea>
                        <button type="submit"
                                class="w-full py-3 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-xs font-extrabold transition-colors cursor-pointer">
                            Get Live Photos &amp; Price →
                        </button>
                    </form>
                </div>

                {{-- Popular Breeds Widget --}}
                @if(isset($popularBreeds) && $popularBreeds->isNotEmpty())
                    <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-extrabold text-[#4A231E] uppercase tracking-wider">Popular Puppies</h3>
                            <a href="{{ $breedsHref }}" class="text-xs font-bold text-[#F27B29]">View All →</a>
                        </div>
                        <div class="space-y-3">
                            @foreach($popularBreeds as $pb)
                                <a href="{{ !empty($pb->slug_url) ? url('/breed/' . $pb->slug_url) : $breedsHref }}"
                                   class="flex items-center gap-3 p-2.5 rounded-2xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] transition-colors">
                                    <img src="{{ MediaService::url($pb->pro_img ?? null, 'products', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=200&q=70') }}"
                                         alt="{{ $pb->pro_name }}" class="w-13 h-13 rounded-xl object-cover shrink-0">
                                    <div class="min-w-0">
                                        <p class="text-sm font-extrabold text-[#4A231E] truncate">{{ $pb->pro_name }}</p>
                                        <p class="text-[11px] text-[#8C685D] truncate">{{ $pb->age ?: '8 Weeks' }} • Vet Checked</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>

        </div>
    </div>
</section>

{{-- 3. MORE LOCATIONS & CUSTOM GUIDES (Internal SEO Cross-Linking) --}}
@if(isset($relatedPages) && $relatedPages->isNotEmpty())
<section class="py-16 lg:py-20 bg-[#FFF8F3] border-t border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4A231E]">More Locations &amp; Guides</h2>
            <a href="{{ $locHref }}" class="text-sm font-extrabold text-[#A84B36] hover:text-[#F27B29]">View All Locations →</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedPages as $rp)
                @php
                    $rTitle = $cleanBrand($rp->page_title);
                    $rUrl   = url('/locations/' . $rp->slug_url);
                    $rImg   = MediaService::url($rp->featured_image ?? null, 'pages', $fbCover);
                @endphp
                <a href="{{ $rUrl }}" class="group bg-white rounded-3xl border border-[#F2E2D6] hover:border-[#F27B29] overflow-hidden shadow-sm hover:shadow-lg transition-all flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden bg-[#FFF0E4]">
                        <img src="{{ $rImg }}" onerror="this.onerror=null;this.src='{{ $fbCover }}';"
                             alt="{{ $rTitle }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-[10px] font-extrabold uppercase tracking-wider text-[#F27B29]">{{ $rp->breadcrumb_title ?: 'Location Guide' }}</span>
                            <h3 class="mt-1 text-base font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors capitalize line-clamp-2">{{ $rTitle }}</h3>
                        </div>
                        <span class="mt-4 text-xs font-extrabold text-[#A84B36]">Explore Page →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Reading progress bar
    const bar = document.getElementById('customReadProgress');
    window.addEventListener('scroll', () => {
        if (!bar) return;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const pct = max > 0 ? Math.min(100, (window.scrollY / max) * 100) : 0;
        bar.style.width = pct + '%';
    }, { passive: true });

    // 2. Auto Table of Contents from H2 headings
    const body = document.getElementById('customArticleBody');
    const tocBox = document.getElementById('customTocBox');
    const tocList = document.getElementById('customTocList');
    if (body && tocBox && tocList) {
        const headings = body.querySelectorAll('h2');
        if (headings.length >= 2) {
            headings.forEach((h, i) => {
                const id = 'loc-sec-' + (i + 1);
                h.id = id;
                h.style.scrollMarginTop = '100px';
                const li = document.createElement('li');
                li.innerHTML = '<a href="#' + id + '" class="hover:text-[#F27B29] flex items-start gap-2"><span class="text-[#F27B29] font-extrabold">' + (i + 1) + '.</span><span>' + h.textContent.trim() + '</span></a>';
                tocList.appendChild(li);
            });
            tocBox.classList.remove('hidden');
        }
    }

    // 3. Copy link button
    const copyBtn = document.getElementById('copyCustomLinkBtn');
    copyBtn?.addEventListener('click', () => {
        navigator.clipboard?.writeText(window.location.href).then(() => {
            copyBtn.textContent = 'Link Copied ✓';
            setTimeout(() => copyBtn.textContent = 'Copy Link', 2000);
        });
    });
});
</script>
@endpush
@endsection
