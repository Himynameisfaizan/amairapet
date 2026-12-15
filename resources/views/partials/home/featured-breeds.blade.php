@php
    $phoneRaw   = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw      = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl     = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $breedsHref = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');

    $breedFallbacks = [
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80',
    ];

    // Map category IDs to display names
    $catMap = [];
    if (isset($categories) && $categories->isNotEmpty()) {
        foreach ($categories as $c) {
            $catMap[(string) $c->cate_id] = $c->categories;
        }
    }

    // Prepare cards (from DB `products`, or clean sample fallback if DB empty)
    $cards = [];
    if (isset($featuredBreeds) && $featuredBreeds->isNotEmpty()) {
        foreach ($featuredBreeds->values() as $idx => $p) {
            $rawImg = ltrim((string) ($p->pro_img ?? ''), '/');
            $imgUrl = $rawImg !== ''
                ? (str_starts_with($rawImg, 'http')
                    ? $rawImg
                    : (str_starts_with($rawImg, 'uploads/') ? asset($rawImg) : asset('uploads/' . $rawImg)))
                : $breedFallbacks[$idx % count($breedFallbacks)];

            $temperRaw   = (string) ($p->temper ?: 'Friendly, Playful, Loyal');
            $temperChips = array_slice(array_filter(array_map('trim', explode(',', $temperRaw))), 0, 3);

            $cards[] = [
                'name'      => $p->pro_name ?: 'Pure Breed Puppy',
                'brand'     => $p->brand_name ?: $p->pro_name,
                'cate_id'   => (string) ($p->pro_cate ?? 'all'),
                'cate_name' => $catMap[(string) ($p->pro_cate ?? '')] ?? 'Pure Breed',
                'age'       => $p->age ?: '8 Weeks',
                'gender'    => $p->gender ?: 'Male / Female',
                'size'      => $p->size ?: 'Family Companion',
                'chips'     => $temperChips,
                'slug'      => $p->slug_url ?: '',
                'image'     => $imgUrl,
                'fallback'  => $breedFallbacks[$idx % count($breedFallbacks)],
            ];
        }
    } else {
        $defaults = [
            ['Golden Retriever Puppy', '104', 'Family Breeds', '8 Weeks', 'Male / Female', 'Medium to Large', ['Friendly', 'Intelligent', 'Gentle']],
            ['Shih Tzu Puppy', '102', 'Apartment Breeds', '8 Weeks', 'Male / Female', 'Small Apartment Dog', ['Affectionate', 'Calm', 'Fluffy']],
            ['Toy Poodle Puppy', '101', 'Toy Breeds', '8 Weeks', 'Male / Female', 'Toy Size', ['Hypoallergenic', 'Smart', 'Playful']],
            ['Siberian Husky Puppy', '105', 'Exotic Breeds', '8 Weeks', 'Male / Female', 'Medium Working', ['Energetic', 'Social', 'Striking']],
            ['Beagle Puppy', '102', 'Apartment Breeds', '8 Weeks', 'Male / Female', 'Small to Medium', ['Merry', 'Curious', 'Kid-Friendly']],
            ['German Shepherd Puppy', '103', 'Guard Breeds', '8 Weeks', 'Male / Female', 'Large Guardian', ['Loyal', 'Alert', 'Trainable']],
        ];
        foreach ($defaults as $idx => $d) {
            $cards[] = [
                'name'      => $d[0],
                'brand'     => $d[0],
                'cate_id'   => $d[1],
                'cate_name' => $d[2],
                'age'       => $d[3],
                'gender'    => $d[4],
                'size'      => $d[5],
                'chips'     => $d[6],
                'slug'      => '',
                'image'     => $breedFallbacks[$idx % count($breedFallbacks)],
                'fallback'  => $breedFallbacks[$idx % count($breedFallbacks)],
            ];
        }
    }

    // Build filter buttons only for categories that actually appear in the cards
    $presentCatIds = array_unique(array_column($cards, 'cate_id'));
    $filterPills = [];
    if (isset($categories) && $categories->isNotEmpty()) {
        foreach ($categories as $c) {
            if (in_array((string) $c->cate_id, $presentCatIds, true)) {
                $filterPills[] = [
                    'id'    => (string) $c->cate_id,
                    'label' => $c->categories,
                ];
            }
        }
    }
@endphp

<section id="featured-breeds" class="relative py-20 lg:py-28 bg-gradient-to-b from-[#FFF8F3] via-[#FFF8F3] to-[#FFFDFB] border-t border-[#F2E2D6] overflow-hidden">

    {{-- Subtle Warm Background Accent --}}
    <div aria-hidden="true" class="pointer-events-none absolute top-0 left-1/2 -translate-x-1/2 w-[680px] h-64 bg-[#F27B29]/8 rounded-full blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto amaira-reveal">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#A84B36] shadow-xs">
                <span class="w-2 h-2 rounded-full bg-[#F27B29]"></span>
                Handpicked Pure Breeds
            </span>
            <h2 class="mt-4 text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#4A231E] leading-[1.14]">
                Meet Puppies Ready for a <span class="text-[#F27B29]">Loving Home</span>
            </h2>
            <p class="mt-3 text-sm sm:text-base text-[#6B443B] leading-relaxed">
                Every puppy is raised with care, dewormed on schedule, and vet-checked before meeting your family. Tap any breed to view full care details or request live photos &amp; videos on WhatsApp.
            </p>
        </div>

        {{-- Interactive Category Filter Pills --}}
        @if(count($filterPills) > 1)
            <div class="mt-9 flex flex-wrap items-center justify-center gap-2.5 amaira-reveal" role="tablist" aria-label="Filter Puppies by Category">
                <button type="button"
                        data-breed-filter="all"
                        class="breed-filter-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer bg-[#4A231E] text-white shadow-md">
                    All Puppies
                </button>
                @foreach($filterPills as $pill)
                    <button type="button"
                            data-breed-filter="{{ $pill['id'] }}"
                            class="breed-filter-btn px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer bg-white text-[#4A231E] border border-[#E7CFC0] hover:border-[#F27B29] hover:text-[#F27B29]">
                        {{ $pill['label'] }}
                    </button>
                @endforeach
            </div>
        @endif

        {{-- =========================================================
             SPACIOUS 3-COLUMN EDITORIAL PUPPY CARDS
        ========================================================== --}}
        <div id="amairaBreedsGrid" class="mt-11 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-7">
            @foreach($cards as $idx => $puppy)
                @php
                    $detailUrl = $puppy['slug'] !== ''
                        ? url('/breed/' . $puppy['slug'])
                        : $breedsHref;

                    $waMessage = urlencode("Hi Amaira Pet Shop! I am interested in the {$puppy['name']}. Please share live photos, video, vaccination details, and price.");
                @endphp

                <article data-breed-card
                         data-breed-cat="{{ $puppy['cate_id'] }}"
                         class="amaira-reveal group bg-white rounded-[1.75rem] border border-[#F2E2D6] hover:border-[#F27B29]/70 overflow-hidden shadow-[0_10px_30px_rgba(74,35,30,0.06)] hover:shadow-[0_22px_50px_rgba(74,35,30,0.13)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col">

                    {{-- Tall Editorial Photo Frame --}}
                    <div class="relative aspect-[4/3] overflow-hidden bg-[#FFF0E4]">
                        <img src="{{ $puppy['image'] }}"
                             onerror="this.onerror=null;this.src='{{ $puppy['fallback'] }}';"
                             alt="{{ $puppy['name'] }} at Amaira Pet Shop"
                             loading="lazy"
                             class="w-full h-full object-cover transition-transform duration-500 ease-out group-hover:scale-108">

                        {{-- Soft Bottom Gradient --}}
                        <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#4A231E]/75 via-[#4A231E]/20 to-transparent"></div>

                        {{-- Top-Left Vet Verified Pill --}}
                        <div class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm text-[11px] font-extrabold text-[#4A231E] shadow-sm">
                            <span class="w-2 h-2 rounded-full bg-[#25D366]"></span>
                            <span>Vet Checked</span>
                        </div>

                        {{-- Top-Right Age Pill --}}
                        <div class="absolute top-3.5 right-3.5 px-3 py-1 rounded-full bg-[#4A231E]/85 backdrop-blur-sm text-[11px] font-bold text-[#FFD3B0]">
                            {{ $puppy['age'] }}
                        </div>

                        {{-- Bottom Left Gender & Size Tag --}}
                        <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between gap-2 text-white">
                            <span class="text-xs font-semibold text-[#FFF8F3] truncate">{{ $puppy['gender'] }}</span>
                            <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#F27B29]/90 text-white shrink-0">
                                {{ $puppy['cate_name'] }}
                            </span>
                        </div>
                    </div>

                    {{-- Card Content --}}
                    <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <a href="{{ $detailUrl }}" class="block">
                                <h3 class="text-lg sm:text-xl font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors line-clamp-1">
                                    {{ $puppy['name'] }}
                                </h3>
                            </a>

                            <p class="mt-1 text-xs font-semibold text-[#A84B36] line-clamp-1">
                                {{ $puppy['size'] }}
                            </p>

                            {{-- Temperament Trait Chips --}}
                            @if(!empty($puppy['chips']))
                                <div class="mt-3.5 flex flex-wrap gap-1.5">
                                    @foreach($puppy['chips'] as $chip)
                                        <span class="px-2.5 py-1 rounded-lg bg-[#FFF8F3] border border-[#F2E2D6] text-[11px] font-semibold text-[#6B443B] capitalize">
                                            {{ $chip }}
                                        </span>
                                    @endforeach
                                </div>
                            @endif
                        </div>

                        {{-- Dual Action Footer --}}
                        <div class="mt-5 pt-4 border-t border-[#F5EAE1] grid grid-cols-2 gap-2.5">
                            <a href="{{ $detailUrl }}"
                               class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-[#FFF8F3] border border-[#E7CFC0] hover:border-[#4A231E] text-[#4A231E] text-xs font-bold transition-colors">
                                <span>Breed Guide</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>

                            <a href="https://wa.me/{{ $wpIntl }}?text={{ $waMessage }}"
                               target="_blank"
                               rel="noopener noreferrer"
                               class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-xs font-bold shadow-sm transition-all">
                                <span>Live Video</span>
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.86 11.86 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.18-3.47-8.42z"/></svg>
                            </a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>

        {{-- Bottom Explore All Banner CTA --}}
        <div class="mt-12 amaira-reveal">
            <div class="rounded-3xl bg-[#4A231E] px-6 py-7 sm:px-9 sm:py-8 flex flex-col md:flex-row items-center justify-between gap-5 shadow-[0_18px_45px_rgba(74,35,30,0.16)]">
                <div class="text-center md:text-left">
                    <p class="text-xs font-bold uppercase tracking-wider text-[#FFD3B0]">Looking for a specific puppy?</p>
                    <h3 class="mt-1 text-xl sm:text-2xl font-extrabold text-white">
                        Explore All {{ max(25, $totalBreeds ?? 25) }}+ Pure Dog Breeds at Amaira
                    </h3>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                    <a href="{{ $breedsHref }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#ff8a3b] hover:to-[#b8553e] text-white text-sm font-bold shadow-lg transition-all">
                        <span>View All Breeds</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="tel:+91{{ substr($phoneRaw, -10) }}"
                       class="inline-flex items-center gap-2 px-5 py-3.5 rounded-full bg-white/10 hover:bg-white/20 border border-white/20 text-white text-sm font-bold transition-colors">
                        <span>Call Specialist</span>
                    </a>
                </div>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const filterBtns = document.querySelectorAll('.breed-filter-btn');
    const cards = document.querySelectorAll('[data-breed-card]');

    if (!filterBtns.length || !cards.length) return;

    filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
            const selected = btn.getAttribute('data-breed-filter');

            // Update active button state
            filterBtns.forEach(function (b) {
                const isActive = b === btn;
                b.classList.toggle('bg-[#4A231E]', isActive);
                b.classList.toggle('text-white', isActive);
                b.classList.toggle('shadow-md', isActive);
                b.classList.toggle('bg-white', !isActive);
                b.classList.toggle('text-[#4A231E]', !isActive);
                b.classList.toggle('border', !isActive);
                b.classList.toggle('border-[#E7CFC0]', !isActive);
            });

            // Smooth filter cards
            cards.forEach(function (card) {
                const cat = card.getAttribute('data-breed-cat');
                const show = selected === 'all' || cat === selected;

                if (show) {
                    card.classList.remove('hidden');
                    requestAnimationFrame(() => {
                        card.style.opacity = '1';
                        card.style.transform = 'translateY(0)';
                    });
                } else {
                    card.classList.add('hidden');
                }
            });
        });
    });
});
</script>
@endpush
