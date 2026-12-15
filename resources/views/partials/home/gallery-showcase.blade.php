@php
    $galleryHref = \Illuminate\Support\Facades\Route::has('gallery') ? route('gallery') : url('/gallery');
    $instaHref = !empty($siteContact->instagram) ? $siteContact->instagram : '#';

    $galleryFallbacks = [
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=900&q=85',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=700&q=80',
        'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=700&q=80',
    ];

    $photos = [];
    if (isset($galleryItems) && $galleryItems->isNotEmpty()) {
        foreach ($galleryItems->take(7)->values() as $idx => $g) {
            $raw = ltrim((string) ($g->image_path ?? ''), '/');
            $photos[] = [
                'src'      => $raw !== '' ? (str_starts_with($raw, 'http') ? $raw : asset($raw)) : $galleryFallbacks[$idx % count($galleryFallbacks)],
                'fallback' => $galleryFallbacks[$idx % count($galleryFallbacks)],
                'alt'      => 'Adorable puppy moment at Amaira Pet Shop #' . ($idx + 1),
            ];
        }
    } else {
        foreach ($galleryFallbacks as $idx => $url) {
            $photos[] = [
                'src'      => $url,
                'fallback' => $url,
                'alt'      => 'Adorable puppy moment at Amaira Pet Shop #' . ($idx + 1),
            ];
        }
    }
@endphp

<section id="puppy-gallery" class="relative py-20 lg:py-28 bg-[#FFF8F3] border-y border-[#F2E2D6] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-10 amaira-reveal">
            <div>
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">
                    Puppy Gallery
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E] leading-tight">
                    Precious Moments at <span class="text-[#F27B29]">Amaira Pet Shop</span>
                </h2>
            </div>
            <div class="flex flex-wrap items-center gap-2.5">
                <a href="{{ $galleryHref }}"
                   class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-xs sm:text-sm font-bold transition-colors">
                    <span>Full Photo Gallery</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                </a>
                @if($instaHref !== '#')
                    <a href="{{ $instaHref }}" target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-white border border-[#E7CFC0] hover:border-[#F27B29] text-[#4A231E] hover:text-[#F27B29] text-xs sm:text-sm font-bold transition-colors">
                        <span>Follow on Instagram</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Asymmetric Bento Photo Grid --}}
        <div class="grid grid-cols-2 md:grid-cols-4 gap-3.5 sm:gap-5 amaira-reveal">
            @foreach($photos as $idx => $photo)
                @php
                    $spanClass = match($idx) {
                        0 => 'col-span-2 row-span-2 aspect-[4/3.6] md:aspect-auto md:h-full',
                        5 => 'col-span-2 aspect-[16/9] md:aspect-[16/8]',
                        default => 'aspect-square',
                    };
                @endphp
                <button type="button"
                        data-lightbox-open="{{ $idx }}"
                        class="group relative {{ $spanClass }} rounded-3xl overflow-hidden bg-white border-2 border-white shadow-[0_10px_28px_rgba(74,35,30,0.08)] focus:outline-none cursor-pointer">
                    <img src="{{ $photo['src'] }}"
                         onerror="this.onerror=null;this.src='{{ $photo['fallback'] }}';"
                         alt="{{ $photo['alt'] }}"
                         loading="lazy"
                         class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-108">
                    <div class="absolute inset-0 bg-[#4A231E]/0 group-hover:bg-[#4A231E]/30 transition-colors duration-300 flex items-center justify-center">
                        <span class="opacity-0 group-hover:opacity-100 scale-90 group-hover:scale-100 transition-all duration-300 w-11 h-11 rounded-full bg-white/95 text-[#4A231E] flex items-center justify-center shadow-lg">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0zM10 7v6m3-3H7"/>
                            </svg>
                        </span>
                    </div>
                </button>
            @endforeach
        </div>
    </div>
</section>

{{-- Fullscreen Lightbox Modal --}}
<div id="amairaLightbox"
     class="fixed inset-0 z-[90] hidden bg-[#1F0E0C]/92 backdrop-blur-md items-center justify-center p-4">
    <button type="button" id="lbCloseBtn" aria-label="Close Lightbox"
            class="absolute top-5 right-5 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center transition-colors cursor-pointer">
        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
    </button>

    <button type="button" id="lbPrevBtn" aria-label="Previous Photo"
            class="absolute left-3 sm:left-6 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
    </button>

    <img id="lbImage" src="" alt="Amaira Puppy Preview"
         class="max-h-[82vh] max-w-[90vw] rounded-2xl shadow-2xl border-2 border-white/20 object-contain">

    <button type="button" id="lbNextBtn" aria-label="Next Photo"
            class="absolute right-3 sm:right-6 w-11 h-11 rounded-full bg-white/15 hover:bg-[#F27B29] text-white flex items-center justify-center transition-colors cursor-pointer">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
    </button>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const triggers = document.querySelectorAll('[data-lightbox-open]');
    const modal    = document.getElementById('amairaLightbox');
    const lbImg    = document.getElementById('lbImage');
    const closeBtn = document.getElementById('lbCloseBtn');
    const prevBtn  = document.getElementById('lbPrevBtn');
    const nextBtn  = document.getElementById('lbNextBtn');

    if (!triggers.length || !modal || !lbImg) return;

    const sources = Array.from(triggers).map(btn => btn.querySelector('img').currentSrc || btn.querySelector('img').src);
    let idx = 0;

    function openLb(i) {
        idx = (i + sources.length) % sources.length;
        // Read live rendered src (uses fallback automatically if local file failed)
        const liveImg = triggers[idx].querySelector('img');
        lbImg.src = liveImg ? (liveImg.currentSrc || liveImg.src) : sources[idx];
        modal.classList.remove('hidden');
        modal.classList.add('flex');
        document.body.style.overflow = 'hidden';
    }
    function closeLb() {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
        document.body.style.overflow = '';
    }

    triggers.forEach((btn, i) => btn.addEventListener('click', () => openLb(i)));
    if (closeBtn) closeBtn.addEventListener('click', closeLb);
    if (prevBtn)  prevBtn.addEventListener('click', () => openLb(idx - 1));
    if (nextBtn)  nextBtn.addEventListener('click', () => openLb(idx + 1));

    modal.addEventListener('click', e => { if (e.target === modal) closeLb(); });
    document.addEventListener('keydown', e => {
        if (modal.classList.contains('hidden')) return;
        if (e.key === 'Escape') closeLb();
        if (e.key === 'ArrowLeft') openLb(idx - 1);
        if (e.key === 'ArrowRight') openLb(idx + 1);
    });
});
</script>
@endpush
