@extends('layouts.app')

@section('content')
@php
    use App\Services\MediaService;

    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $blogHref    = \Illuminate\Support\Facades\Route::has('blog.index') ? route('blog.index') : url('/blog');
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
    $cleanBrand  = fn (?string $t) => $t ? str_ireplace(['Kyra Pet Shop', 'Kyra'], [$siteName, 'Amaira'], $t) : '';

    $blogFallbacks = [
        'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=950&q=85',
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=800&q=80',
    ];

    $blogList = ($blogs instanceof \Illuminate\Pagination\LengthAwarePaginator) ? $blogs->items() : $blogs->all();
    $leadPost = (empty($search) && (!request('page') || request('page') == 1) && count($blogList) > 0) ? $blogList[0] : null;
    $gridPosts = $leadPost ? array_slice($blogList, 1) : $blogList;
@endphp

{{-- 1. JOURNAL HERO + SEARCH BAR --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-16 lg:pt-16 lg:pb-20 border-b border-[#F2E2D6]">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-5">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <span class="text-[#A84B36]">Pet Care Blog</span>
        </nav>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-[1.12] max-w-3xl mx-auto">
            The {{ $siteName }} <span class="text-[#F27B29]">Dog Parent Journal</span>
        </h1>
        <p class="mt-4 text-base sm:text-lg text-[#6B443B] max-w-2xl mx-auto leading-relaxed">
            Practical, honest guides on Indian dog breeds, puppy nutrition, vaccination schedules, potty training, and summer care.
        </p>

        {{-- Search Form --}}
        <form action="{{ $blogHref }}" method="GET" class="mt-8 max-w-xl mx-auto flex items-center gap-2">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-[#A84B36] absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Search articles (e.g. diet, potty training, Delhi breeds, Husky)..."
                       class="w-full pl-11 pr-4 py-3.5 rounded-full bg-white border border-[#E7CFC0] text-sm text-[#4A231E] placeholder-[#9B7A70] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20 shadow-xs">
            </div>
            <button type="submit" class="px-6 py-3.5 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-sm font-bold transition-colors cursor-pointer shrink-0">
                Search
            </button>
        </form>

        @if($search !== '')
            <div class="mt-4 flex items-center justify-center gap-2 text-xs text-[#6B443B]">
                <span>Showing results for <strong class="text-[#4A231E]">"{{ $search }}"</strong></span>
                <a href="{{ $blogHref }}" class="font-bold text-[#F27B29] underline">Clear Search</a>
            </div>
        @endif
    </div>
</section>

{{-- 2. FEATURED SPOTLIGHT + ARTICLES GRID --}}
<section class="py-16 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Lead Featured Article --}}
        @if($leadPost)
            @php
                $leadTitle = $cleanBrand($leadPost->title);
                $leadPlain = trim(preg_replace('/\s+/', ' ', strip_tags($cleanBrand($leadPost->excerpt ?: $leadPost->description))));
                $leadMins  = max(2, (int) ceil(max(150, str_word_count(strip_tags((string) $leadPost->description))) / 180));
                $leadDate  = !empty($leadPost->published_at) ? date('M d, Y', strtotime($leadPost->published_at)) : date('M d, Y', strtotime($leadPost->created_at ?? 'now'));
                $leadImg   = MediaService::url($leadPost->image ?? null, 'blogs', $blogFallbacks[0]);
                $leadUrl   = url('/blog/' . $leadPost->slug);
            @endphp
            <article class="mb-14 rounded-[2.2rem] bg-white border border-[#F2E2D6] shadow-[0_18px_50px_rgba(74,35,30,0.08)] overflow-hidden grid grid-cols-1 lg:grid-cols-12 amaira-reveal">
                <a href="{{ $leadUrl }}" class="lg:col-span-7 relative block aspect-[16/10] lg:aspect-auto overflow-hidden bg-[#FFF0E4]">
                    <img src="{{ $leadImg }}" onerror="this.onerror=null;this.src='{{ $blogFallbacks[0] }}';"
                         alt="{{ $leadTitle }}" class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                    <span class="absolute top-5 left-5 px-3.5 py-1.5 rounded-full bg-[#4A231E]/90 text-[#FFD3B0] text-xs font-extrabold uppercase tracking-wider">
                        Featured Guide
                    </span>
                </a>
                <div class="lg:col-span-5 p-7 sm:p-10 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center gap-3 text-xs font-bold text-[#8C685D]">
                            <span>{{ $leadDate }}</span>
                            <span>•</span>
                            <span class="text-[#A84B36]">{{ $leadMins }} min read</span>
                        </div>
                        <a href="{{ $leadUrl }}" class="block mt-3">
                            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4A231E] hover:text-[#F27B29] transition-colors leading-snug">
                                {{ $leadTitle }}
                            </h2>
                        </a>
                        <p class="mt-4 text-sm sm:text-base text-[#6B443B] leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($leadPlain, 210) }}
                        </p>
                    </div>
                    <div class="mt-7 pt-5 border-t border-[#F5EAE1] flex items-center justify-between">
                        <span class="text-xs font-bold text-[#8C685D]">By {{ $leadPost->author ?: ($siteName . ' Team') }}</span>
                        <a href="{{ $leadUrl }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-xs font-extrabold shadow-md">
                            <span>Read Guide</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>
            </article>
        @endif

        {{-- Remaining Articles Grid --}}
        @if(count($gridPosts) > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($gridPosts as $idx => $post)
                    @php
                        $pTitle = $cleanBrand($post->title);
                        $pPlain = trim(preg_replace('/\s+/', ' ', strip_tags($cleanBrand($post->excerpt ?: $post->description))));
                        $pMins  = max(2, (int) ceil(max(120, str_word_count(strip_tags((string) $post->description))) / 180));
                        $pDate  = !empty($post->published_at) ? date('M d, Y', strtotime($post->published_at)) : date('M d, Y', strtotime($post->created_at ?? 'now'));
                        $pFb    = $blogFallbacks[($idx + 1) % count($blogFallbacks)];
                        $pImg   = MediaService::url($post->image ?? null, 'blogs', $pFb);
                        $pUrl   = url('/blog/' . $post->slug);
                    @endphp
                    <article class="amaira-reveal group bg-white rounded-3xl border border-[#F2E2D6] hover:border-[#F27B29]/70 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <a href="{{ $pUrl }}" class="relative block aspect-[16/10] overflow-hidden bg-[#FFF0E4]">
                            <img src="{{ $pImg }}" onerror="this.onerror=null;this.src='{{ $pFb }}';"
                                 alt="{{ $pTitle }}" loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-500">
                            <span class="absolute top-3.5 left-3.5 px-3 py-1 rounded-full bg-white/95 text-[#A84B36] text-[11px] font-extrabold shadow-xs">
                                Pet Care Guide
                            </span>
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <div class="flex items-center gap-2.5 text-xs font-semibold text-[#8C685D]">
                                    <span>{{ $pDate }}</span>
                                    <span>•</span>
                                    <span class="text-[#A84B36]">{{ $pMins }} min read</span>
                                </div>
                                <a href="{{ $pUrl }}" class="block mt-2.5">
                                    <h3 class="text-lg font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors leading-snug line-clamp-2">
                                        {{ $pTitle }}
                                    </h3>
                                </a>
                                <p class="mt-2.5 text-sm text-[#6B443B] leading-relaxed line-clamp-3">
                                    {{ \Illuminate\Support\Str::limit($pPlain, 145) }}
                                </p>
                            </div>
                            <a href="{{ $pUrl }}" class="mt-5 pt-4 border-t border-[#F5EAE1] inline-flex items-center gap-2 text-xs font-extrabold text-[#A84B36] hover:text-[#F27B29]">
                                <span>Read Full Article</span>
                                <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                            </a>
                        </div>
                    </article>
                @endforeach
            </div>
        @elseif(!$leadPost)
            <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-12 text-center">
                <h2 class="text-xl font-extrabold text-[#4A231E]">No articles matched "{{ $search }}"</h2>
                <p class="mt-2 text-sm text-[#6B443B]">Try searching another pet care keyword or explore all available breeds.</p>
                <a href="{{ $blogHref }}" class="mt-5 inline-flex px-6 py-3 rounded-full bg-[#4A231E] text-white text-xs font-bold">Reset Search</a>
            </div>
        @endif

        {{-- Clean Pagination --}}
        @if($blogs instanceof \Illuminate\Pagination\LengthAwarePaginator && $blogs->hasPages())
            <div class="mt-12 flex justify-center">
                {{ $blogs->links() }}
            </div>
        @endif

        {{-- Pet Parent Trust & Free Consultation Banner --}}
        <div class="mt-16 rounded-[2rem] bg-[#FFF8F3] border border-[#F2E2D6] p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center amaira-reveal">
            <div class="lg:col-span-8">
                <span class="inline-block px-3.5 py-1 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">
                    Confused Between Breeds?
                </span>
                <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#4A231E]">
                    Get Honest, Free Breed &amp; Puppy Care Advice on WhatsApp
                </h2>
                <p class="mt-2 text-sm text-[#6B443B] leading-relaxed">
                    Tell our {{ $siteName }} specialists about your flat size, kids, and daily routine—we will recommend the healthiest, happiest breed for your home.
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', I read your blog and need advice choosing the right dog breed.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="px-6 py-3.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-sm font-extrabold shadow-lg">
                    Ask Breed Advisor
                </a>
                <a href="{{ $breedsHref }}"
                   class="px-6 py-3.5 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] text-sm font-extrabold">
                    View Puppies
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
