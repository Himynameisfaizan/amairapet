@php
    $blogIndexHref = \Illuminate\Support\Facades\Route::has('blog.index') ? route('blog.index') : url('/blog');
    $cleanBrand    = fn (?string $text) => $text ? str_ireplace(['Kyra Pet Shop', 'Kyra'], ['Amaira Pet Shop', 'Amaira'], $text) : '';

    $blogFallbacks = [
        'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=900&q=85',
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80',
    ];

    $articles = [];
    if (isset($latestBlogs) && $latestBlogs->isNotEmpty()) {
        foreach ($latestBlogs->take(3)->values() as $idx => $b) {
            $rawImg = ltrim((string) ($b->image ?? ''), '/');
            $imgUrl = $rawImg !== ''
                ? (str_starts_with($rawImg, 'http')
                    ? $rawImg
                    : (str_starts_with($rawImg, 'uploads/') ? asset($rawImg) : asset('uploads/blogs/' . $rawImg)))
                : $blogFallbacks[$idx % count($blogFallbacks)];

            $plainDesc = trim(preg_replace('/\s+/', ' ', strip_tags($cleanBrand($b->description ?? ''))));
            $wordCount = max(120, str_word_count($plainDesc));
            $readMins  = max(2, (int) ceil($wordCount / 180));

            $articles[] = [
                'title'    => $cleanBrand($b->title ?? 'Puppy Care Guide'),
                'slug'     => $b->slug ?? '',
                'excerpt'  => \Illuminate\Support\Str::limit($plainDesc, 155),
                'date'     => !empty($b->created_at) ? date('M d, Y', strtotime($b->created_at)) : date('M d, Y'),
                'readTime' => $readMins . ' min read',
                'tag'      => $idx === 0 ? 'Featured Guide' : ($idx === 1 ? 'Nutrition' : 'Training'),
                'image'    => $imgUrl,
                'fallback' => $blogFallbacks[$idx % count($blogFallbacks)],
            ];
        }
    } else {
        $articles = [
            [
                'title'    => 'Best Apartment-Friendly Dog Breeds for Indian Homes',
                'slug'     => '',
                'excerpt'  => 'Living in a flat? Discover calm, loving dog breeds that adapt comfortably to Indian apartments and Delhi weather.',
                'date'     => date('M d, Y'),
                'readTime' => '4 min read',
                'tag'      => 'Featured Guide',
                'image'    => $blogFallbacks[0],
                'fallback' => $blogFallbacks[0],
            ],
            [
                'title'    => '5 Essential Diet Tips for Your Growing Puppy',
                'slug'     => '',
                'excerpt'  => 'Build strong immunity and a glossy coat with age-wise feeding schedules and balanced puppy nutrition.',
                'date'     => date('M d, Y'),
                'readTime' => '3 min read',
                'tag'      => 'Nutrition',
                'image'    => $blogFallbacks[1],
                'fallback' => $blogFallbacks[1],
            ],
            [
                'title'    => 'How to Potty Train Your New Puppy in 7 Days',
                'slug'     => '',
                'excerpt'  => 'Simple, positive-reinforcement daily routines that make house-training stress-free for first-time dog parents.',
                'date'     => date('M d, Y'),
                'readTime' => '3 min read',
                'tag'      => 'Training',
                'image'    => $blogFallbacks[2],
                'fallback' => $blogFallbacks[2],
            ],
        ];
    }
@endphp

<section id="pet-care-blog" class="relative py-20 lg:py-28 bg-[#FFFDFB] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Header --}}
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-12 amaira-reveal">
            <div>
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                    Pet Parent Journal
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E] leading-tight">
                    Helpful Care Guides &amp; <span class="text-[#F27B29]">Puppy Tips</span>
                </h2>
            </div>
            <a href="{{ $blogIndexHref }}"
               class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#FFF8F3] border border-[#E7CFC0] hover:border-[#F27B29] text-[#4A231E] hover:text-[#F27B29] text-sm font-bold transition-colors self-start md:self-auto">
                <span>Read All Articles</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        {{-- Editorial Spotlight + 2 Stacked Companion Cards --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 amaira-reveal">

            {{-- Featured Lead Article --}}
            @if(!empty($articles[0]))
                @php
                    $lead = $articles[0];
                    $leadUrl = $lead['slug'] !== '' ? url('/blog/' . $lead['slug']) : $blogIndexHref;
                @endphp
                <article class="lg:col-span-7 group bg-white rounded-[2rem] border border-[#F2E2D6] hover:border-[#F27B29]/70 overflow-hidden shadow-[0_14px_38px_rgba(74,35,30,0.06)] hover:shadow-[0_22px_50px_rgba(74,35,30,0.12)] transition-all duration-300 flex flex-col">
                    <a href="{{ $leadUrl }}" class="relative block aspect-[16/10] overflow-hidden bg-[#FFF0E4]">
                        <img src="{{ $lead['image'] }}"
                             onerror="this.onerror=null;this.src='{{ $lead['fallback'] }}';"
                             alt="{{ $lead['title'] }}"
                             loading="lazy"
                             class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-105">
                        <span class="absolute top-4 left-4 px-3.5 py-1 rounded-full bg-[#4A231E]/90 text-[#FFD3B0] text-xs font-bold">
                            {{ $lead['tag'] }}
                        </span>
                    </a>
                    <div class="p-6 sm:p-8 flex-1 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center gap-3 text-xs font-semibold text-[#8C685D]">
                                <span>{{ $lead['date'] }}</span>
                                <span>•</span>
                                <span class="text-[#A84B36]">{{ $lead['readTime'] }}</span>
                            </div>
                            <a href="{{ $leadUrl }}" class="block mt-3">
                                <h3 class="text-xl sm:text-2xl font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors leading-snug">
                                    {{ $lead['title'] }}
                                </h3>
                            </a>
                            <p class="mt-3 text-sm text-[#6B443B] leading-relaxed">
                                {{ $lead['excerpt'] }}
                            </p>
                        </div>
                        <a href="{{ $leadUrl }}" class="mt-5 inline-flex items-center gap-2 text-sm font-extrabold text-[#A84B36] hover:text-[#F27B29] transition-colors">
                            <span>Read Full Guide</span>
                            <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </article>
            @endif

            {{-- Right Column: 2 Horizontal Editorial Cards --}}
            <div class="lg:col-span-5 flex flex-col gap-6">
                @foreach(array_slice($articles, 1, 2) as $sub)
                    @php $subUrl = $sub['slug'] !== '' ? url('/blog/' . $sub['slug']) : $blogIndexHref; @endphp
                    <article class="flex-1 group bg-white rounded-3xl border border-[#F2E2D6] hover:border-[#F27B29]/70 overflow-hidden shadow-[0_10px_28px_rgba(74,35,30,0.05)] hover:shadow-[0_16px_38px_rgba(74,35,30,0.11)] transition-all duration-300 grid grid-cols-1 sm:grid-cols-12">
                        <a href="{{ $subUrl }}" class="sm:col-span-5 relative block aspect-[16/10] sm:aspect-auto overflow-hidden bg-[#FFF0E4]">
                            <img src="{{ $sub['image'] }}"
                                 onerror="this.onerror=null;this.src='{{ $sub['fallback'] }}';"
                                 alt="{{ $sub['title'] }}"
                                 loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-106">
                        </a>
                        <div class="sm:col-span-7 p-5 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#FFF0E4] text-[#A84B36]">{{ $sub['tag'] }}</span>
                                    <span class="text-[11px] font-semibold text-[#8C685D]">{{ $sub['readTime'] }}</span>
                                </div>
                                <a href="{{ $subUrl }}" class="block mt-2.5">
                                    <h3 class="text-base font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors leading-snug line-clamp-2">
                                        {{ $sub['title'] }}
                                    </h3>
                                </a>
                                <p class="mt-2 text-xs text-[#6B443B] leading-relaxed line-clamp-2">
                                    {{ $sub['excerpt'] }}
                                </p>
                            </div>
                            <a href="{{ $subUrl }}" class="mt-3 inline-flex items-center gap-1.5 text-xs font-extrabold text-[#A84B36] hover:text-[#F27B29]">
                                <span>Read More</span>
                                <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>

        </div>
    </div>
</section>
