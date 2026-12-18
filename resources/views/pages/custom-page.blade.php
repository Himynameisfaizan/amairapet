@extends('layouts.app')

@section('content')
@php
    use App\Services\MediaService;

    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $contactHref = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
@endphp

{{-- Page Header --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-14 border-b border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-5">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <span class="text-[#A84B36] capitalize">{{ $page->breadcrumb_title ?? $page->title }}</span>
        </nav>

        <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-tight capitalize max-w-4xl">
            {{ $page->title }}
        </h1>
        @if(!empty($page->subtitle))
            <p class="mt-3 text-base sm:text-lg text-[#6B443B] max-w-2xl">{{ $page->subtitle }}</p>
        @endif
    </div>
</section>

{{-- Main Dynamic Content + Sticky Trust Sidebar --}}
<section class="py-16 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            {{-- Left Rich CKEditor Article Body --}}
            <article class="lg:col-span-8 rounded-[2rem] bg-white border border-[#F2E2D6] p-6 sm:p-10 shadow-sm">
                @if(!empty($page->featured_image) && MediaService::existsOnDisk($page->featured_image, 'pages'))
                    <div class="mb-8 rounded-2xl overflow-hidden border border-[#F2E2D6]">
                        <img src="{{ MediaService::url($page->featured_image, 'pages') }}" alt="{{ $page->title }}"
                             class="w-full max-h-[420px] object-cover">
                    </div>
                @endif

                <div class="amaira-richtext space-y-4 text-sm sm:text-base text-[#5C3A32] leading-relaxed">
                    {!! $page->content !!}
                </div>
            </article>

            {{-- Right Sticky Trust & Quick Contact Sidebar --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                <div class="rounded-3xl bg-[#4A231E] text-white p-6 sm:p-7 shadow-xl space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-[11px] font-extrabold uppercase tracking-wider">
                        {{ $siteName }} Support
                    </span>
                    <h2 class="text-xl font-extrabold">Need Guidance Choosing a Puppy?</h2>
                    <p class="text-xs sm:text-sm text-[#EBD6C9] leading-relaxed">
                        Talk directly with our team for breed recommendations, original vaccination records, and live WhatsApp video calls.
                    </p>
                    <div class="space-y-2.5 pt-1">
                        <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', I have a question regarding: ' . $page->title) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#1fb857] text-white text-xs sm:text-sm font-extrabold transition-colors">
                            Chat on WhatsApp
                        </a>
                        <a href="{{ $contactHref }}"
                           class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-xs sm:text-sm font-extrabold transition-all">
                            Book a Store Visit
                        </a>
                    </div>
                </div>

                @if(isset($featuredBreeds) && $featuredBreeds->isNotEmpty())
                    <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6">
                        <h3 class="text-sm font-extrabold text-[#4A231E] uppercase tracking-wider mb-4">Popular Pure Breeds</h3>
                        <div class="space-y-3">
                            @foreach($featuredBreeds as $fb)
                                <a href="{{ !empty($fb->slug_url) ? url('/breed/' . $fb->slug_url) : $breedsHref }}"
                                   class="flex items-center gap-3 p-2 rounded-2xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] transition-colors">
                                    <img src="{{ MediaService::url($fb->pro_img ?? null, 'products', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=200&q=70') }}"
                                         alt="{{ $fb->pro_name }}" class="w-12 h-12 rounded-xl object-cover shrink-0">
                                    <div class="min-w-0">
                                        <p class="text-sm font-extrabold text-[#4A231E] truncate">{{ $fb->pro_name }}</p>
                                        <p class="text-[11px] text-[#8C685D] truncate">{{ $fb->age ?: '8 Weeks' }} • Vet Checked</p>
                                    </div>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </aside>

        </div>
    </div>
</section>
@endsection
