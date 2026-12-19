@extends('layouts.app')

@section('content')
@php
    use App\Services\MediaService;

    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $locHref     = \Illuminate\Support\Facades\Route::has('locations.index') ? route('locations.index') : url('/locations');
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
    $contactHref = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');
    $cleanBrand  = fn (?string $t) => $t ? str_ireplace(['Kyra Pet Shop', 'Kyra'], [$siteName, 'Amaira'], $t) : '';

    $cardFallbacks = [
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=800&q=80',
    ];

    $pageItems = ($customPages instanceof \Illuminate\Pagination\LengthAwarePaginator)
        ? $customPages->items()
        : $customPages->all();

    // Auto SEO CollectionPage + ItemList JSON-LD for strong Google crawling
    $itemListElements = [];
    foreach ($pageItems as $idx => $cp) {
        $itemListElements[] = [
            '@type'    => 'ListItem',
            'position' => $idx + 1,
            'name'     => $cleanBrand($cp->page_title),
            'url'      => url('/locations/' . $cp->slug_url),
        ];
    }
    $collectionSchema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'CollectionPage',
        'name'       => 'Service Locations & Puppy Guides — ' . $siteName,
        'url'        => url()->current(),
        'mainEntity' => [
            '@type'           => 'ItemList',
            'itemListElement' => $itemListElements,
        ],
    ];
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode($collectionSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

{{-- 1. WARM LOCATION HUB HERO + SEARCH --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-16 lg:pt-16 lg:pb-20 border-b border-[#F2E2D6]">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-5">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <span class="text-[#A84B36]">Locations &amp; Guides</span>
        </nav>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-[1.12] max-w-4xl mx-auto">
            Cities &amp; <span class="text-[#F27B29]">Service Locations</span> We Deliver To
        </h1>
        <p class="mt-4 text-base sm:text-lg text-[#6B443B] max-w-2xl mx-auto leading-relaxed">
            Explore our dedicated city guides and local delivery pages. Wherever your family lives, {{ $siteName }} brings healthy, vet-checked, and vaccinated pure breed puppies with complete transparency.
        </p>

        {{-- Search Form --}}
        <form action="{{ $locHref }}" method="GET" class="mt-8 max-w-xl mx-auto flex items-center gap-2">
            <div class="relative flex-1">
                <svg class="w-4 h-4 text-[#A84B36] absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Search city or topic (e.g. Delhi, Noida, Gurgaon, Ghaziabad)..."
                       class="w-full pl-11 pr-4 py-3.5 rounded-full bg-white border border-[#E7CFC0] text-sm text-[#4A231E] placeholder-[#9B7A70] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20 shadow-xs">
            </div>
            <button type="submit" class="px-6 py-3.5 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-sm font-bold transition-colors cursor-pointer shrink-0">
                Search
            </button>
        </form>

        <div class="mt-6 flex flex-wrap items-center justify-center gap-3 text-xs font-bold text-[#6B443B]">
            <span class="px-3.5 py-1.5 rounded-full bg-white border border-[#F2E2D6] text-[#4A231E]">
                {{ $totalPages }} {{ \Illuminate\Support\Str::plural('Active Location Guide', $totalPages) }}
            </span>
            <span class="px-3.5 py-1.5 rounded-full bg-[#EBF9F0] text-[#1D8F4E]">
                ✓ Live WhatsApp Video Before Booking
            </span>
            <span class="px-3.5 py-1.5 rounded-full bg-[#FFF0E4] text-[#A84B36]">
                ✓ Safe Doorstep Delivery Available
            </span>
        </div>
    </div>
</section>

{{-- 2. DYNAMIC CUSTOM PAGES CARDS DIRECTORY --}}
<section class="py-16 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if(count($pageItems) > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($pageItems as $idx => $cp)
                    @php
                        $pTitle   = $cleanBrand($cp->page_title);
                        $pSub     = $cleanBrand($cp->subtitle ?? '');
                        $pBadge   = $cleanBrand($cp->breadcrumb_title ?: 'Location Guide');
                        $pPlain   = trim(preg_replace('/\s+/', ' ', strip_tags($cleanBrand($cp->content ?? ''))));
                        $pExcerpt = $pSub !== '' ? $pSub : \Illuminate\Support\Str::limit($pPlain, 135);
                        $pMins    = max(2, (int) ceil(max(120, str_word_count($pPlain)) / 180));
                        $pDate    = !empty($cp->updated_at) ? date('M d, Y', strtotime($cp->updated_at)) : (!empty($cp->created_at) ? date('M d, Y', strtotime($cp->created_at)) : date('M d, Y'));
                        $pFb      = $cardFallbacks[$idx % count($cardFallbacks)];
                        $pImg     = MediaService::url($cp->featured_image ?? null, 'pages', $pFb);
                        $pUrl     = url('/locations/' . $cp->slug_url);
                    @endphp

                    <article class="amaira-reveal group bg-white rounded-[1.85rem] border border-[#F2E2D6] hover:border-[#F27B29]/80 overflow-hidden shadow-[0_10px_30px_rgba(74,35,30,0.06)] hover:shadow-[0_22px_48px_rgba(74,35,30,0.13)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col">

                        {{-- Card Cover Image --}}
                        <a href="{{ $pUrl }}" class="relative block aspect-[16/10] overflow-hidden bg-[#FFF0E4]">
                            <img src="{{ $pImg }}" onerror="this.onerror=null;this.src='{{ $pFb }}';"
                                 alt="{{ $pTitle }}" loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-106">
                            <div class="absolute inset-0 bg-gradient-to-t from-[#4A231E]/65 via-transparent to-transparent"></div>

                            {{-- Location Pin Badge --}}
                            <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 backdrop-blur-sm text-[11px] font-extrabold text-[#A84B36] shadow-xs capitalize">
                                <svg class="w-3.5 h-3.5 text-[#F27B29] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                <span class="truncate max-w-[160px]">{{ $pBadge }}</span>
                            </span>

                            <span class="absolute bottom-3 right-3.5 px-2.5 py-0.5 rounded-full bg-[#4A231E]/85 text-[#FFD3B0] text-[10px] font-bold">
                                {{ $pMins }} min read
                            </span>
                        </a>

                        {{-- Card Body --}}
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <p class="text-[11px] font-bold text-[#8C685D] uppercase tracking-wider">Updated {{ $pDate }}</p>
                                <a href="{{ $pUrl }}" class="block mt-2">
                                    <h2 class="text-lg sm:text-xl font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors leading-snug capitalize line-clamp-2">
                                        {{ $pTitle }}
                                    </h2>
                                </a>
                                <p class="mt-2.5 text-sm text-[#6B443B] leading-relaxed line-clamp-3">
                                    {{ $pExcerpt }}
                                </p>
                            </div>

                            <div class="mt-5 pt-4 border-t border-[#F5EAE1] flex items-center justify-between gap-3">
                                <a href="{{ $pUrl }}"
                                   class="inline-flex items-center gap-1.5 text-xs sm:text-sm font-extrabold text-[#A84B36] group-hover:text-[#F27B29] transition-colors">
                                    <span>Explore Full Guide</span>
                                    <svg class="w-4 h-4 transition-transform group-hover:translate-x-1" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                                </a>

                                <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', I want puppy details for: ' . $pTitle) }}"
                                   target="_blank" rel="noopener noreferrer"
                                   class="px-3 py-1.5 rounded-full bg-[#EBF9F0] hover:bg-[#25D366] text-[#1D8F4E] hover:text-white text-[11px] font-extrabold transition-colors">
                                    WhatsApp
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($customPages instanceof \Illuminate\Pagination\LengthAwarePaginator && $customPages->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $customPages->links() }}
                </div>
            @endif
        @else
            <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-12 text-center">
                <h2 class="text-xl font-extrabold text-[#4A231E]">
                    {{ $search !== '' ? 'No location guide matched "' . $search . '"' : 'Location guides coming soon!' }}
                </h2>
                <p class="mt-2 text-sm text-[#6B443B]">
                    Even if your city isn’t listed yet, we deliver healthy vaccinated puppies safely across Delhi NCR and major Indian cities.
                </p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    @if($search !== '')
                        <a href="{{ $locHref }}" class="px-6 py-3 rounded-full bg-[#4A231E] text-white text-xs font-bold">View All Locations</a>
                    @endif
                    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', do you deliver puppies to my city?') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="px-6 py-3 rounded-full bg-[#25D366] text-white text-xs font-extrabold">Check Delivery on WhatsApp</a>
                </div>
            </div>
        @endif

        {{-- 3. CUSTOMER TRUST STRIP (Safe Delivery & Transparency) --}}
        <div class="mt-16 rounded-[2rem] bg-[#4A231E] text-white p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center shadow-2xl amaira-reveal">
            <div class="lg:col-span-8 space-y-3">
                <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-xs font-extrabold uppercase tracking-wider">
                    Safe Handover Promise
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold leading-tight">
                    Ordering From Outside Patel Nagar or Another City?
                </h2>
                <p class="text-sm text-[#EBD6C9] leading-relaxed">
                    See your chosen puppy playing live on WhatsApp video, verify the original vet-stamped vaccination booklet, and enjoy comfortable, stress-free doorstep handover with lifetime care support.
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                <a href="{{ $breedsHref }}"
                   class="px-6 py-3.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-sm font-extrabold shadow-lg">
                    Explore Puppies
                </a>
                <a href="{{ $contactHref }}"
                   class="px-6 py-3.5 rounded-full bg-white text-[#4A231E] hover:bg-[#FFF8F3] text-sm font-extrabold shadow-lg">
                    Book Video Call
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
