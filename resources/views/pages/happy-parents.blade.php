@extends('layouts.app')

@section('content')
@php
    use App\Services\MediaService;

    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
    $contactHref = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');

    $familyFallbacks = [
        'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=700&q=80',
    ];

    $familyPhotos = [];
    if (isset($happyCustomers) && $happyCustomers->isNotEmpty()) {
        foreach ($happyCustomers->values() as $idx => $hc) {
            $fb = $familyFallbacks[$idx % count($familyFallbacks)];
            $familyPhotos[] = [
                'src'      => MediaService::url($hc->image_path ?? null, 'happy_customers', $fb),
                'fallback' => $fb,
                'title'    => !empty($hc->title) ? $hc->title : 'Happy Amaira Family #' . ($idx + 1),
            ];
        }
    } else {
        foreach ($familyFallbacks as $idx => $url) {
            $familyPhotos[] = [
                'src'      => $url,
                'fallback' => $url,
                'title'    => 'Happy Amaira Family #' . ($idx + 1),
            ];
        }
    }

    // Extract clean YouTube video IDs from `videos` table
    $videoCards = [];
    if (isset($videos) && $videos->isNotEmpty()) {
        foreach ($videos->take(8) as $v) {
            $code = trim((string) ($v->video_code ?? ''));
            if ($code === '' && !empty($v->youtube_url)) {
                if (preg_match('#(?:shorts/|v=|youtu\.be/)([A-Za-z0-9_-]{6,})#', $v->youtube_url, $m)) {
                    $code = $m[1];
                }
            }
            if ($code !== '') {
                $videoCards[] = [
                    'code'    => $code,
                    'title'   => trim((string) ($v->title ?? 'Happy Pet Parent Story')),
                    'section' => match($v->section_type ?? '') {
                        'forever_homes'    => 'Forever Home',
                        'customer_stories' => 'Customer Story',
                        'ask_them'         => 'Parent Feedback',
                        default            => 'Real Handover',
                    },
                ];
            }
        }
    }
@endphp

{{-- =========================================================
     1. HERO BANNER
========================================================== --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-16 lg:pt-16 lg:pb-20 border-b border-[#F2E2D6]">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-6">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <a href="{{ url('/about-us') }}" class="hover:text-[#F27B29]">About Us</a>
            <span>/</span>
            <span class="text-[#A84B36]">Happy Pet Parents</span>
        </nav>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-[1.12] max-w-4xl mx-auto">
            Real Families, <span class="text-[#F27B29]">Verified Smiles</span> &amp; Honest Adoption Stories
        </h1>
        <p class="mt-4 text-base sm:text-lg text-[#6B443B] max-w-2xl mx-auto leading-relaxed">
            Nothing builds confidence like seeing real pet parents welcome their healthy puppies home from {{ $siteName }}. Browse verified Google reviews, handover moments, and real video stories.
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <span class="px-4 py-2 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold text-[#4A231E] shadow-xs">★ 4.9/5 Google Rated</span>
            <span class="px-4 py-2 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold text-[#4A231E] shadow-xs">650+ Happy Families</span>
            <span class="px-4 py-2 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold text-[#1D8F4E] shadow-xs">100% Vaccinated Handovers</span>
        </div>
    </div>
</section>

{{-- =========================================================
     2. GOOGLE-VERIFIED REVIEWS (DYNAMIC FROM `testimonials`)
========================================================== --}}
@include('partials.home.google-reviews')

{{-- =========================================================
     3. REAL HANDOVER PHOTO WALL (DYNAMIC FROM `happy_customers`)
========================================================== --}}
<section class="py-20 lg:py-24 bg-[#FFF8F3] border-y border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 mb-10 amaira-reveal">
            <div>
                <span class="inline-block px-3.5 py-1 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">
                    Forever Homes Wall
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E]">
                    Moments When Puppies Met Their <span class="text-[#F27B29]">New Family</span>
                </h2>
            </div>
            <p class="text-sm text-[#6B443B] max-w-sm">
                Tap any photo to zoom in and see the genuine happiness of our pet parent community.
            </p>
        </div>

        <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5 amaira-reveal">
            @foreach($familyPhotos as $idx => $photo)
                <button type="button"
                        data-parent-lb="{{ $idx }}"
                        class="group text-left bg-white rounded-3xl p-2.5 pb-4 border border-[#F2E2D6] shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 cursor-pointer">
                    <div class="aspect-[4/4.2] rounded-2xl overflow-hidden bg-[#FFF0E4]">
                        <img src="{{ $photo['src'] }}"
                             onerror="this.onerror=null;this.src='{{ $photo['fallback'] }}';"
                             alt="{{ $photo['title'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-500">
                    </div>
                    <div class="mt-3 px-1.5 flex items-center justify-between gap-2">
                        <span class="text-xs font-extrabold text-[#4A231E] truncate">{{ $photo['title'] }}</span>
                        <svg class="w-4 h-4 text-[#25D366] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</section>

{{-- =========================================================
     4. REAL VIDEO STORIES (DYNAMIC FROM `videos` TABLE — LAZY YOUTUBE MODAL)
========================================================== --}}
@if(!empty($videoCards))
<section class="py-20 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-12 amaira-reveal">
            <span class="inline-block px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                Watch Real Stories
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E]">
                Hear Directly From <span class="text-[#F27B29]">Happy Dog Parents</span>
            </h2>
            <p class="mt-2 text-sm sm:text-base text-[#6B443B]">
                Tap any reel below to watch genuine puppy handovers and customer feedback.
            </p>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6 amaira-reveal">
            @foreach($videoCards as $vid)
                <button type="button"
                        data-video-code="{{ $vid['code'] }}"
                        class="group relative aspect-[9/15] rounded-3xl overflow-hidden bg-[#4A231E] border-2 border-[#F2E2D6] shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all duration-300 cursor-pointer text-left">
                    <img src="https://i.ytimg.com/vi/{{ $vid['code'] }}/hqdefault.jpg"
                         alt="{{ $vid['title'] }}"
                         loading="lazy"
                         class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#240F0D]/90 via-transparent to-[#240F0D]/20"></div>

                    {{-- Play Circle --}}
                    <span class="absolute inset-0 flex items-center justify-center">
                        <span class="w-14 h-14 rounded-full bg-[#F27B29] group-hover:bg-white text-white group-hover:text-[#F27B29] flex items-center justify-center shadow-2xl transition-all duration-300 group-hover:scale-110">
                            <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </span>

                    <div class="absolute bottom-3.5 left-3.5 right-3.5">
                        <span class="inline-block px-2.5 py-0.5 rounded-full bg-white/20 backdrop-blur-sm text-[10px] font-bold text-[#FFD3B0]">
                            {{ $vid['section'] }}
                        </span>
                        <p class="mt-1 text-xs sm:text-sm font-extrabold text-white truncate">{{ $vid['title'] }}</p>
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Bottom CTA --}}
<section class="py-16 bg-[#FFF8F3] border-t border-[#F2E2D6]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center amaira-reveal">
        <div class="rounded-[2rem] bg-[#4A231E] text-white p-8 sm:p-11 shadow-2xl">
            <h2 class="text-2xl sm:text-3xl font-extrabold">Ready to Join the {{ $siteName }} Family?</h2>
            <p class="mt-2 text-sm sm:text-base text-[#EBD6C9] max-w-xl mx-auto">
                Explore currently available pure breed puppies or book a live WhatsApp video call today.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="{{ $breedsHref }}" class="px-6 py-3.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-sm font-extrabold shadow-lg">
                    Explore Puppies
                </a>
                <a href="{{ $contactHref }}" class="px-6 py-3.5 rounded-full bg-white text-[#4A231E] text-sm font-extrabold shadow-lg">
                    Book Store Visit
                </a>
            </div>
        </div>
    </div>
</section>

{{-- Photo Lightbox Modal --}}
<div id="parentLightbox" class="fixed inset-0 z-[90] hidden bg-[#1F0E0C]/92 backdrop-blur-md items-center justify-center p-4">
    <button type="button" id="plbClose" aria-label="Close" class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center cursor-pointer">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <img id="plbImg" src="" alt="Happy Family Preview" class="max-h-[82vh] max-w-[90vw] rounded-2xl shadow-2xl border-2 border-white/20 object-contain">
</div>

{{-- YouTube Video Player Modal --}}
<div id="videoModal" class="fixed inset-0 z-[95] hidden bg-[#1F0E0C]/92 backdrop-blur-md items-center justify-center p-4">
    <button type="button" id="vidClose" aria-label="Close Video" class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center cursor-pointer">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div class="w-full max-w-sm aspect-[9/16] rounded-3xl overflow-hidden bg-black shadow-2xl border-2 border-white/20">
        <iframe id="vidFrame" src="" title="Customer Video Story" class="w-full h-full border-0"
                allow="autoplay; encrypted-media; picture-in-picture" allowfullscreen></iframe>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Photo Lightbox
    const pModal = document.getElementById('parentLightbox');
    const pImg   = document.getElementById('plbImg');
    const pClose = document.getElementById('plbClose');
    document.querySelectorAll('[data-parent-lb]').forEach(btn => {
        btn.addEventListener('click', () => {
            const img = btn.querySelector('img');
            if (!img || !pModal || !pImg) return;
            pImg.src = img.currentSrc || img.src;
            pModal.classList.remove('hidden');
            pModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        });
    });
    const closeP = () => { if (!pModal) return; pModal.classList.add('hidden'); pModal.classList.remove('flex'); document.body.style.overflow = ''; };
    if (pClose) pClose.addEventListener('click', closeP);
    if (pModal) pModal.addEventListener('click', e => { if (e.target === pModal) closeP(); });

    // YouTube Shorts Video Modal
    const vModal = document.getElementById('videoModal');
    const vFrame = document.getElementById('vidFrame');
    const vClose = document.getElementById('vidClose');
    document.querySelectorAll('[data-video-code]').forEach(btn => {
        btn.addEventListener('click', () => {
            const code = btn.getAttribute('data-video-code');
            if (!code || !vModal || !vFrame) return;
            vFrame.src = 'https://www.youtube.com/embed/' + encodeURIComponent(code) + '?autoplay=1&rel=0';
            vModal.classList.remove('hidden');
            vModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        });
    });
    const closeV = () => { if (!vModal) return; vModal.classList.add('hidden'); vModal.classList.remove('flex'); if (vFrame) vFrame.src = ''; document.body.style.overflow = ''; };
    if (vClose) vClose.addEventListener('click', closeV);
    if (vModal) vModal.addEventListener('click', e => { if (e.target === vModal) closeV(); });

    document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeP(); closeV(); } });
});
</script>
@endpush
@endsection
