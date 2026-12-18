@extends('layouts.app')

@section('content')
@php
    use App\Services\MediaService;

    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $displayTel  = $phoneRaw ? ('+91 ' . substr($phoneRaw, -10, 5) . ' ' . substr($phoneRaw, -5)) : '+91 98765 43210';
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
    $inquiryAct  = \Illuminate\Support\Facades\Route::has('inquiry.store') ? route('inquiry.store') : url('/inquiry');
    $reviewAct   = \Illuminate\Support\Facades\Route::has('breeds.review') ? route('breeds.review', $breed->slug_url) : url('/breed/' . $breed->slug_url . '/review');

    $cleanBrand  = fn (?string $t) => $t
        ? str_ireplace(['Kyra Pet Shop', 'Kyra', 'Mr. Nitin', 'https://kyrapetshop.in'], [$siteName, 'Amaira', 'our Amaira care team', url('/')], $t)
        : '';

    $breedName   = $breed->pro_name ?: 'Pure Breed Puppy';
    $shortDesc   = trim(strip_tags($cleanBrand($breed->short_desc ?? '')));
    $fullDesc    = $cleanBrand($breed->description ?? '');
    $temperChips = array_filter(array_map('trim', explode(',', (string) ($breed->temper ?: 'Friendly, Playful, Loyal'))));

    $fbMain = 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1000&q=85';

    // Build Multi-Angle Photo Gallery (Main pro_img + product_images rows that exist or fallback)
    $photoSet = [];
    $primaryImg = MediaService::url($breed->pro_img ?? null, 'products', $fbMain);
    $photoSet[] = ['src' => $primaryImg, 'fallback' => $fbMain, 'alt' => $breedName . ' - Main View'];

    if (isset($galleryImages) && $galleryImages->isNotEmpty()) {
        foreach ($galleryImages as $gIdx => $gi) {
            if (MediaService::existsOnDisk($gi->image_path ?? null, 'products')) {
                $photoSet[] = [
                    'src'      => MediaService::url($gi->image_path, 'products', $fbMain),
                    'fallback' => $fbMain,
                    'alt'      => $breedName . ' - Angle ' . ($gIdx + 2),
                ];
            }
        }
    }

    // Parse breed YouTube videos (`product_videos`)
    $videoList = [];
    if (isset($breedVideos) && $breedVideos->isNotEmpty()) {
        foreach ($breedVideos as $bv) {
            $code = trim((string) ($bv->video_code ?? ''));
            if ($code === '' && !empty($bv->youtube_url) && preg_match('#(?:shorts/|v=|youtu\.be/)([A-Za-z0-9_-]{6,})#', $bv->youtube_url, $m)) {
                $code = $m[1];
            }
            if ($code !== '') {
                $videoList[] = [
                    'code'  => $code,
                    'title' => trim((string) ($bv->video_title ?? ($breedName . ' Video'))),
                ];
            }
        }
    }

    $avgRating = (isset($reviews) && $reviews->isNotEmpty())
        ? number_format($reviews->avg('rating'), 1)
        : '4.9';
    $reviewCount = (isset($reviews) && $reviews->isNotEmpty()) ? $reviews->count() : 0;

    $waMsg = urlencode("Hi {$siteName}! I am interested in {$breedName}. Please share live photos, video call slot, original vaccination details, and price.");
@endphp

{{-- =========================================================
     1. TOP HERO: MULTI-ANGLE GALLERY + SPECS + TRUST CARD
========================================================== --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-8 pb-16 lg:pt-12 lg:pb-20 border-b border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="inline-flex flex-wrap items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-7">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <a href="{{ $breedsHref }}" class="hover:text-[#F27B29]">Breeds</a>
            @if(!empty($category))
                <span>/</span>
                <a href="{{ url('/category/' . $category->slug_url) }}" class="hover:text-[#F27B29]">{{ $category->categories }}</a>
            @endif
            <span>/</span>
            <span class="text-[#A84B36]">{{ $breedName }}</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            {{-- LEFT: INTERACTIVE MULTI-ANGLE PHOTO GALLERY --}}
            <div class="lg:col-span-6 space-y-4">
                <div class="relative rounded-[2rem] overflow-hidden bg-white border-4 border-white shadow-[0_24px_60px_rgba(74,35,30,0.16)] aspect-[4/3.6] group">
                    <img id="breedMainImg"
                         src="{{ $photoSet[0]['src'] }}"
                         onerror="this.onerror=null;this.src='{{ $fbMain }}';"
                         alt="{{ $breedName }} at {{ $siteName }}"
                         class="w-full h-full object-cover cursor-zoom-in transition-transform duration-500 group-hover:scale-103">

                    <span class="absolute top-4 left-4 inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-white/95 backdrop-blur-sm text-xs font-extrabold text-[#4A231E] shadow-md">
                        <span class="w-2 h-2 rounded-full bg-[#25D366]"></span>
                        100% Vet-Checked &amp; Vaccinated
                    </span>

                    <button type="button" id="breedZoomBtn" aria-label="Zoom Photo"
                            class="absolute bottom-4 right-4 w-10 h-10 rounded-full bg-[#4A231E]/85 hover:bg-[#F27B29] text-white flex items-center justify-center shadow-lg transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/></svg>
                    </button>
                </div>

                @if(count($photoSet) > 1)
                    <div class="grid grid-cols-4 sm:grid-cols-5 gap-3">
                        @foreach($photoSet as $tIdx => $thumb)
                            <button type="button"
                                    data-breed-thumb="{{ $thumb['src'] }}"
                                    class="breed-thumb-btn rounded-2xl overflow-hidden aspect-square border-2 transition-all cursor-pointer {{ $tIdx === 0 ? 'border-[#F27B29] ring-2 ring-[#F27B29]/25' : 'border-white hover:border-[#E7CFC0]' }}">
                                <img src="{{ $thumb['src'] }}" onerror="this.onerror=null;this.src='{{ $fbMain }}';"
                                     alt="{{ $thumb['alt'] }}" loading="lazy" class="w-full h-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            {{-- RIGHT: BREED SUMMARY + SPECS + TRUST ASSURANCE + CTAs --}}
            <div class="lg:col-span-6 space-y-6">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        @if(!empty($category))
                            <a href="{{ url('/category/' . $category->slug_url) }}"
                               class="px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider hover:bg-[#F27B29] hover:text-white transition-colors">
                                {{ $category->categories }}
                            </a>
                        @endif
                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-white border border-[#F2E2D6] text-xs font-bold text-[#4A231E]">
                            <span class="text-[#FBBC05]">★</span> {{ $avgRating }}/5
                            <span class="text-[#8C685D] font-medium">({{ $reviewCount > 0 ? $reviewCount . ' Reviews' : 'Verified Breed' }})</span>
                        </span>
                    </div>

                    <h1 class="mt-3 text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#4A231E] leading-[1.12]">
                        {{ $breedName }}
                    </h1>

                    @if($shortDesc !== '')
                        <p class="mt-3 text-sm sm:text-base text-[#6B443B] leading-relaxed">
                            {{ $shortDesc }}
                        </p>
                    @endif
                </div>

                {{-- 4-Box Puppy Specifications Grid --}}
                <div class="grid grid-cols-2 gap-3.5">
                    <div class="rounded-2xl bg-white border border-[#F2E2D6] p-4 shadow-xs">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#8C685D]">Puppy Age</p>
                        <p class="mt-1 text-sm sm:text-base font-extrabold text-[#4A231E]">{{ $breed->age ?: '8 Weeks' }}</p>
                    </div>
                    <div class="rounded-2xl bg-white border border-[#F2E2D6] p-4 shadow-xs">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#8C685D]">Gender Available</p>
                        <p class="mt-1 text-sm sm:text-base font-extrabold text-[#4A231E]">{{ $breed->gender ?: 'Male / Female' }}</p>
                    </div>
                    <div class="rounded-2xl bg-white border border-[#F2E2D6] p-4 shadow-xs">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#8C685D]">Adult Size</p>
                        <p class="mt-1 text-sm font-extrabold text-[#4A231E]">{{ $breed->size ?: 'Medium to Large' }}</p>
                    </div>
                    <div class="rounded-2xl bg-white border border-[#F2E2D6] p-4 shadow-xs">
                        <p class="text-[11px] font-bold uppercase tracking-wider text-[#8C685D]">Health Status</p>
                        <p class="mt-1 text-sm font-extrabold text-[#1D8F4E]">Vaccinated &amp; Dewormed</p>
                    </div>
                </div>

                {{-- Temperament Traits --}}
                @if(!empty($temperChips))
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#8C685D] mb-2">Temperament &amp; Nature</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach($temperChips as $chip)
                                <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#E7CFC0] text-xs font-bold text-[#4A231E] capitalize">
                                    {{ $chip }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- Primary High-Conversion Action Buttons --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 pt-1">
                    <a href="https://wa.me/{{ $wpIntl }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center justify-center gap-2 py-4 px-6 rounded-full bg-[#25D366] hover:bg-[#1fb857] text-white text-sm font-extrabold shadow-[0_12px_26px_rgba(37,211,102,0.3)] hover:-translate-y-0.5 transition-all">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.86 11.86 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.18-3.47-8.42z"/></svg>
                        <span>WhatsApp for Live Video</span>
                    </a>

                    <a href="tel:+91{{ substr($phoneRaw, -10) }}"
                       class="inline-flex items-center justify-center gap-2 py-4 px-6 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-sm font-extrabold shadow-[0_12px_26px_rgba(242,123,41,0.3)] hover:-translate-y-0.5 transition-all">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                        <span>Call {{ $displayTel }}</span>
                    </a>
                </div>

                {{-- Customer Trust Assurance Card --}}
                <div class="rounded-3xl bg-[#4A231E] text-white p-5 sm:p-6 shadow-lg">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#FFD3B0] mb-3">Included With Every {{ $breedName }}</p>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-xs text-[#FFF8F3]">
                        <span class="flex items-center gap-2"><span class="text-[#25D366] font-extrabold">✓</span> Original Vet Vaccination Booklet</span>
                        <span class="flex items-center gap-2"><span class="text-[#25D366] font-extrabold">✓</span> Live Store / Video Inspection</span>
                        <span class="flex items-center gap-2"><span class="text-[#25D366] font-extrabold">✓</span> Custom Age-Wise Feeding Chart</span>
                        <span class="flex items-center gap-2"><span class="text-[#25D366] font-extrabold">✓</span> Lifetime WhatsApp Care Support</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- =========================================================
     2. FULL BREED CARE GUIDE + STICKY QUICK INQUIRY FORM
========================================================== --}}
<section class="py-16 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            {{-- Left: Complete Breed Profile & Care Content --}}
            <div class="lg:col-span-8 space-y-12">
                <div class="rounded-[2rem] bg-white border border-[#F2E2D6] p-6 sm:p-10 shadow-xs amaira-richtext space-y-4 text-sm sm:text-base text-[#5C3A32] leading-[1.8]">
                    {!! $fullDesc ?: '<p>Contact ' . e($siteName) . ' for complete breed details, availability, health records, and personalized care guidance for ' . e($breedName) . '.</p>' !!}
                </div>

                {{-- Breed-Specific Real Video Stories (`product_videos`) --}}
                @if(!empty($videoList))
                    <div class="amaira-reveal">
                        <div class="mb-6">
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">Real Customer Reels</span>
                            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#4A231E]">
                                Watch {{ $breedName }} Videos &amp; Happy Owners
                            </h2>
                        </div>
                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                            @foreach($videoList as $vid)
                                <button type="button" data-breed-vid="{{ $vid['code'] }}"
                                        class="group relative aspect-[9/15] rounded-3xl overflow-hidden bg-[#4A231E] border-2 border-[#F2E2D6] shadow-md hover:shadow-xl hover:-translate-y-1 transition-all cursor-pointer text-left">
                                    <img src="https://i.ytimg.com/vi/{{ $vid['code'] }}/hqdefault.jpg" alt="{{ $vid['title'] }}" loading="lazy"
                                         class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500">
                                    <div class="absolute inset-0 bg-gradient-to-t from-[#240F0D]/90 via-transparent to-transparent"></div>
                                    <span class="absolute inset-0 flex items-center justify-center">
                                        <span class="w-12 h-12 rounded-full bg-[#F27B29] text-white flex items-center justify-center shadow-xl group-hover:scale-110 transition-transform">
                                            <svg class="w-5 h-5 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                                        </span>
                                    </span>
                                    <p class="absolute bottom-3 left-3 right-3 text-xs font-bold text-white truncate">{{ $vid['title'] }}</p>
                                </button>
                            @endforeach
                        </div>
                    </div>
                @endif

                {{-- =========================================================
                     VERIFIED BREED REVIEWS (`product_reviews`) + WRITE REVIEW FORM
                ========================================================== --}}
                <div id="breed-reviews" class="rounded-[2rem] bg-[#FFF8F3] border border-[#F2E2D6] p-6 sm:p-9 amaira-reveal">
                    <div class="flex flex-wrap items-center justify-between gap-4 pb-6 border-b border-[#EEDACB]">
                        <div>
                            <span class="text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">Pet Parent Feedback</span>
                            <h2 class="mt-1 text-2xl sm:text-3xl font-extrabold text-[#4A231E]">
                                Reviews for {{ $breedName }}
                            </h2>
                        </div>
                        <div class="inline-flex items-center gap-2 px-4 py-2 rounded-2xl bg-white border border-[#F2E2D6]">
                            <span class="text-xl font-extrabold text-[#4A231E]">{{ $avgRating }}</span>
                            <span class="text-[#FBBC05] text-sm">★★★★★</span>
                        </div>
                    </div>

                    @if(isset($reviews) && $reviews->isNotEmpty())
                        <div class="mt-6 space-y-4">
                            @foreach($reviews as $rev)
                                <div class="rounded-2xl bg-white border border-[#F2E2D6] p-5 shadow-xs">
                                    <div class="flex items-center justify-between gap-3">
                                        <div class="flex items-center gap-3">
                                            <span class="w-10 h-10 rounded-full bg-[#4A231E] text-[#FFD3B0] text-xs font-extrabold flex items-center justify-center uppercase">
                                                {{ mb_substr($rev->reviewer_name, 0, 2) }}
                                            </span>
                                            <div>
                                                <p class="text-sm font-extrabold text-[#4A231E]">{{ $rev->reviewer_name }}</p>
                                                <p class="text-[11px] text-[#8C685D]">
                                                    {{ !empty($rev->created_at) ? date('M d, Y', strtotime($rev->created_at)) : 'Verified Owner' }}
                                                </p>
                                            </div>
                                        </div>
                                        <div class="text-[#FBBC05] text-sm">
                                            {{ str_repeat('★', max(1, min(5, (int) $rev->rating))) }}
                                        </div>
                                    </div>
                                    <p class="mt-3 text-sm text-[#5C3A32] leading-relaxed">{{ $rev->review_text }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-5 text-sm text-[#6B443B]">Be the first pet parent to share your experience with {{ $breedName }} at {{ $siteName }}!</p>
                    @endif

                    {{-- Submit Review Form --}}
                    <div class="mt-8 pt-6 border-t border-[#EEDACB]">
                        <h3 class="text-lg font-extrabold text-[#4A231E]">Share Your Experience</h3>

                        @if(session('review_success'))
                            <div class="mt-3 p-4 rounded-2xl bg-[#EBF9F0] border border-[#BFEAD0] text-sm font-semibold text-[#17693B]">
                                {{ session('review_success') }}
                            </div>
                        @endif
                        @if(session('review_error'))
                            <div class="mt-3 p-4 rounded-2xl bg-red-50 border border-red-200 text-sm font-semibold text-red-700">
                                {{ session('review_error') }}
                            </div>
                        @endif

                        <form action="{{ $reviewAct }}" method="POST" class="mt-4 space-y-3.5">
                            @csrf
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                                <input type="text" name="reviewer_name" value="{{ old('reviewer_name') }}" required placeholder="Your Name *"
                                       class="px-4 py-3 rounded-xl bg-white border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                                <input type="email" name="reviewer_email" value="{{ old('reviewer_email') }}" placeholder="Email (Optional)"
                                       class="px-4 py-3 rounded-xl bg-white border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                                <select name="rating" class="px-4 py-3 rounded-xl bg-white border border-[#E7CFC0] text-sm font-bold text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                                    <option value="5">★★★★★ (5 - Excellent)</option>
                                    <option value="4">★★★★☆ (4 - Very Good)</option>
                                    <option value="3">★★★☆☆ (3 - Good)</option>
                                    <option value="2">★★☆☆☆ (2 - Fair)</option>
                                    <option value="1">★☆☆☆☆ (1 - Poor)</option>
                                </select>
                            </div>
                            <textarea name="review_text" rows="3" required placeholder="Tell other families how healthy and playful your puppy is..."
                                      class="w-full px-4 py-3 rounded-xl bg-white border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">{{ old('review_text') }}</textarea>
                            <button type="submit"
                                    class="px-6 py-3 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-xs sm:text-sm font-extrabold transition-colors cursor-pointer">
                                Submit Review
                            </button>
                        </form>
                    </div>
                </div>
            </div>

            {{-- Right: Sticky Breed Inquiry Form --}}
            <aside id="inquiry-section" class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                <div class="rounded-[2rem] bg-white border border-[#F2E2D6] shadow-[0_18px_45px_rgba(74,35,30,0.09)] p-6 sm:p-7">
                    <span class="inline-block px-3 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-[11px] font-extrabold uppercase tracking-wider">
                        Instant Availability Check
                    </span>
                    <h2 class="mt-2.5 text-xl font-extrabold text-[#4A231E]">
                        Enquire About {{ $breedName }}
                    </h2>
                    <p class="mt-1 text-xs text-[#6B443B]">
                        Get live puppy photos, age, vaccination card &amp; transparent pricing on WhatsApp.
                    </p>

                    @if(session('inquiry_success'))
                        <div class="mt-4 p-3.5 rounded-xl bg-[#EBF9F0] border border-[#BFEAD0] text-xs font-semibold text-[#17693B]">
                            {{ session('inquiry_success') }}
                        </div>
                    @endif

                    <form action="{{ $inquiryAct }}" method="POST" class="mt-5 space-y-3.5">
                        @csrf
                        <input type="hidden" name="breed" value="{{ $breedName }}">
                        <input type="hidden" name="redirect_anchor" value="inquiry-section">

                        <input type="text" name="name" value="{{ old('name') }}" required placeholder="Your Name *"
                               class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                        <input type="tel" name="phone" value="{{ old('phone') }}" required placeholder="10-digit WhatsApp / Phone *"
                               class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                        <input type="text" name="city" value="{{ old('city') }}" placeholder="Your City (e.g. Delhi, Noida)"
                               class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                        <textarea name="message" rows="3" placeholder="Preferred gender (Male/Female) or visit day..."
                                  class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">{{ old('message') }}</textarea>

                        <button type="submit"
                                class="w-full py-3.5 px-5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-sm font-extrabold shadow-lg transition-all cursor-pointer">
                            Request Live Photos &amp; Price →
                        </button>
                    </form>
                </div>
            </aside>

        </div>
    </div>
</section>

{{-- 3. RELATED PURE BREEDS --}}
@if(isset($relatedBreeds) && $relatedBreeds->isNotEmpty())
<section class="py-16 lg:py-20 bg-[#FFF8F3] border-t border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4A231E]">You May Also Like</h2>
            <a href="{{ $breedsHref }}" class="text-sm font-extrabold text-[#A84B36] hover:text-[#F27B29]">View All Breeds →</a>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedBreeds as $rel)
                @php
                    $rImg = MediaService::url($rel->pro_img ?? null, 'products', $fbMain);
                    $rUrl = url('/breed/' . $rel->slug_url);
                @endphp
                <a href="{{ $rUrl }}" class="group bg-white rounded-3xl border border-[#F2E2D6] hover:border-[#F27B29] overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all flex flex-col">
                    <div class="aspect-[4/3] overflow-hidden bg-[#FFF0E4]">
                        <img src="{{ $rImg }}" onerror="this.onerror=null;this.src='{{ $fbMain }}';"
                             alt="{{ $rel->pro_name }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-500">
                    </div>
                    <div class="p-4 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="text-base font-extrabold text-[#4A231E] group-hover:text-[#F27B29] truncate">{{ $rel->pro_name }}</h3>
                            <p class="mt-0.5 text-xs text-[#8C685D] truncate">{{ $rel->age ?: '8 Weeks' }} • {{ $rel->gender ?: 'Male / Female' }}</p>
                        </div>
                        <span class="mt-3 text-xs font-extrabold text-[#A84B36]">Explore Breed →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Photo Zoom Modal --}}
<div id="breedZoomModal" class="fixed inset-0 z-[90] hidden bg-[#1F0E0C]/92 backdrop-blur-md items-center justify-center p-4">
    <button type="button" id="bzClose" aria-label="Close" class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center cursor-pointer">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <img id="bzImg" src="" alt="{{ $breedName }}" class="max-h-[85vh] max-w-[92vw] rounded-2xl shadow-2xl border-2 border-white/20 object-contain">
</div>

{{-- Breed Video Modal --}}
<div id="breedVidModal" class="fixed inset-0 z-[95] hidden bg-[#1F0E0C]/92 backdrop-blur-md items-center justify-center p-4">
    <button type="button" id="bvClose" aria-label="Close Video" class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center cursor-pointer">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div class="w-full max-w-sm aspect-[9/16] rounded-3xl overflow-hidden bg-black shadow-2xl border-2 border-white/20">
        <iframe id="bvFrame" src="" title="{{ $breedName }} Video" class="w-full h-full border-0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const mainImg = document.getElementById('breedMainImg');
    const thumbs  = document.querySelectorAll('.breed-thumb-btn');

    thumbs.forEach(btn => {
        btn.addEventListener('click', () => {
            const src = btn.getAttribute('data-breed-thumb');
            if (mainImg && src) mainImg.src = src;
            thumbs.forEach(t => {
                const active = t === btn;
                t.classList.toggle('border-[#F27B29]', active);
                t.classList.toggle('ring-2', active);
                t.classList.toggle('ring-[#F27B29]/25', active);
                t.classList.toggle('border-white', !active);
            });
        });
    });

    // Zoom modal
    const zModal = document.getElementById('breedZoomModal');
    const zImg   = document.getElementById('bzImg');
    const openZoom = () => {
        if (!mainImg || !zModal || !zImg) return;
        zImg.src = mainImg.currentSrc || mainImg.src;
        zModal.classList.remove('hidden');
        zModal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    };
    const closeZoom = () => { if (!zModal) return; zModal.classList.add('hidden'); zModal.classList.remove('flex'); document.body.style.overflow = ''; };
    mainImg?.addEventListener('click', openZoom);
    document.getElementById('breedZoomBtn')?.addEventListener('click', openZoom);
    document.getElementById('bzClose')?.addEventListener('click', closeZoom);
    zModal?.addEventListener('click', e => { if (e.target === zModal) closeZoom(); });

    // Video modal
    const vModal = document.getElementById('breedVidModal');
    const vFrame = document.getElementById('bvFrame');
    const closeVid = () => { if (!vModal) return; vModal.classList.add('hidden'); vModal.classList.remove('flex'); if (vFrame) vFrame.src = ''; document.body.style.overflow = ''; };
    document.querySelectorAll('[data-breed-vid]').forEach(btn => {
        btn.addEventListener('click', () => {
            vFrame.src = 'https://www.youtube.com/embed/' + encodeURIComponent(btn.getAttribute('data-breed-vid')) + '?autoplay=1&rel=0';
            vModal.classList.remove('hidden');
            vModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        });
    });
    document.getElementById('bvClose')?.addEventListener('click', closeVid);
    vModal?.addEventListener('click', e => { if (e.target === vModal) closeVid(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeZoom(); closeVid(); } });
});
</script>
@endpush
@endsection
