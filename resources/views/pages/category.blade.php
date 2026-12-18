@extends('layouts.app')

@section('content')
@php
    use App\Services\MediaService;

    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');

    $breedFallbacks = [
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=800&q=80',
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=800&q=80',
    ];
@endphp

<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-14 border-b border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-5">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <a href="{{ $breedsHref }}" class="hover:text-[#F27B29]">Breeds</a>
            <span>/</span>
            <span class="text-[#A84B36]">{{ $category->categories }}</span>
        </nav>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-tight">
            {{ $category->categories }} <span class="text-[#F27B29]">Puppies</span>
        </h1>
        <p class="mt-3 text-base text-[#6B443B] max-w-2xl mx-auto">
            {{ !empty($category->description) ? strip_tags($category->description) : ('Explore vet-checked, vaccinated ' . $category->categories . ' puppies at ' . $siteName . ' with transparent health records and live video previews.') }}
        </p>

        @if(isset($allCategories) && $allCategories->isNotEmpty())
            <div class="mt-7 flex flex-wrap items-center justify-center gap-2">
                <a href="{{ $breedsHref }}" class="px-4 py-2 rounded-full text-xs font-bold bg-white border border-[#E7CFC0] text-[#4A231E] hover:border-[#F27B29]">All Breeds</a>
                @foreach($allCategories->take(12) as $c)
                    <a href="{{ url('/category/' . $c->slug_url) }}"
                       class="px-4 py-2 rounded-full text-xs font-bold transition-all {{ $c->id === $category->id ? 'bg-[#4A231E] text-white shadow-sm' : 'bg-white border border-[#E7CFC0] text-[#4A231E] hover:border-[#F27B29]' }}">
                        {{ $c->categories }}
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</section>

<section class="py-16 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        @if($breeds->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">
                @foreach($breeds as $idx => $p)
                    @php
                        $fb       = $breedFallbacks[$idx % count($breedFallbacks)];
                        $imgUrl   = MediaService::url($p->pro_img ?? null, 'products', $fb);
                        $detailUrl= url('/breed/' . $p->slug_url);
                        $chips    = array_slice(array_filter(array_map('trim', explode(',', (string) ($p->temper ?: 'Friendly, Playful, Loyal')))), 0, 3);
                        $waMsg    = urlencode("Hi {$siteName}! Please share live photos, video & price for {$p->pro_name}.");
                    @endphp
                    <article class="amaira-reveal group bg-white rounded-[1.75rem] border border-[#F2E2D6] hover:border-[#F27B29]/70 overflow-hidden shadow-sm hover:shadow-xl hover:-translate-y-1 transition-all duration-300 flex flex-col">
                        <a href="{{ $detailUrl }}" class="relative block aspect-[4/3] overflow-hidden bg-[#FFF0E4]">
                            <img src="{{ $imgUrl }}" onerror="this.onerror=null;this.src='{{ $fb }}';"
                                 alt="{{ $p->pro_name }}" loading="lazy"
                                 class="w-full h-full object-cover group-hover:scale-106 transition-transform duration-500">
                            <span class="absolute top-3.5 left-3.5 inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-white/95 text-[11px] font-extrabold text-[#4A231E]">
                                <span class="w-2 h-2 rounded-full bg-[#25D366]"></span> Vet Checked
                            </span>
                            <span class="absolute top-3.5 right-3.5 px-3 py-1 rounded-full bg-[#4A231E]/85 text-[11px] font-bold text-[#FFD3B0]">
                                {{ $p->age ?: '8 Weeks' }}
                            </span>
                        </a>
                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <a href="{{ $detailUrl }}">
                                    <h2 class="text-xl font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors">{{ $p->pro_name }}</h2>
                                </a>
                                <p class="mt-1 text-xs font-semibold text-[#A84B36]">{{ $p->gender ?: 'Male / Female' }} • {{ $p->size ?: 'Pure Breed' }}</p>
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    @foreach($chips as $chip)
                                        <span class="px-2.5 py-1 rounded-lg bg-[#FFF8F3] border border-[#F2E2D6] text-[11px] font-semibold text-[#6B443B] capitalize">{{ $chip }}</span>
                                    @endforeach
                                </div>
                            </div>
                            <div class="mt-5 pt-4 border-t border-[#F5EAE1] grid grid-cols-2 gap-2.5">
                                <a href="{{ $detailUrl }}" class="py-2.5 px-3 rounded-xl bg-[#FFF8F3] border border-[#E7CFC0] text-[#4A231E] text-xs font-bold text-center">View Details →</a>
                                <a href="https://wa.me/{{ $wpIntl }}?text={{ $waMsg }}" target="_blank" rel="noopener noreferrer"
                                   class="py-2.5 px-3 rounded-xl bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-xs font-bold text-center">Live Video</a>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            @if($breeds instanceof \Illuminate\Pagination\LengthAwarePaginator && $breeds->hasPages())
                <div class="mt-12 flex justify-center">{{ $breeds->links() }}</div>
            @endif
        @else
            <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-12 text-center">
                <h2 class="text-xl font-extrabold text-[#4A231E]">Puppies in {{ $category->categories }} are available on request</h2>
                <p class="mt-2 text-sm text-[#6B443B]">Message us on WhatsApp to check current litters, live photos, and booking timelines.</p>
                <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', please share availability for ' . $category->categories . ' puppies.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="mt-5 inline-flex px-6 py-3 rounded-full bg-[#25D366] text-white text-xs font-extrabold">Ask on WhatsApp</a>
            </div>
        @endif
    </div>
</section>
@endsection
