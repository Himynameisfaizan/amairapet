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

    $breedFallbacks = [
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=800&q=80',
    ];

    $catById = [];
    $catByLegacy = [];
    foreach ($categories as $c) {
        $catById[(string) $c->id] = $c->categories;
        if (!empty($c->cate_id)) $catByLegacy[(string) $c->cate_id] = $c->categories;
    }

    // Highlight grouped parent categories first in filter pills
    $groupedCats = $categories->filter(fn ($c) => $c->cate_id >= 101 && $c->cate_id <= 106);
    $pillCats    = $groupedCats->isNotEmpty() ? $groupedCats : $categories->take(10);
@endphp

{{-- 1. HERO + SEARCH & SORT BAR --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-14 lg:pt-16 lg:pb-18 border-b border-[#F2E2D6]">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-5">
                <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
                <span>/</span>
                <span class="text-[#A84B36]">{{ $activeCategory ? $activeCategory->categories : 'All Dog Breeds' }}</span>
            </nav>

            <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-[1.12]">
                {{ $activeCategory ? $activeCategory->categories : 'Explore Pure Breed Puppies' }}
            </h1>
            <p class="mt-3 text-base sm:text-lg text-[#6B443B] leading-relaxed">
                Every puppy at {{ $siteName }} is vet-checked, dewormed, and handed over with original vaccination records &amp; live video verification.
            </p>
        </div>

        {{-- Search & Sort Toolbar --}}
        <form action="{{ $breedsHref }}" method="GET"
              class="mt-8 bg-white rounded-3xl border border-[#F2E2D6] shadow-sm p-3 sm:p-4 grid grid-cols-1 md:grid-cols-12 gap-3 items-center">
            @if($activeCategory)
                <input type="hidden" name="category" value="{{ $activeCategory->slug_url }}">
            @endif

            <div class="md:col-span-6 relative">
                <svg class="w-4 h-4 text-[#A84B36] absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
                <input type="text" name="q" value="{{ $search }}"
                       placeholder="Search by breed, size, or temperament (e.g. Shih Tzu, Friendly, Toy)..."
                       class="w-full pl-11 pr-4 py-3 rounded-2xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
            </div>

            <div class="md:col-span-3">
                <select name="sort" onchange="this.form.submit()"
                        class="w-full px-4 py-3 rounded-2xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm font-semibold text-[#4A231E] focus:outline-none focus:border-[#F27B29]">
                    <option value="latest" {{ $sort === 'latest' ? 'selected' : '' }}>Sort: Latest Added</option>
                    <option value="name_asc" {{ $sort === 'name_asc' ? 'selected' : '' }}>Sort: Breed A → Z</option>
                    <option value="name_desc" {{ $sort === 'name_desc' ? 'selected' : '' }}>Sort: Breed Z → A</option>
                </select>
            </div>

            <div class="md:col-span-3 flex gap-2">
                <button type="submit" class="flex-1 py-3 px-5 rounded-2xl bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-sm font-extrabold shadow-sm cursor-pointer">
                    Find Puppies
                </button>
                @if($search !== '' || $activeCategory)
                    <a href="{{ $breedsHref }}" class="py-3 px-4 rounded-2xl bg-[#FFF8F3] border border-[#E7CFC0] text-[#4A231E] text-xs font-bold flex items-center">
                        Reset
                    </a>
                @endif
            </div>
        </form>

        {{-- Category Filter Pills --}}
        @if($pillCats->isNotEmpty())
            <div class="mt-6 flex flex-wrap items-center justify-center gap-2">
                <a href="{{ $breedsHref }}"
                   class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition-all {{ !$activeCategory ? 'bg-[#4A231E] text-white shadow-sm' : 'bg-white text-[#4A231E] border border-[#E7CFC0] hover:border-[#F27B29]' }}">
                    All Breeds ({{ $totalBreeds }})
                </a>
                @foreach($pillCats as $cat)
                    <a href="{{ $breedsHref }}?category={{ urlencode($cat->slug_url) }}"
                       class="px-4 py-2 rounded-full text-xs sm:text-sm font-bold transition-all {{ $activeCategory && $activeCategory->slug_url === $cat->slug_url ? 'bg-[#4A231E] text-white shadow-sm' : 'bg-white text-[#4A231E] border border-[#E7CFC0] hover:border-[#F27B29] hover:text-[#F27B29]' }}">
                        {{ $cat->categories }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- 2. BREEDS CATALOG GRID --}}
<section class="py-16 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        @if($breeds->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($breeds as $idx => $p)
                    @php
                        $fb       = $breedFallbacks[$idx % count($breedFallbacks)];
                        $imgUrl   = MediaService::url($p->pro_img ?? null, 'products', $fb);
                        $detailUrl= url('/breed/' . $p->slug_url);
                        $catName  = $catById[(string) ($p->category_id ?? '')] ?? ($catByLegacy[(string) ($p->pro_cate ?? '')] ?? 'Pure Breed');
                        $chips    = array_slice(array_filter(array_map('trim', explode(',', (string) ($p->temper ?: 'Friendly, Playful, Loyal')))), 0, 3);
                        $waMsg    = urlencode("Hi {$siteName}! I want live photos, video, vaccination record & price for {$p->pro_name}.");
                    @endphp

                    <article class="amaira-reveal group bg-white rounded-[1.75rem] border border-[#F2E2D6] hover:border-[#F27B29]/70 overflow-hidden shadow-[0_10px_28px_rgba(74,35,30,0.06)] hover:shadow-[0_22px_50px_rgba(74,35,30,0.13)] hover:-translate-y-1.5 transition-all duration-300 flex flex-col">
                        <a href="{{ $detailUrl }}" class="relative block aspect-[4/3] overflow-hidden bg-[#FFF0E4]">
                            <img src="{{ $imgUrl }}" onerror="this.onerror=null;this.src='{{ $fb }}';"
                                 alt="{{ $p->pro_name }} at {{ $siteName }}" loading="lazy"
                                 class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-108">
                            <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-[#4A231E]/75 via-[#4A231E]/20 to-transparent"></div>

                            <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 text-[11px] font-extrabold text-[#4A231E] shadow-xs">
                                <span class="w-2 h-2 rounded-full bg-[#25D366]"></span> Vet Checked
                            </span>
                            <span class="absolute top-3.5 right-3.5 px-3 py-1 rounded-full bg-[#4A231E]/85 text-[11px] font-bold text-[#FFD3B0]">
                                {{ $p->age ?: '8 Weeks' }}
                            </span>
                            <div class="absolute bottom-3 left-3.5 right-3.5 flex items-center justify-between gap-2 text-white">
                                <span class="text-xs font-semibold truncate">{{ $p->gender ?: 'Male / Female' }}</span>
                                <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-[#F27B29]/90 shrink-0">{{ $catName }}</span>
                            </div>
                        </a>

                        <div class="p-5 sm:p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <a href="{{ $detailUrl }}" class="block">
                                    <h2 class="text-lg sm:text-xl font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors line-clamp-1">
                                        {{ $p->pro_name }}
                                    </h2>
                                </a>
                                <p class="mt-1 text-xs font-semibold text-[#A84B36] line-clamp-1">{{ $p->size ?: 'Family Companion' }}</p>

                                @if(!empty($chips))
                                    <div class="mt-3.5 flex flex-wrap gap-1.5">
                                        @foreach($chips as $chip)
                                            <span class="px-2.5 py-1 rounded-lg bg-[#FFF8F3] border border-[#F2E2D6] text-[11px] font-semibold text-[#6B443B] capitalize">{{ $chip }}</span>
                                        @endforeach
                                    </div>
                                @endif
                            </div>

                            <div class="mt-5 pt-4 border-t border-[#F5EAE1] grid grid-cols-2 gap-2.5">
                                <a href="{{ $detailUrl }}"
                                   class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-[#FFF8F3] border border-[#E7CFC0] hover:border-[#4A231E] text-[#4A231E] text-xs font-bold transition-colors">
                                    <span>View Details</span>
                                    <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                </a>
                                <a href="https://wa.me/{{ $wpIntl }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer"
                                   class="inline-flex items-center justify-center gap-1.5 py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-xs font-bold shadow-sm">
                                    <span>Live Video</span>
                                </a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            {{-- Pagination --}}
            @if($breeds instanceof \Illuminate\Pagination\LengthAwarePaginator && $breeds->hasPages())
                <div class="mt-12 flex justify-center">
                    {{ $breeds->links() }}
                </div>
            @endif
        @else
            <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-12 text-center">
                <h2 class="text-xl font-extrabold text-[#4A231E]">No puppies found for your filter</h2>
                <p class="mt-2 text-sm text-[#6B443B]">Looking for a rare or specific breed? Message us on WhatsApp—we can check upcoming healthy litters for you.</p>
                <div class="mt-6 flex flex-wrap justify-center gap-3">
                    <a href="{{ $breedsHref }}" class="px-6 py-3 rounded-full bg-[#4A231E] text-white text-xs font-bold">Show All Breeds</a>
                    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', I am looking for a specific puppy breed: ' . $search) }}"
                       target="_blank" rel="noopener noreferrer"
                       class="px-6 py-3 rounded-full bg-[#25D366] text-white text-xs font-bold">Ask on WhatsApp</a>
                </div>
            </div>
        @endif

        {{-- Trust Guarantee Strip --}}
        <div class="mt-16 rounded-[2rem] bg-[#4A231E] text-white p-7 sm:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center amaira-reveal">
            <div class="lg:col-span-8 space-y-2">
                <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-xs font-extrabold uppercase tracking-wider">
                    First-Time Dog Parent?
                </span>
                <h2 class="text-2xl sm:text-3xl font-extrabold">Not Sure Which Breed Suits Your Flat &amp; Routine?</h2>
                <p class="text-sm text-[#EBD6C9]">
                    Our specialists help you compare grooming needs, summer heat tolerance, and energy levels—100% honest advice with zero sales pressure.
                </p>
            </div>
            <div class="lg:col-span-4 flex flex-wrap lg:justify-end gap-3">
                <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', please help me pick the right dog breed for my family.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="px-6 py-3.5 rounded-full bg-[#F27B29] hover:bg-[#ff8a3b] text-white text-sm font-extrabold shadow-lg">
                    Get Free Breed Advice
                </a>
                <a href="{{ $contactHref }}" class="px-6 py-3.5 rounded-full bg-white text-[#4A231E] text-sm font-extrabold">
                    Book Store Visit
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
