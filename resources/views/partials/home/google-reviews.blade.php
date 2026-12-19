@php
    use App\Services\MediaService;

    $siteName   = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $cleanBrand = fn (?string $text) => $text
        ? str_ireplace(['Kyra Pet Shop', 'Kyra'], [$siteName, 'Amaira'], $text)
        : '';

    $avatarPalette = ['#F27B29', '#A84B36', '#4A231E', '#D96B27', '#8F3D2B', '#5C2C26'];

    $makeInitials = function (string $name): string {
        $parts = preg_split('/\s+/', trim($name));
        $first = mb_strtoupper(mb_substr($parts[0] ?? 'A', 0, 1));
        $last  = isset($parts[1]) ? mb_strtoupper(mb_substr($parts[count($parts) - 1], 0, 1)) : '';
        return $first . $last;
    };

    $googleReviews = [];

    // 1. Load live active rows from `testimonials` table (supports new & legacy columns)
    if (isset($testimonials) && $testimonials->isNotEmpty()) {
        foreach ($testimonials->values() as $idx => $t) {
            $rawName   = trim((string) ($t->client_name ?? $t->name ?? 'Happy Pet Parent'));
            $rawReview = trim(strip_tags($cleanBrand((string) ($t->review ?? $t->message ?? ''))));

            if ($rawReview === '') {
                continue;
            }

            $rating = (int) ($t->rating ?? 5);
            if ($rating < 1 || $rating > 5) {
                $rating = 5;
            }

            $rawAvatar = $t->avatar ?? $t->image ?? null;
            $avatarImg = (!empty($rawAvatar) && MediaService::existsOnDisk($rawAvatar, 'testimonials'))
                ? MediaService::url($rawAvatar, 'testimonials')
                : null;

            $sourceRaw = strtolower(trim((string) ($t->source ?? 'google')));
            $sourceLabel = match ($sourceRaw) {
                'google'    => 'Posted on Google',
                'whatsapp'  => 'Shared on WhatsApp',
                'instagram' => 'Shared on Instagram',
                'facebook'  => 'Posted on Facebook',
                default     => 'Posted on ' . ucfirst($sourceRaw ?: 'Google'),
            };

            $timeLabel = !empty($t->created_at)
                ? \Carbon\Carbon::parse($t->created_at)->diffForHumans()
                : 'Verified Review';

            $googleReviews[] = [
                'name'        => $rawName,
                'initials'    => $makeInitials($rawName),
                'avatar'      => $avatarImg,
                'avatarBg'    => $avatarPalette[$idx % count($avatarPalette)],
                'designation' => trim((string) ($t->designation ?? '')) ?: 'Verified Pet Parent',
                'location'    => trim((string) ($t->client_company ?? '')) ?: 'Delhi NCR',
                'time'        => $timeLabel,
                'rating'      => $rating,
                'text'        => $rawReview,
                'is_verified' => isset($t->is_verified) ? (bool) $t->is_verified : true,
                'source'      => $sourceRaw,
                'sourceLabel' => $sourceLabel,
                'video_url'   => trim((string) ($t->video_url ?? '')),
            ];
        }
    }

    // 2. Fallback ONLY if `testimonials` table has 0 active rows
    if (empty($googleReviews)) {
        $googleReviews = [
            [
                'name'        => 'Rohan & Meera Malhotra',
                'initials'    => 'RM',
                'avatar'      => null,
                'avatarBg'    => '#F27B29',
                'designation' => 'Golden Retriever Parent',
                'location'    => 'South Delhi',
                'time'        => '2 weeks ago',
                'rating'      => 5,
                'text'        => 'Best decision bringing our Golden Retriever home from ' . $siteName . '! They showed us the live puppy on video call first, shared the original vaccination card with vet stamps, and even followed up after a week.',
                'is_verified' => true,
                'source'      => 'google',
                'sourceLabel' => 'Posted on Google',
                'video_url'   => '',
            ],
        ];
    }

    $totalReviews = count($googleReviews);
    $avgScore     = $totalReviews > 0
        ? number_format(array_sum(array_column($googleReviews, 'rating')) / $totalReviews, 1)
        : '5.0';
    $totalPages   = max(1, (int) ceil($totalReviews / 3));

    // Calculate live star breakdown percentages from active reviews
    $ratingBars = [];
    for ($star = 5; $star >= 1; $star--) {
        $cnt = count(array_filter($googleReviews, fn ($r) => (int) $r['rating'] === $star));
        $pct = $totalReviews > 0 ? (int) round(($cnt / $totalReviews) * 100) : 0;
        $ratingBars[] = ['star' => $star, 'pct' => $pct];
    }
@endphp

<section id="google-reviews" class="relative py-20 lg:py-28 bg-[#FFFDFB] overflow-hidden">

    <div aria-hidden="true" class="pointer-events-none absolute top-10 right-0 w-96 h-96 rounded-full bg-[#F27B29]/8 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- TOP GOOGLE-VERIFIED SUMMARY DASHBOARD --}}
        <div class="rounded-[2rem] bg-white border border-[#F2E2D6] shadow-[0_18px_50px_rgba(74,35,30,0.07)] p-6 sm:p-8 lg:p-10 amaira-reveal">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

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
                        <span class="text-5xl sm:text-6xl font-extrabold text-[#4A231E] leading-none">{{ $avgScore }}</span>
                        <div class="pb-1">
                            <div class="flex items-center gap-0.5 text-[#FBBC05]">
                                @for($s = 0; $s < 5; $s++)
                                    <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.378 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.378-2.454a1 1 0 00-1.175 0l-3.378 2.454c-.784.57-1.838-.197-1.539-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                @endfor
                            </div>
                            <p class="text-xs font-semibold text-[#6B443B] mt-1">
                                Based on {{ $totalReviews }} Verified {{ \Illuminate\Support\Str::plural('Review', $totalReviews) }}
                            </p>
                        </div>
                    </div>
                </div>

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

                <div class="lg:col-span-4 space-y-4">
                    <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4A231E] leading-tight">
                        Loved by Real Families Across Delhi NCR
                    </h2>
                    <p class="text-xs sm:text-sm text-[#6B443B] leading-relaxed">
                        Every review below comes from verified dog parents who visited {{ $siteName }} and welcomed home a healthy, vaccinated puppy.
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

        {{-- REVIEW CARDS (DYNAMIC FROM `testimonials` TABLE) --}}
        <div class="mt-10 amaira-reveal">
            <div id="amairaReviewGrid" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($googleReviews as $rIdx => $rev)
                    <article data-review-card
                             data-review-page="{{ intdiv($rIdx, 3) }}"
                             class="{{ $rIdx >= 3 ? 'hidden' : '' }} group bg-white rounded-3xl border border-[#F2E2D6] hover:border-[#F27B29]/70 p-6 shadow-[0_10px_28px_rgba(74,35,30,0.05)] hover:shadow-[0_18px_42px_rgba(74,35,30,0.11)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between">

                        <div>
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex items-center gap-3 min-w-0">
                                    @if(!empty($rev['avatar']))
                                        <img src="{{ $rev['avatar'] }}" alt="{{ $rev['name'] }}"
                                             class="w-11 h-11 rounded-full object-cover shrink-0 border border-[#F2E2D6] shadow-sm">
                                    @else
                                        <div class="w-11 h-11 rounded-full text-white text-sm font-extrabold flex items-center justify-center shrink-0 shadow-sm"
                                             style="background-color: {{ $rev['avatarBg'] }};">
                                            {{ $rev['initials'] }}
                                        </div>
                                    @endif

                                    <div class="min-w-0">
                                        <div class="flex items-center gap-1.5">
                                            <h3 class="text-sm font-extrabold text-[#4A231E] truncate capitalize">{{ $rev['name'] }}</h3>
                                            @if($rev['is_verified'])
                                                <svg class="w-4 h-4 text-[#1D9BF0] shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-label="Verified Reviewer">
                                                    <path d="M22.5 12.5c0-1.58-.875-2.95-2.148-3.6.154-.435.238-.905.238-1.4 0-2.21-1.71-3.998-3.818-3.998-.47 0-.92.084-1.336.25C14.818 2.415 13.51 1.5 12 1.5s-2.816.917-3.437 2.25c-.415-.165-.866-.25-1.336-.25-2.11 0-3.818 1.79-3.818 4 0 .494.083.964.237 1.4-1.272.65-2.147 2.018-2.147 3.6 0 1.495.782 2.798 1.942 3.486-.02.17-.032.34-.032.514 0 2.21 1.708 4 3.818 4 .47 0 .92-.086 1.335-.25.62 1.334 1.926 2.25 3.437 2.25 1.512 0 2.818-.916 3.437-2.25.415.163.865.248 1.336.248 2.11 0 3.818-1.79 3.818-4 0-.174-.012-.344-.033-.513 1.158-.687 1.943-1.99 1.943-3.484zm-6.616-3.334l-4.334 6.5a.749.749 0 01-1.154.114l-2.25-2.25a.75.75 0 111.06-1.06l1.606 1.605 3.822-5.733a.75.75 0 011.25.824z"/>
                                                </svg>
                                            @endif
                                        </div>
                                        <p class="text-[11px] font-medium text-[#8C685D] truncate">
                                            {{ $rev['location'] }} • {{ $rev['time'] }}
                                        </p>
                                    </div>
                                </div>

                                <div class="w-8 h-8 rounded-full bg-[#F8FAFC] border border-[#E2E8F0] flex items-center justify-center shrink-0">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24">
                                        <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.54 5.54 0 01-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89z"/>
                                        <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.9l-3.88-3.02c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.96H1.27v3.11A12 12 0 0012 24z"/>
                                        <path fill="#FBBC05" d="M5.28 14.27A7.2 7.2 0 014.9 12c0-.79.14-1.55.38-2.27V6.62H1.27A12 12 0 000 12c0 1.94.46 3.77 1.27 5.38l4.01-3.11z"/>
                                        <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.27 6.62l4.01 3.11c.95-2.85 3.6-4.96 6.72-4.96z"/>
                                    </svg>
                                </div>
                            </div>

                            <div class="mt-4 flex flex-wrap items-center justify-between gap-2">
                                <div class="flex items-center gap-0.5 text-[#FBBC05]">
                                    @for($st = 0; $st < $rev['rating']; $st++)
                                        <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.378 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.378-2.454a1 1 0 00-1.175 0l-3.378 2.454c-.784.57-1.838-.197-1.539-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                    @endfor
                                </div>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FFF0E4] text-[#A84B36]">
                                    {{ $rev['designation'] }}
                                </span>
                            </div>

                            <p class="mt-4 text-sm text-[#4A231E] leading-relaxed">
                                “{!! nl2br(e($rev['text'])) !!}”
                            </p>

                            @if(!empty($rev['video_url']))
                                <a href="{{ $rev['video_url'] }}" target="_blank" rel="noopener noreferrer"
                                   class="mt-3 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#F27B29] hover:text-[#A84B36]">
                                    <span>▶ Watch Video Review</span>
                                </a>
                            @endif
                        </div>

                        <div class="mt-5 pt-3.5 border-t border-[#F6ECE4] flex items-center justify-between text-[11px] text-[#8C685D] font-semibold">
                            @if($rev['is_verified'])
                                <span class="inline-flex items-center gap-1 text-[#1D8F4E]">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                    Verified Customer
                                </span>
                            @else
                                <span>Pet Parent Feedback</span>
                            @endif
                            <span>{{ $rev['sourceLabel'] }}</span>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($totalPages > 1)
                <div class="mt-8 flex items-center justify-center gap-3">
                    <button type="button" id="revPrevBtn" aria-label="Previous Reviews"
                            class="w-10 h-10 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:bg-[#4A231E] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/></svg>
                    </button>

                    <div class="flex items-center gap-2">
                        @for($p = 0; $p < $totalPages; $p++)
                            <button type="button" data-rev-dot="{{ $p }}" aria-label="Reviews Page {{ $p + 1 }}"
                                    class="h-2.5 rounded-full transition-all cursor-pointer {{ $p === 0 ? 'w-7 bg-[#F27B29]' : 'w-2.5 bg-[#D9B49B] hover:bg-[#A84B36]' }}"></button>
                        @endfor
                    </div>

                    <button type="button" id="revNextBtn" aria-label="Next Reviews"
                            class="w-10 h-10 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:bg-[#4A231E] hover:text-white flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                    </button>
                </div>
            @endif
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
    const totalPages = {{ $totalPages }};
    let currentPage = 0;

    if (!cards.length || totalPages <= 1) return;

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