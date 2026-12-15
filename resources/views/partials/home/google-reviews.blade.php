@php
    $googleReviews = [
        [
            'name'     => 'Rohan & Meera Malhotra',
            'initials' => 'RM',
            'avatarBg' => '#F27B29',
            'breed'    => 'Golden Retriever Parent',
            'location' => 'South Delhi',
            'time'     => '2 weeks ago',
            'rating'   => 5,
            'text'     => 'Best decision bringing our Golden Retriever home from Amaira Pet Shop! They showed us the live puppy on video call first, shared the original vaccination card with vet stamps, and even followed up after a week to check his diet routine.',
        ],
        [
            'name'     => 'Ananya Verma',
            'initials' => 'AV',
            'avatarBg' => '#A84B36',
            'breed'    => 'Shih Tzu Parent',
            'location' => 'Noida',
            'time'     => '1 month ago',
            'rating'   => 5,
            'text'     => 'Main first-time dog parent thi aur kaafi nervous thi about health and grooming. Amaira team ne bahut patiently Shih Tzu aur Toy Poodle ka difference samjhaya. Hamara puppy super active, healthy aur ghar mein bilkul adjust ho gaya hai!',
        ],
        [
            'name'     => 'Siddharth Kapoor',
            'initials' => 'SK',
            'avatarBg' => '#4A231E',
            'breed'    => 'Siberian Husky Parent',
            'location' => 'Gurgaon',
            'time'     => '1 month ago',
            'rating'   => 5,
            'text'     => '100% transparent experience. Unlike other places that only send forwarded photos, Amaira invited us to visit, meet the puppy, and verify every record. They also gave us an honest summer care checklist for Delhi weather. Highly recommended!',
        ],
        [
            'name'     => 'Priya & Kunal Sharma',
            'initials' => 'PK',
            'avatarBg' => '#D96B27',
            'breed'    => 'Toy Poodle Parent',
            'location' => 'West Delhi',
            'time'     => '2 months ago',
            'rating'   => 5,
            'text'     => 'We wanted a low-shedding apartment dog for our parents and kids. Amaira Pet Shop suggested a Toy Poodle and guided us through every detail—from starter kibble to potty training. Pure breed quality and genuinely caring people.',
        ],
        [
            'name'     => 'Vikramjeet Singh',
            'initials' => 'VS',
            'avatarBg' => '#8F3D2B',
            'breed'    => 'German Shepherd Parent',
            'location' => 'Dwarka, New Delhi',
            'time'     => '3 months ago',
            'rating'   => 5,
            'text'     => 'Heavy-bone pure German Shepherd puppy mila with proper deworming & vaccination booklet. Clear pricing without any hidden charges, aur aaj bhi koi diet ya training doubt ho toh WhatsApp par turant reply mil jata hai.',
        ],
        [
            'name'     => 'Neha Bansal',
            'initials' => 'NB',
            'avatarBg' => '#5C2C26',
            'breed'    => 'Beagle Parent',
            'location' => 'Faridabad',
            'time'     => '3 months ago',
            'rating'   => 5,
            'text'     => 'Such a warm and clean setup! Our little Beagle puppy is super playful and vet-certified healthy. Thank you Amaira Pet Shop for making our family complete with such honesty and care.',
        ],
    ];

    $ratingBars = [
        ['star' => 5, 'pct' => 94],
        ['star' => 4, 'pct' => 5],
        ['star' => 3, 'pct' => 1],
        ['star' => 2, 'pct' => 0],
        ['star' => 1, 'pct' => 0],
    ];
@endphp

<section id="google-reviews" class="relative py-20 lg:py-28 bg-[#FFFDFB] overflow-hidden">

    {{-- Subtle Ambient Warm Glow --}}
    <div aria-hidden="true" class="pointer-events-none absolute top-10 right-0 w-96 h-96 rounded-full bg-[#F27B29]/8 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- =========================================================
             TOP GOOGLE-VERIFIED SUMMARY DASHBOARD CARD
        ========================================================== --}}
        <div class="rounded-[2rem] bg-white border border-[#F2E2D6] shadow-[0_18px_50px_rgba(74,35,30,0.07)] p-6 sm:p-8 lg:p-10 amaira-reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                {{-- Left: Overall Google Score --}}
                <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col items-start sm:items-center lg:items-start gap-4 lg:border-r lg:border-[#F2E2D6] lg:pr-8">
                    <div class="inline-flex items-center gap-2.5 px-3.5 py-1.5 rounded-full bg-[#F8FAFC] border border-[#E2E8F0]">
                        <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24">
                            <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.54 5.54 0 01-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89z"/>
                            <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.9l-3.88-3.02c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.96H1.27v3.11A12 12 0 0012 24z"/>
                            <path fill="#FBBC05" d="M5.28 14.27A7.2 7.2 0 014.9 12c0-.79.14-1.55.38-2.27V6.62H1.27A12 12 0 000 12c0 1.94.46 3.77 1.27 5.38l4.01-3.11z"/>
                            <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.27 6.62l4.01 3.11c.95-2.85 3.6-4.96 6.72-4.96z"/>
                        </svg>
                        <span class="text-xs font-extrabold text-[#1E293B]">Google Verified Reviews</span>
                    </div>

                    <div class="flex items-end gap-3">
                        <span class="text-5xl sm:text-6xl font-extrabold text-[#4A231E] leading-none">4.9</span>
                        <div class="pb-1">
                            <div class="flex items-center gap-0.5 text-[#FBBC05]">
                                @for($s = 0; $s < 5; $s++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.378 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.378-2.454a1 1 0 00-1.175 0l-3.378 2.454c-.784.57-1.838-.197-1.539-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                @endfor
                            </div>
                            <p class="text-xs font-semibold text-[#6B443B] mt-1">Based on 180+ Pet Parent Reviews</p>
                        </div>
                    </div>
                </div>

                {{-- Middle: Star Distribution Bars --}}
                <div class="lg:col-span-4 space-y-2">
                    @foreach($ratingBars as $bar)
                        <div class="flex items-center gap-3 text-xs">
                            <span class="w-8 font-bold text-[#4A231E] shrink-0">{{ $bar['star'] }} ★</span>
                            <div class="flex-1 h-2 rounded-full bg-[#FFF0E4] overflow-hidden">
                                <div class="h-full rounded-full bg-gradient-to-r from-[#FBBC05] to-[#F27B29]" style="width: {{ $bar['pct'] }}%"></div>
                            </div>
                            <span class="w-8 text-right font-semibold text-[#8C685D] shrink-0">{{ $bar['pct'] }}%</span>
                        </div>
                    @endforeach
                </div>

                {{-- Right: Headline & Trust Action Buttons --}}
                <div class="lg:col-span-4 space-y-4">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4A231E] leading-tight">
                        Loved by Real Families Across Delhi NCR
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B443B] leading-relaxed">
                        Every review below comes from verified dog parents who visited Amaira Pet Shop and welcomed home a healthy, vaccinated puppy.
                    </p>
                    <div class="flex flex-wrap items-center gap-2.5 pt-1">
                        <a href="#inquiry-section"
                           class="inline-flex items-center gap-1.5 px-4 py-2.5 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-xs font-bold transition-colors">
                            <span>Visit &amp; Meet Puppies</span>
                        </a>
                        <span class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full bg-[#EBF9F0] text-[#1D8F4E] text-xs font-bold">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            100% Authentic Feedback
                        </span>
                    </div>
                </div>

            </div>
        </div>

        {{-- =========================================================
             INTERACTIVE 3-CARD REVIEW SLIDER DECK
        ========================================================== --}}
        <div class="mt-10 amaira-reveal">
            <div id="amairaReviewGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($googleReviews as $rIdx => $rev)
                    <article data-review-card
                             data-review-page="{{ intdiv($rIdx, 3) }}"
                             class="{{ $rIdx >= 3 ? 'hidden' : '' }} group bg-white rounded-3xl border border-[#F2E2D6] hover:border-[#F27B29]/70 p-6 shadow-[0_10px_28px_rgba(74,35,30,0.05)] hover:shadow-[0_18px_42px_rgba(74,35,30,0.11)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">

                        <div>
                            {{-- Top Reviewer Header --}}
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    <div class="w-11 h-11 rounded-full text-white text-sm font-extrabold flex items-center justify-center shrink-0 shadow-sm"
                                         style="background-color: {{ $rev['avatarBg'] }};">
                                        {{ $rev['initials'] }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <h3 class="text-sm font-extrabold text-[#4A231E] truncate">{{ $rev['name'] }}</h3>
                                            {{-- Blue Google-Style Verified Tick --}}
                                            <svg class="w-4 h-4 text-[#1D9BF0] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-label="Verified Reviewer">
                                                <path d="M22.5 12.5c0-1.58-.875-2.95-2.148-3.6.154-.435.238-.905.238-1.4 0-2.21-1.71-3.998-3.818-3.998-.47 0-.92.084-1.336.25C14.818 2.415 13.51 1.5 12 1.5s-2.816.917-3.437 2.25c-.415-.165-.866-.25-1.336-.25-2.11 0-3.818 1.79-3.818 4 0 .494.083.964.237 1.4-1.272.65-2.147 2.018-2.147 3.6 0 1.495.782 2.798 1.942 3.486-.02.17-.032.34-.032.514 0 2.21 1.708 4 3.818 4 .47 0 .92-.086 1.335-.25.62 1.334 1.926 2.25 3.437 2.25 1.512 0 2.818-.916 3.437-2.25.415.163.865.248 1.336.248 2.11 0 3.818-1.79 3.818-4 0-.174-.012-.344-.033-.513 1.158-.687 1.943-1.99 1.943-3.484zm-6.616-3.334l-4.334 6.5a.749.749 0 01-1.154.114l-2.25-2.25a.75.75 0 111.06-1.06l1.606 1.605 3.822-5.733a.75.75 0 011.25.824z"/>
                                            </svg>
                                        </div>
                                        <p class="text-[11px] font-medium text-[#8C685D] truncate">
                                            {{ $rev['location'] }} • {{ $rev['time'] }}
                                        </p>
                                    </div>
                                </div>

                                {{-- Crisp Google G Badge --}}
                                <div class="w-8 h-8 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.54 5.54 0 01-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89z"/>
                                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.9l-3.88-3.02c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.96H1.27v3.11A12 12 0 0012 24z"/>
                                        <path fill="#FBBC05" d="M5.28 14.27A7.2 7.2 0 014.9 12c0-.79.14-1.55.38-2.27V6.62H1.27A12 12 0 000 12c0 1.94.46 3.77 1.27 5.38l4.01-3.11z"/>
                                        <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.27 6.62l4.01 3.11c.95-2.85 3.6-4.96 6.72-4.96z"/>
                                    </svg>
                                </div>
                            </div>

                            {{-- Stars + Adopted Breed Tag --}}
                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-0.5 text-[#FBBC05]">
                                    @for($st = 0; $st < $rev['rating']; $st++)
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.378 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.378-2.454a1 1 0 00-1.175 0l-3.378 2.454c-.784.57-1.838-.197-1.539-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                    @endfor
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FFF0E4] text-[#A84B36]">
                                    {{ $rev['breed'] }}
                                </span>
                            </div>

                            {{-- Review Copy --}}
                            <p class="mt-4 text-sm text-[#4A231E] leading-relaxed">
                                “{{ $rev['text'] }}”
                            </p>
                        </div>

                        {{-- Footer Stamp --}}
                        <div class="mt-5 pt-3.5 border-t border-[#F6ECE4] flex items-center justify-between text-[11px] text-[#8C685D] font-semibold">
                            <span class="inline-flex items-center gap-1 text-[#1D8F4E]">
                                <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                Verified Adoption
                            </span>
                            <span>Posted on Google</span>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Carousel Pagination Controls --}}
            <div class="mt-8 flex items-center justify-center gap-3">
                <button type="button" id="revPrevBtn" aria-label="Previous Reviews"
                        class="w-10 h-10 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:bg-[#4A231E] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                </button>

                <div class="flex items-center gap-2">
                    <button type="button" data-rev-dot="0" aria-label="Reviews Page 1"
                            class="h-2.5 w-7 rounded-full bg-[#F27B29] transition-all cursor-pointer"></button>
                    <button type="button" data-rev-dot="1" aria-label="Reviews Page 2"
                            class="h-2.5 w-2.5 rounded-full bg-[#D9B49B] hover:bg-[#A84B36] transition-all cursor-pointer"></button>
                </div>

                <button type="button" id="revNextBtn" aria-label="Next Reviews"
                        class="w-10 h-10 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:bg-[#4A231E] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                </button>
            </div>
        </div>

    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const cards   = document.querySelectorAll('[data-review-card]');
    const dots    = document.querySelectorAll('[data-rev-dot]');
    const prevBtn = document.getElementById('revPrevBtn');
    const nextBtn = document.getElementById('revNextBtn');
    const totalPages = 2;
    let currentPage = 0;

    if (!cards.length) return;

    function showReviewPage(page) {
        currentPage = (page + totalPages) % totalPages;
        cards.forEach(card => {
            const p = parseInt(card.getAttribute('data-review-page'), 10);
            card.classList.toggle('hidden', p !== currentPage);
        });
        dots.forEach((dot, idx) => {
            const active = idx === currentPage;
            dot.classList.toggle('w-7', active);
            dot.classList.toggle('bg-[#F27B29]', active);
            dot.classList.toggle('w-2.5', !active);
            dot.classList.toggle('bg-[#D9B49B]', !active);
        });
    }

    if (prevBtn) prevBtn.addEventListener('click', () => showReviewPage(currentPage - 1));
    if (nextBtn) nextBtn.addEventListener('click', () => showReviewPage(currentPage + 1));
    dots.forEach(dot => {
        dot.addEventListener('click', () => showReviewPage(parseInt(dot.getAttribute('data-rev-dot'), 10)));
    });
});
</script>
@endpush
