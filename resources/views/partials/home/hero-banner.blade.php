@php
    $phoneRaw   = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9999558041'));
    $wpRaw      = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl     = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $breedsHref = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');

    // Clean brand name replacement if old dummy data is still in DB
    $cleanBrandText = function (?string $text): string {
        if (!$text) return '';
        return str_ireplace(['Kyra Pet Shop', 'Kyra'], ['Amaira Pet Shop', 'Amaira'], $text);
    };

    // High-resolution warm fallback images (used automatically if local upload file is missing)
    $fallbackPhotos = [
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=1100&q=85',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1100&q=85',
        'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1100&q=85',
    ];

    // Build slides from `banners` table, fallback to `hero_section`, fallback to curated defaults
    $heroSlides = [];
    if (isset($banners) && $banners->isNotEmpty()) {
        foreach ($banners->values() as $idx => $b) {
            $rawPath = ltrim((string) ($b->banner_path ?? ''), '/');
            $imgUrl  = $rawPath !== ''
                ? (str_starts_with($rawPath, 'http') ? $rawPath : asset($rawPath))
                : $fallbackPhotos[$idx % count($fallbackPhotos)];

            $heroSlides[] = [
                'badge'       => $idx === 0 ? 'Be A Dog Parent • Pure Breed Puppies' : ($idx === 1 ? 'Vet-Checked & Vaccinated' : 'Transparent Health Records'),
                'title'       => $cleanBrandText($b->title ?: 'Bring Home a Happy, Healthy Puppy You Can Trust.'),
                'description' => $cleanBrandText($b->description ?: 'Vet-checked, fully vaccinated pure breed puppies raised with genuine care. Meet your puppy in person or via live WhatsApp video call before deciding.'),
                'image'       => $imgUrl,
                'fallback'    => $fallbackPhotos[$idx % count($fallbackPhotos)],
                'tag_title'   => $idx === 0 ? '100% Vet-Verified' : ($idx === 1 ? 'Live Video Visit' : 'Lifetime Guidance'),
                'tag_sub'     => $idx === 0 ? 'Original vaccination card included' : ($idx === 1 ? 'See puppies live before booking' : 'Free diet & training support'),
            ];
        }
    } elseif (!empty($hero)) {
        $rawPath = ltrim((string) ($hero->image_url ?? ''), '/');
        $heroSlides[] = [
            'badge'       => 'Be A Dog Parent • Pure Breed Puppies',
            'title'       => $cleanBrandText($hero->title ?? 'Bring Home a Happy, Healthy Puppy You Can Trust.'),
            'description' => $cleanBrandText($hero->description ?? 'Vet-checked, fully vaccinated pure breed puppies raised with love and transparency.'),
            'image'       => $rawPath !== '' ? asset($rawPath) : $fallbackPhotos[0],
            'fallback'    => $fallbackPhotos[0],
            'tag_title'   => '100% Vet-Verified',
            'tag_sub'     => 'Original vaccination card included',
        ];
    } else {
        $heroSlides[] = [
            'badge'       => 'Be A Dog Parent • Pure Breed Puppies',
            'title'       => 'Bring Home a Happy, Healthy Puppy You Can Trust.',
            'description' => 'Discover playful, vet-checked, and fully vaccinated pure breed puppies at Amaira Pet Shop. Transparent health records, ethical guidance, and lifetime care support.',
            'image'       => $fallbackPhotos[0],
            'fallback'    => $fallbackPhotos[0],
            'tag_title'   => '100% Vet-Verified',
            'tag_sub'     => 'Original vaccination card included',
        ];
    }
@endphp

<section id="amairaHeroSection" class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-8 pb-20 lg:pt-14 lg:pb-28">

    {{-- Soft Organic Ambient Glows --}}
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#F27B29]/10 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute top-1/3 -right-24 w-[420px] h-[420px] rounded-full bg-[#A84B36]/10 blur-3xl"></div>

    {{-- Subtle Warm Dot Grid Pattern --}}
    <div aria-hidden="true" class="pointer-events-none absolute inset-0 opacity-[0.28]"
         style="background-image: radial-gradient(#D9B49B 1px, transparent 1px); background-size: 28px 28px;"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">

            {{-- =========================================================
                 LEFT COLUMN: EDITORIAL COPY + DUAL HIGH-TRUST CTAs
            ========================================================== --}}
            <div class="lg:col-span-6 space-y-6 text-center lg:text-left">

                {{-- Eyebrow Trust Pill --}}
                <div class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-[#F2E2D6] shadow-[0_4px_16px_rgba(74,35,30,0.06)]">
                    <span class="w-2 h-2 rounded-full bg-[#F27B29]"></span>
                    <span id="heroSlideBadge" class="text-xs font-bold tracking-wide text-[#A84B36] uppercase">
                        {{ $heroSlides[0]['badge'] }}
                    </span>
                </div>

                {{-- Dynamic Headline --}}
                <h1 id="heroSlideTitle"
                    class="text-4xl sm:text-5xl lg:text-[54px] font-extrabold text-[#4A231E] leading-[1.1] tracking-tight transition-opacity duration-300">
                    {{ $heroSlides[0]['title'] }}
                </h1>

                {{-- Dynamic Description --}}
                <p id="heroSlideDesc"
                   class="text-base sm:text-lg text-[#6B443B] leading-relaxed max-w-xl mx-auto lg:mx-0 transition-opacity duration-300">
                    {{ $heroSlides[0]['description'] }}
                </p>

                {{-- Dual Action Buttons --}}
                <div class="flex flex-col sm:flex-row items-center justify-center lg:justify-start gap-3.5 pt-1">
                    <a href="#featured-breeds"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-7 py-4 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-sm sm:text-base font-bold shadow-[0_12px_28px_rgba(242,123,41,0.34)] hover:shadow-[0_14px_34px_rgba(168,75,54,0.4)] hover:-translate-y-0.5 transition-all duration-200">
                        <span>Explore Available Puppies</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>

                    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi Amaira Pet Shop! I would like to book a live WhatsApp video call to see available puppies.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 px-6 py-4 rounded-full bg-white border-2 border-[#4A231E]/15 hover:border-[#F27B29] text-[#4A231E] hover:text-[#A84B36] text-sm sm:text-base font-bold shadow-sm hover:-translate-y-0.5 transition-all duration-200">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#25D366] animate-pulse"></span>
                        <span>Book Live Video Call</span>
                    </a>
                </div>

                {{-- Inline Social Proof Strip + Slide Controls --}}
                <div class="pt-4 flex flex-col sm:flex-row items-center justify-center lg:justify-between gap-5 border-t border-[#EEDACB]">
                    <div class="flex items-center gap-3.5">
                        {{-- Stacked Pet-Parent Avatars --}}
                        <div class="flex -space-x-2.5">
                            <span class="w-9 h-9 rounded-full bg-[#F27B29] text-white text-xs font-bold flex items-center justify-center ring-2 ring-[#FFF8F3]">AR</span>
                            <span class="w-9 h-9 rounded-full bg-[#A84B36] text-white text-xs font-bold flex items-center justify-center ring-2 ring-[#FFF8F3]">NK</span>
                            <span class="w-9 h-9 rounded-full bg-[#4A231E] text-white text-xs font-bold flex items-center justify-center ring-2 ring-[#FFF8F3]">PS</span>
                            <span class="w-9 h-9 rounded-full bg-[#FFE6D2] text-[#A84B36] text-[11px] font-extrabold flex items-center justify-center ring-2 ring-[#FFF8F3]">500+</span>
                        </div>
                        <div class="text-left">
                            <div class="flex items-center gap-1 text-[#F27B29]">
                                @for($s = 0; $s < 5; $s++)
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.378 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.378-2.454a1 1 0 00-1.175 0l-3.378 2.454c-.784.57-1.838-.197-1.539-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                @endfor
                                <span class="ml-1 text-xs font-extrabold text-[#4A231E]">4.9/5</span>
                            </div>
                            <p class="text-xs text-[#6B443B] font-medium">Trusted by Happy Dog Parents</p>
                        </div>
                    </div>

                    {{-- Carousel Controls (shown if >1 slides) --}}
                    @if(count($heroSlides) > 1)
                        <div class="flex items-center gap-2">
                            <button type="button" id="heroPrevBtn" aria-label="Previous Slide"
                                    class="w-9 h-9 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:bg-[#4A231E] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                            </button>
                            <div id="heroDots" class="flex items-center gap-1.5 px-1">
                                @foreach($heroSlides as $dotIdx => $slide)
                                    <button type="button"
                                            data-hero-dot="{{ $dotIdx }}"
                                            aria-label="Go to slide {{ $dotIdx + 1 }}"
                                            class="h-2 rounded-full transition-all duration-300 cursor-pointer {{ $dotIdx === 0 ? 'w-6 bg-[#F27B29]' : 'w-2 bg-[#D9B49B] hover:bg-[#A84B36]' }}">
                                    </button>
                                @endforeach
                            </div>
                            <button type="button" id="heroNextBtn" aria-label="Next Slide"
                                    class="w-9 h-9 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:bg-[#4A231E] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </button>
                        </div>
                    @endif
                </div>
            </div>

            {{-- =========================================================
                 RIGHT COLUMN: WARM EDITORIAL ARCH/BENTO VISUAL STAGE
            ========================================================== --}}
            <div class="lg:col-span-6 relative">
                <div class="relative mx-auto max-w-lg lg:max-w-none">

                    {{-- Decorative Warm Offset Frame Behind Image --}}
                    <div aria-hidden="true"
                         class="absolute -inset-2.5 sm:-inset-3.5 rounded-[2.4rem] bg-gradient-to-tr from-[#F27B29]/25 via-[#F18A7E]/15 to-[#4A231E]/10 -rotate-2"></div>

                    {{-- Main Hero Image Stage --}}
                    <div class="relative rounded-[2rem] overflow-hidden bg-[#4A231E] shadow-[0_28px_65px_rgba(74,35,30,0.20)] border-4 border-white aspect-[4/3] sm:aspect-[16/12]">
                        @foreach($heroSlides as $sIdx => $slide)
                            <img src="{{ $slide['image'] }}"
                                 onerror="this.onerror=null;this.src='{{ $slide['fallback'] }}';"
                                 alt="{{ $slide['title'] }}"
                                 data-hero-img="{{ $sIdx }}"
                                 class="absolute inset-0 w-full h-full object-cover transition-all duration-700 ease-out {{ $sIdx === 0 ? 'opacity-100 scale-100' : 'opacity-0 scale-105 pointer-events-none' }}">
                        @endforeach

                        {{-- Subtle Warm Bottom Gradient for Overlay Contrast --}}
                        <div class="absolute inset-0 bg-gradient-to-t from-[#4A231E]/65 via-transparent to-transparent"></div>

                        {{-- Top-Right Verified Health Stamp --}}
                        <div class="absolute top-4 right-4 sm:top-5 sm:right-5 bg-white/95 backdrop-blur-md rounded-2xl px-3.5 py-2.5 shadow-lg border border-[#F2E2D6] flex items-center gap-2.5 amaira-float-slow">
                            <div class="w-9 h-9 rounded-xl bg-[#FFF0E4] text-[#F27B29] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                            </div>
                            <div class="text-left">
                                <p id="heroTagTitle" class="text-xs font-extrabold text-[#4A231E] leading-tight">{{ $heroSlides[0]['tag_title'] }}</p>
                                <p id="heroTagSub" class="text-[11px] text-[#6B443B] leading-tight mt-0.5">{{ $heroSlides[0]['tag_sub'] }}</p>
                            </div>
                        </div>

                        {{-- Bottom-Left Espresso Glass Card --}}
                        <div class="absolute bottom-4 left-4 right-4 sm:right-auto sm:bottom-5 sm:left-5 bg-[#4A231E]/88 backdrop-blur-md text-white rounded-2xl px-4 py-3 border border-white/15 flex items-center justify-between sm:justify-start gap-4">
                            <div>
                                <p class="text-[11px] font-semibold uppercase tracking-wider text-[#FFD3B0]">Health Guarantee</p>
                                <p class="text-sm font-bold text-white">Dewormed &amp; Age-Vaccinated</p>
                            </div>
                            <span class="px-2.5 py-1 rounded-full bg-[#F27B29] text-white text-[11px] font-bold shrink-0">
                                {{ ($totalBreeds > 0 ? $totalBreeds : 25) }}+ Breeds
                            </span>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        {{-- =========================================================
             INTEGRATED 4-PILLAR FLOATING TRUST BAR (Unique to Amaira)
        ========================================================== --}}
        <div class="mt-12 lg:mt-16 amaira-reveal">
            <div class="bg-white rounded-3xl border border-[#F2E2D6] shadow-[0_18px_45px_rgba(74,35,30,0.07)] p-5 sm:p-6 lg:p-7">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 lg:gap-6 divide-y sm:divide-y-0 lg:divide-x divide-[#F5EAE1]">

                    {{-- Pillar 1 --}}
                    <div class="flex items-start gap-3.5 pt-1 sm:pt-0">
                        <div class="w-11 h-11 rounded-2xl bg-[#FFF0E4] text-[#F27B29] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-[#4A231E]">100% Pure Breed</h2>
                            <p class="text-xs text-[#6B443B] mt-0.5 leading-relaxed">Verified bloodlines with honest parent &amp; KCI guidance.</p>
                        </div>
                    </div>

                    {{-- Pillar 2 --}}
                    <div class="flex items-start gap-3.5 pt-4 sm:pt-0 lg:pl-6">
                        <div class="w-11 h-11 rounded-2xl bg-[#FFF0E4] text-[#A84B36] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-[#4A231E]">Vet-Checked Records</h2>
                            <p class="text-xs text-[#6B443B] mt-0.5 leading-relaxed">Original vaccination &amp; deworming book shown upfront.</p>
                        </div>
                    </div>

                    {{-- Pillar 3 --}}
                    <div class="flex items-start gap-3.5 pt-4 sm:pt-0 lg:pl-6">
                        <div class="w-11 h-11 rounded-2xl bg-[#FFF0E4] text-[#F27B29] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-[#4A231E]">Visit or Video Call</h2>
                            <p class="text-xs text-[#6B443B] mt-0.5 leading-relaxed">Meet your puppy live at our store or on WhatsApp video.</p>
                        </div>
                    </div>

                    {{-- Pillar 4 --}}
                    <div class="flex items-start gap-3.5 pt-4 sm:pt-0 lg:pl-6">
                        <div class="w-11 h-11 rounded-2xl bg-[#FFF0E4] text-[#A84B36] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"/>
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-sm font-extrabold text-[#4A231E]">Lifetime Parent Support</h2>
                            <p class="text-xs text-[#6B443B] mt-0.5 leading-relaxed">Personalised diet chart, grooming &amp; training help anytime.</p>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const slides = @json($heroSlides);
    if (!slides || slides.length <= 1) return;

    let current = 0;
    let timer = null;

    const badgeEl    = document.getElementById('heroSlideBadge');
    const titleEl    = document.getElementById('heroSlideTitle');
    const descEl     = document.getElementById('heroSlideDesc');
    const tagTitleEl = document.getElementById('heroTagTitle');
    const tagSubEl   = document.getElementById('heroTagSub');
    const imgs       = document.querySelectorAll('[data-hero-img]');
    const dots       = document.querySelectorAll('[data-hero-dot]');
    const prevBtn    = document.getElementById('heroPrevBtn');
    const nextBtn    = document.getElementById('heroNextBtn');

    function renderSlide(index) {
        current = (index + slides.length) % slides.length;
        const item = slides[current];

        // Smooth fade text swap
        if (titleEl) titleEl.style.opacity = '0';
        if (descEl)  descEl.style.opacity  = '0';

        setTimeout(function () {
            if (badgeEl)    badgeEl.textContent    = item.badge;
            if (titleEl)    titleEl.textContent    = item.title;
            if (descEl)     descEl.textContent     = item.description;
            if (tagTitleEl) tagTitleEl.textContent = item.tag_title;
            if (tagSubEl)   tagSubEl.textContent   = item.tag_sub;
            if (titleEl)    titleEl.style.opacity  = '1';
            if (descEl)     descEl.style.opacity   = '1';
        }, 160);

        imgs.forEach(function (img, idx) {
            const active = idx === current;
            img.classList.toggle('opacity-100', active);
            img.classList.toggle('scale-100', active);
            img.classList.toggle('opacity-0', !active);
            img.classList.toggle('scale-105', !active);
            img.classList.toggle('pointer-events-none', !active);
        });

        dots.forEach(function (dot, idx) {
            const active = idx === current;
            dot.classList.toggle('w-6', active);
            dot.classList.toggle('bg-[#F27B29]', active);
            dot.classList.toggle('w-2', !active);
            dot.classList.toggle('bg-[#D9B49B]', !active);
        });
    }

    function resetTimer() {
        clearInterval(timer);
        timer = setInterval(() => renderSlide(current + 1), 5500);
    }

    if (prevBtn) prevBtn.addEventListener('click', () => { renderSlide(current - 1); resetTimer(); });
    if (nextBtn) nextBtn.addEventListener('click', () => { renderSlide(current + 1); resetTimer(); });
    dots.forEach(dot => {
        dot.addEventListener('click', () => {
            renderSlide(parseInt(dot.getAttribute('data-hero-dot'), 10));
            resetTimer();
        });
    });

    resetTimer();
});
</script>
@endpush
