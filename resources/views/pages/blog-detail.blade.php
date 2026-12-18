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
    $contactHref = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');

    $cleanBrand  = fn (?string $t) => $t ? str_ireplace(['Kyra Pet Shop', 'Kyra', 'https://kyrapetshop.in'], [$siteName, 'Amaira', url('/')], $t) : '';

    $title       = $cleanBrand($blog->title);
    $bodyHtml    = $cleanBrand($blog->description ?? '');
    $author      = trim((string) ($blog->author ?? '')) ?: ($siteName . ' Editorial');
    $pubDate     = !empty($blog->published_at) ? date('F d, Y', strtotime($blog->published_at)) : date('F d, Y', strtotime($blog->created_at ?? 'now'));
    $readMins    = max(2, (int) ceil(max(150, str_word_count(strip_tags($bodyHtml))) / 180));
    $fbCover     = 'https://images.unsplash.com/photo-1601758228041-f3b2795255f1?auto=format&fit=crop&w=1200&q=85';
    $coverImg    = MediaService::url($blog->image ?? null, 'blogs', $fbCover);
    $currentUrl  = url()->current();

    // Auto BlogPosting JSON-LD if DB has no valid JSON-LD
    $hasValidDbSchema = !empty($blog->schema_markup) && json_decode(trim((string) $blog->schema_markup)) !== null;
    $blogPostingSchema = [
        '@context' => 'https://schema.org',
        '@type'    => 'BlogPosting',
        'headline' => $title,
        'image'    => $coverImg,
        'author'   => ['@type' => 'Organization', 'name' => $siteName],
        'publisher'=> ['@type' => 'Organization', 'name' => $siteName, 'logo' => ['@type' => 'ImageObject', 'url' => $headerLogoUrl ?? asset('assets/img/logo.png')]],
        'datePublished' => date('c', strtotime($blog->published_at ?? $blog->created_at ?? 'now')),
        'mainEntityOfPage' => ['@type' => 'WebPage', '@id' => $currentUrl],
    ];
@endphp

@if(!$hasValidDbSchema)
@push('head')
<script type="application/ld+json">
{!! json_encode($blogPostingSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush
@endif

{{-- Top Reading Progress Bar --}}
<div id="blogReadProgress" class="fixed top-0 left-0 z-[80] h-1 bg-gradient-to-r from-[#F27B29] to-[#A84B36] w-0 transition-all duration-100"></div>

{{-- 1. EDITORIAL HEADER --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-12 lg:pt-14 lg:pb-16 border-b border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="inline-flex flex-wrap items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-6">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <a href="{{ $blogHref }}" class="hover:text-[#F27B29]">Blog</a>
            <span>/</span>
            <span class="text-[#A84B36] line-clamp-1">{{ \Illuminate\Support\Str::limit($title, 48) }}</span>
        </nav>

        <div class="max-w-4xl">
            <div class="flex flex-wrap items-center gap-3 text-xs font-bold text-[#8C685D]">
                <span class="px-3 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] uppercase tracking-wider">Pet Care Guide</span>
                <span>{{ $pubDate }}</span>
                <span>•</span>
                <span class="text-[#F27B29]">{{ $readMins }} min read</span>
                <span>•</span>
                <span>By {{ $author }}</span>
            </div>

            <h1 class="mt-4 text-3xl sm:text-4xl lg:text-[46px] font-extrabold text-[#4A231E] leading-[1.15]">
                {{ $title }}
            </h1>
        </div>
    </div>
</section>

{{-- 2. ARTICLE BODY + STICKY TRUST SIDEBAR --}}
<section class="py-12 lg:py-20 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

            {{-- Main Article Column --}}
            <article class="lg:col-span-8">
                {{-- Hero Cover Photo --}}
                <div class="rounded-[2rem] overflow-hidden border-4 border-white shadow-[0_20px_50px_rgba(74,35,30,0.12)] bg-[#FFF0E4] aspect-[16/9] mb-8">
                    <img src="{{ $coverImg }}" onerror="this.onerror=null;this.src='{{ $fbCover }}';"
                         alt="{{ $title }}" class="w-full h-full object-cover">
                </div>

                {{-- Auto-generated Quick Jump TOC (Populated cleanly by JS if H2 headings exist) --}}
                <div id="blogTocBox" class="hidden mb-8 rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6">
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#A84B36] mb-3">Quick Jump Inside This Guide</p>
                    <ul id="blogTocList" class="grid grid-cols-1 sm:grid-cols-2 gap-2 text-xs sm:text-sm font-semibold text-[#4A231E]"></ul>
                </div>

                {{-- Rich Article Body --}}
                <div id="blogArticleBody" class="rounded-[2rem] bg-white border border-[#F2E2D6] p-6 sm:p-10 shadow-xs amaira-richtext space-y-4 text-sm sm:text-base text-[#5C3A32] leading-[1.8]">
                    {!! $bodyHtml !!}
                </div>

                {{-- Share & Author Trust Box --}}
                <div class="mt-8 rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">Written &amp; Reviewed By</p>
                        <p class="text-base font-extrabold text-[#4A231E] mt-0.5">{{ $siteName }} Puppy Care Team</p>
                        <p class="text-xs text-[#6B443B]">Practical advice grounded in real Indian pet-parenting experience.</p>
                    </div>
                    <div class="flex items-center gap-2 shrink-0">
                        <a href="https://wa.me/?text={{ urlencode($title . ' - ' . $currentUrl) }}" target="_blank" rel="noopener noreferrer"
                           class="px-4 py-2.5 rounded-full bg-[#25D366] text-white text-xs font-bold shadow-xs hover:bg-[#1fb857] transition-colors">
                            Share on WhatsApp
                        </a>
                        <button type="button" id="copyBlogLinkBtn"
                                class="px-4 py-2.5 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:border-[#F27B29] text-xs font-bold cursor-pointer">
                            Copy Link
                        </button>
                    </div>
                </div>
            </article>

            {{-- Right Sticky Trust & Breeds Sidebar --}}
            <aside class="lg:col-span-4 lg:sticky lg:top-28 space-y-6">
                <div class="rounded-3xl bg-[#4A231E] text-white p-7 shadow-xl space-y-4 relative overflow-hidden">
                    <div aria-hidden="true" class="absolute -bottom-14 -right-14 w-40 h-40 rounded-full bg-[#F27B29]/25 blur-2xl"></div>
                    <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-[11px] font-extrabold uppercase tracking-wider">
                        {{ $siteName }} Promise
                    </span>
                    <h2 class="text-xl font-extrabold leading-snug">Looking for a Healthy, Vaccinated Puppy?</h2>
                    <ul class="space-y-2 text-xs text-[#F0DCD0]">
                        <li>✓ Original vet-stamped vaccination booklet</li>
                        <li>✓ Live WhatsApp video call before booking</li>
                        <li>✓ Honest breed &amp; summer care advice</li>
                    </ul>
                    <div class="pt-2 space-y-2.5 relative">
                        <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', I just read "' . $title . '" and want to enquire about available puppies.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-[#25D366] hover:bg-[#1fb857] text-white text-xs sm:text-sm font-extrabold transition-colors">
                            WhatsApp Puppy Advisor
                        </a>
                        <a href="{{ $contactHref }}"
                           class="w-full inline-flex items-center justify-center py-3 px-4 rounded-xl bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-xs sm:text-sm font-extrabold">
                            Book a Store Visit
                        </a>
                    </div>
                </div>

                @if(isset($popularBreeds) && $popularBreeds->isNotEmpty())
                    <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h3 class="text-sm font-extrabold text-[#4A231E] uppercase tracking-wider">Popular Puppies</h3>
                            <a href="{{ $breedsHref }}" class="text-xs font-bold text-[#F27B29]">View All →</a>
                        </div>
                        <div class="space-y-3">
                            @foreach($popularBreeds as $pb)
                                <a href="{{ !empty($pb->slug_url) ? url('/breed/' . $pb->slug_url) : $breedsHref }}"
                                   class="flex items-center gap-3 p-2.5 rounded-2xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] transition-colors">
                                    <img src="{{ MediaService::url($pb->pro_img ?? null, 'products', 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=200&q=70') }}"
                                         alt="{{ $pb->pro_name }}" class="w-13 h-13 rounded-xl object-cover shrink-0">
                                    <div class="min-w-0">
                                        <p class="text-sm font-extrabold text-[#4A231E] truncate">{{ $pb->pro_name }}</p>
                                        <p class="text-[11px] text-[#8C685D] truncate">{{ $pb->age ?: '8 Weeks' }} • Vet Checked</p>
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

{{-- 3. RELATED PET CARE ARTICLES --}}
@if(isset($relatedBlogs) && $relatedBlogs->isNotEmpty())
<section class="py-16 lg:py-20 bg-[#FFF8F3] border-t border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-8">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-[#4A231E]">More Helpful Pet Care Guides</h2>
            <a href="{{ $blogHref }}" class="text-sm font-extrabold text-[#A84B36] hover:text-[#F27B29]">All Articles →</a>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            @foreach($relatedBlogs as $rIdx => $rb)
                @php
                    $rTitle = $cleanBrand($rb->title);
                    $rUrl   = url('/blog/' . $rb->slug);
                    $rImg   = MediaService::url($rb->image ?? null, 'blogs', $fbCover);
                @endphp
                <a href="{{ $rUrl }}" class="group bg-white rounded-3xl border border-[#F2E2D6] hover:border-[#F27B29] overflow-hidden shadow-sm hover:shadow-lg transition-all flex flex-col">
                    <div class="aspect-[16/10] overflow-hidden bg-[#FFF0E4]">
                        <img src="{{ $rImg }}" onerror="this.onerror=null;this.src='{{ $fbCover }}';"
                             alt="{{ $rTitle }}" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    </div>
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <h3 class="text-base font-extrabold text-[#4A231E] group-hover:text-[#F27B29] transition-colors line-clamp-2">{{ $rTitle }}</h3>
                        <span class="mt-4 text-xs font-extrabold text-[#A84B36]">Read Article →</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Reading progress bar
    const bar = document.getElementById('blogReadProgress');
    window.addEventListener('scroll', () => {
        if (!bar) return;
        const max = document.documentElement.scrollHeight - window.innerHeight;
        const pct = max > 0 ? Math.min(100, (window.scrollY / max) * 100) : 0;
        bar.style.width = pct + '%';
    }, { passive: true });

    // 2. Auto Table of Contents from H2 headings
    const body = document.getElementById('blogArticleBody');
    const tocBox = document.getElementById('blogTocBox');
    const tocList = document.getElementById('blogTocList');
    if (body && tocBox && tocList) {
        const headings = body.querySelectorAll('h2');
        if (headings.length >= 2) {
            headings.forEach((h, i) => {
                const id = 'sec-' + (i + 1);
                h.id = id;
                h.style.scrollMarginTop = '100px';
                const li = document.createElement('li');
                li.innerHTML = '<a href="#' + id + '" class="hover:text-[#F27B29] flex items-start gap-2"><span class="text-[#F27B29] font-extrabold">' + (i + 1) + '.</span><span>' + h.textContent.trim() + '</span></a>';
                tocList.appendChild(li);
            });
            tocBox.classList.remove('hidden');
        }
    }

    // 3. Copy link button
    const copyBtn = document.getElementById('copyBlogLinkBtn');
    copyBtn?.addEventListener('click', () => {
        navigator.clipboard?.writeText(window.location.href).then(() => {
            copyBtn.textContent = 'Link Copied ✓';
            setTimeout(() => copyBtn.textContent = 'Copy Link', 2000);
        });
    });
});
</script>
@endpush
@endsection
