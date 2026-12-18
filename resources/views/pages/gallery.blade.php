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

    $fallbacks = [
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=900&q=85',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=800&q=80',
    ];

    $allPhotos = [];

    if (isset($puppyPhotos) && $puppyPhotos->isNotEmpty()) {
        foreach ($puppyPhotos->values() as $idx => $g) {
            $fb = $fallbacks[$idx % count($fallbacks)];
            $allPhotos[] = [
                'album'    => 'puppies',
                'tag'      => 'Puppy Moment',
                'src'      => MediaService::url($g->image_path ?? null, 'gallery', $fb),
                'fallback' => $fb,
                'title'    => !empty($g->title) ? $g->title : ($siteName . ' Puppy #' . ($idx + 1)),
            ];
        }
    }

    if (isset($happyCustomers) && $happyCustomers->isNotEmpty()) {
        foreach ($happyCustomers->values() as $idx => $hc) {
            $fb = $fallbacks[($idx + 3) % count($fallbacks)];
            $allPhotos[] = [
                'album'    => 'families',
                'tag'      => 'Happy Family',
                'src'      => MediaService::url($hc->image_path ?? null, 'happy_customers', $fb),
                'fallback' => $fb,
                'title'    => !empty($hc->title) ? $hc->title : 'Verified Pet Parent Handover #' . ($idx + 1),
            ];
        }
    }

    if (empty($allPhotos)) {
        foreach ($fallbacks as $idx => $url) {
            $allPhotos[] = [
                'album'    => $idx % 2 === 0 ? 'puppies' : 'families',
                'tag'      => $idx % 2 === 0 ? 'Puppy Moment' : 'Happy Family',
                'src'      => $url,
                'fallback' => $url,
                'title'    => $siteName . ' Moment #' . ($idx + 1),
            ];
        }
    }

    $videoCards = [];
    if (isset($videos) && $videos->isNotEmpty()) {
        foreach ($videos->take(8) as $v) {
            $code = trim((string) ($v->video_code ?? ''));
            if ($code === '' && !empty($v->youtube_url) && preg_match('#(?:shorts/|v=|youtu\.be/)([A-Za-z0-9_-]{6,})#', $v->youtube_url, $m)) {
                $code = $m[1];
            }
            if ($code !== '') {
                $videoCards[] = [
                    'code'  => $code,
                    'title' => trim((string) ($v->title ?? 'Happy Family Story')),
                ];
            }
        }
    }
@endphp

{{-- 1. HERO HEADER --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-16 lg:pt-16 lg:pb-20 border-b border-[#F2E2D6]">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-5">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <span class="text-[#A84B36]">Photo Gallery</span>
        </nav>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-[1.12] max-w-4xl mx-auto">
            Real Puppies &amp; <span class="text-[#F27B29]">Unfiltered Family Joy</span>
        </h1>
        <p class="mt-4 text-base sm:text-lg text-[#6B443B] max-w-2xl mx-auto leading-relaxed">
            Every photograph here celebrates healthy puppies raised with care and real families who trusted {{ $siteName }} to welcome their new best friend home.
        </p>

        {{-- Interactive Filter Tabs --}}
        <div class="mt-8 flex flex-wrap items-center justify-center gap-2.5">
            <button type="button" data-gal-tab="all"
                    class="gal-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold bg-[#4A231E] text-white shadow-md transition-all cursor-pointer">
                All Photos ({{ count($allPhotos) }})
            </button>
            <button type="button" data-gal-tab="puppies"
                    class="gal-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold bg-white text-[#4A231E] border border-[#E7CFC0] hover:border-[#F27B29] hover:text-[#F27B29] transition-all cursor-pointer">
                Adorable Puppies
            </button>
            <button type="button" data-gal-tab="families"
                    class="gal-tab-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold bg-white text-[#4A231E] border border-[#E7CFC0] hover:border-[#F27B29] hover:text-[#F27B29] transition-all cursor-pointer">
                Happy Pet Parents
            </button>
            @if(!empty($videoCards))
                <a href="#gallery-videos"
                   class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold bg-[#FFF0E4] text-[#A84B36] hover:bg-[#F27B29] hover:text-white transition-all">
                    Video Stories ({{ count($videoCards) }}) ↓
                </a>
            @endif
        </div>
    </div>
</section>

{{-- 2. MASONRY PHOTO WALL --}}
<section class="py-16 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div id="amairaGalleryGrid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-4 sm:gap-5">
            @foreach($allPhotos as $idx => $photo)
                <button type="button"
                        data-gal-item="{{ $photo['album'] }}"
                        data-gal-index="{{ $idx }}"
                        class="amaira-reveal group relative rounded-3xl overflow-hidden bg-[#FFF8F3] border-2 border-white shadow-[0_10px_28px_rgba(74,35,30,0.08)] hover:shadow-[0_20px_45px_rgba(74,35,30,0.16)] hover:-translate-y-1 transition-all duration-300 aspect-[4/4.2] cursor-pointer text-left">
                    <img src="{{ $photo['src'] }}"
                         onerror="this.onerror=null;this.src='{{ $photo['fallback'] }}';"
                         alt="{{ $photo['title'] }}"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-108">

                    <div class="absolute inset-0 bg-gradient-to-t from-[#361714]/80 via-transparent to-transparent opacity-80 group-hover:opacity-100 transition-opacity"></div>

                    <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 backdrop-blur-sm text-[10px] font-extrabold text-[#4A231E]">
                        {{ $photo['tag'] }}
                    </span>

                    <div class="absolute bottom-3 left-3 right-3 flex items-center justify-between gap-2 text-white">
                        <span class="text-xs font-bold truncate">{{ $photo['title'] }}</span>
                        <span class="w-7 h-7 rounded-full bg-[#F27B29] flex items-center justify-center shrink-0 opacity-90 group-hover:scale-110 transition-transform">
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
                        </span>
                    </div>
                </button>
            @endforeach
        </div>

        {{-- Live Video Trust Banner --}}
        <div class="mt-16 rounded-[2rem] bg-[#4A231E] text-white p-7 sm:p-10 flex flex-col lg:flex-row items-center justify-between gap-6 shadow-2xl amaira-reveal">
            <div class="text-center lg:text-left max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#25D366] animate-pulse"></span>
                    Zero Stock Photo Policy
                </span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold">Want to See Today’s Available Puppies Live?</h2>
                <p class="mt-2 text-sm text-[#EBD6C9]">
                    Book an instant 5-minute WhatsApp video call and see puppies playing live with their original vaccination booklet.
                </p>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . '! Please show me currently available puppies on live WhatsApp video call.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="px-6 py-3.5 rounded-full bg-[#25D366] hover:bg-[#1fb857] text-white text-sm font-extrabold shadow-lg transition-colors">
                    Start Live Video Call
                </a>
                <a href="{{ $breedsHref }}"
                   class="px-6 py-3.5 rounded-full bg-white text-[#4A231E] hover:bg-[#FFF8F3] text-sm font-extrabold shadow-lg transition-colors">
                    Browse All Breeds
                </a>
            </div>
        </div>
    </div>
</section>

{{-- 3. VIDEO REELS SECTION (FROM `videos` TABLE) --}}
@if(!empty($videoCards))
<section id="gallery-videos" class="py-16 lg:py-24 bg-[#FFF8F3] border-t border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10 amaira-reveal">
            <span class="inline-block px-3.5 py-1 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">
                Real Handover Reels
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E]">
                Watch Our Puppies Go to <span class="text-[#F27B29]">Loving Homes</span>
            </h2>
        </div>

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-5 amaira-reveal">
            @foreach($videoCards as $vid)
                <button type="button" data-gal-video="{{ $vid['code'] }}"
                        class="group relative aspect-[9/15] rounded-3xl overflow-hidden bg-[#4A231E] border-2 border-white shadow-lg hover:shadow-2xl hover:-translate-y-1 transition-all cursor-pointer text-left">
                    <img src="https://i.ytimg.com/vi/{{ $vid['code'] }}/hqdefault.jpg" alt="{{ $vid['title'] }}" loading="lazy"
                         class="w-full h-full object-cover opacity-90 group-hover:scale-105 transition-transform duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-[#240F0D]/90 via-transparent to-transparent"></div>
                    <span class="absolute inset-0 flex items-center justify-center">
                        <span class="w-13 h-13 rounded-full bg-[#F27B29] group-hover:bg-white text-white group-hover:text-[#F27B29] flex items-center justify-center shadow-2xl transition-all group-hover:scale-110">
                            <svg class="w-6 h-6 ml-0.5" fill="currentColor" viewBox="0 0 24 24"><path d="M8 5v14l11-7z"/></svg>
                        </span>
                    </span>
                    <p class="absolute bottom-3.5 left-3.5 right-3.5 text-xs sm:text-sm font-extrabold text-white truncate">{{ $vid['title'] }}</p>
                </button>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Lightbox Modal --}}
<div id="fullGalLightbox" class="fixed inset-0 z-[90] hidden bg-[#1F0E0C]/92 backdrop-blur-md items-center justify-center p-4">
    <button type="button" id="fgClose" aria-label="Close" class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center cursor-pointer">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <button type="button" id="fgPrev" aria-label="Prev" class="absolute left-3 sm:left-6 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center cursor-pointer">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    </button>
    <div class="text-center">
        <img id="fgImg" src="" alt="Preview" class="max-h-[78vh] max-w-[90vw] rounded-2xl shadow-2xl border-2 border-white/20 object-contain mx-auto">
        <p id="fgCaption" class="mt-3 text-sm font-bold text-[#FFD3B0]"></p>
    </div>
    <button type="button" id="fgNext" aria-label="Next" class="absolute right-3 sm:right-6 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center cursor-pointer">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    </button>
</div>

{{-- Video Player Modal --}}
<div id="galVideoModal" class="fixed inset-0 z-[95] hidden bg-[#1F0E0C]/92 backdrop-blur-md items-center justify-center p-4">
    <button type="button" id="gvClose" aria-label="Close Video" class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center cursor-pointer">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>
    <div class="w-full max-w-sm aspect-[9/16] rounded-3xl overflow-hidden bg-black shadow-2xl border-2 border-white/20">
        <iframe id="gvFrame" src="" title="Puppy Handover Video" class="w-full h-full border-0" allow="autoplay; encrypted-media" allowfullscreen></iframe>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const tabs  = document.querySelectorAll('.gal-tab-btn');
    const items = Array.from(document.querySelectorAll('[data-gal-item]'));

    tabs.forEach(tab => {
        tab.addEventListener('click', () => {
            const album = tab.getAttribute('data-gal-tab');
            tabs.forEach(t => {
                const active = t === tab;
                t.classList.toggle('bg-[#4A231E]', active);
                t.classList.toggle('text-white', active);
                t.classList.toggle('shadow-md', active);
                t.classList.toggle('bg-white', !active);
                t.classList.toggle('text-[#4A231E]', !active);
                t.classList.toggle('border', !active);
                t.classList.toggle('border-[#E7CFC0]', !active);
            });
            items.forEach(item => {
                const match = album === 'all' || item.getAttribute('data-gal-item') === album;
                item.classList.toggle('hidden', !match);
            });
        });
    });

    // Lightbox over currently visible photos
    const modal = document.getElementById('fullGalLightbox');
    const fgImg = document.getElementById('fgImg');
    const fgCap = document.getElementById('fgCaption');
    let visibleList = [];
    let cur = 0;

    function openModal(clickedBtn) {
        visibleList = items.filter(el => !el.classList.contains('hidden'));
        cur = visibleList.indexOf(clickedBtn);
        if (cur < 0) cur = 0;
        showCur();
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    function showCur() {
        const el = visibleList[cur];
        if (!el) return;
        const img = el.querySelector('img');
        fgImg.src = img.currentSrc || img.src;
        fgCap.textContent = img.alt || '';
    }
    function closeModal() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    items.forEach(btn => btn.addEventListener('click', () => openModal(btn)));
    document.getElementById('fgClose')?.addEventListener('click', closeModal);
    document.getElementById('fgPrev')?.addEventListener('click', () => { cur = (cur - 1 + visibleList.length) % visibleList.length; showCur(); });
    document.getElementById('fgNext')?.addEventListener('click', () => { cur = (cur + 1) % visibleList.length; showCur(); });
    modal?.addEventListener('click', e => { if (e.target === modal) closeModal(); });

    // Video modal
    const vModal = document.getElementById('galVideoModal');
    const vFrame = document.getElementById('gvFrame');
    function closeVid() { if (!vModal) return; vModal.classList.add('hidden'); vModal.classList.remove('flex'); if (vFrame) vFrame.src = ''; document.body.style.overflow = ''; }
    document.querySelectorAll('[data-gal-video]').forEach(btn => {
        btn.addEventListener('click', () => {
            vFrame.src = 'https://www.youtube.com/embed/' + encodeURIComponent(btn.getAttribute('data-gal-video')) + '?autoplay=1&rel=0';
            vModal.classList.remove('hidden');
            vModal.classList.add('flex');
            document.body.style.overflow = 'hidden';
        });
    });
    document.getElementById('gvClose')?.addEventListener('click', closeVid);
    vModal?.addEventListener('click', e => { if (e.target === vModal) closeVid(); });
    document.addEventListener('keydown', e => { if (e.key === 'Escape') { closeModal(); closeVid(); } });
});
</script>
@endpush
@endsection
