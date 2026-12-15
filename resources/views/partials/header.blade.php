@php
    $phoneRaw   = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? ''));
    $wpRaw      = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl     = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $displayTel = $phoneRaw ? ('+91 ' . substr($phoneRaw, -10, 5) . ' ' . substr($phoneRaw, -5)) : '+91 98765 43210';
    $email      = $siteContact->contact_email ?: ($siteContact->email ?? 'info@amairapetshop.com');
    $address    = $siteContact->address ?? 'New Delhi, India';
    $hours      = $siteContact->working_hours ?? 'Tue – Sun: 10 AM – 8:30 PM';

    $isHome     = request()->is('/');
    $isBreeds   = request()->is('breeds*') || request()->is('breed/*') || request()->is('category/*');
    $isAbout    = request()->is('about*') || request()->is('page/*');
    $isGallery  = request()->is('gallery*');
    $isBlog     = request()->is('blog*');
    $isContact  = request()->is('contact*');

    $homeHref    = \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/');
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
    $aboutHref   = \Illuminate\Support\Facades\Route::has('about') ? route('about') : url('/about-us');
    $galleryHref = \Illuminate\Support\Facades\Route::has('gallery') ? route('gallery') : url('/gallery');
    $blogHref    = \Illuminate\Support\Facades\Route::has('blog.index') ? route('blog.index') : url('/blog');
    $contactHref = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');
@endphp

<header id="amairaHeader" class="sticky top-0 z-50 w-full transition-all duration-300">

    {{-- =========================================================
         1. TOP WARM ESPRESSO UTILITY RIBBON (Collapses on Scroll)
    ========================================================== --}}
    <div id="amairaTopBar"
         class="bg-[#4A231E] text-[#FFF8F3] text-xs transition-all duration-300 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-9 flex items-center justify-between gap-4">

            {{-- Left: Live Open Status + Address --}}
            <div class="flex items-center gap-4 min-w-0">
                <span class="inline-flex items-center gap-1.5 font-medium text-[#FFD3B0] shrink-0">
                    <span class="relative flex h-2 w-2">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-[#F27B29] opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-2 w-2 bg-[#F27B29]"></span>
                    </span>
                    <span class="hidden sm:inline">{{ $hours }}</span>
                    <span class="sm:hidden">Open Today</span>
                </span>

                <span class="hidden md:inline-block h-3.5 w-px bg-white/15"></span>

                <div class="hidden md:flex items-center gap-1.5 text-[#F6E6DC] truncate">
                    <svg class="w-3.5 h-3.5 text-[#F27B29] shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    <span class="truncate">{{ $address }}</span>
                </div>
            </div>

            {{-- Right: Email + Direct Phone + Socials --}}
            <div class="flex items-center gap-4 shrink-0">
                <a href="mailto:{{ $email }}"
                   class="hidden lg:inline-flex items-center gap-1.5 text-[#F6E6DC] hover:text-[#F27B29] transition-colors">
                    <svg class="w-3.5 h-3.5 text-[#F27B29]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    <span>{{ $email }}</span>
                </a>

                <a href="tel:+91{{ substr($phoneRaw, -10) }}"
                   class="inline-flex items-center gap-1.5 font-semibold text-white hover:text-[#FFD3B0] transition-colors">
                    <svg class="w-3.5 h-3.5 text-[#F27B29]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                    </svg>
                    <span>{{ $displayTel }}</span>
                </a>

                {{-- Compact Social Icons --}}
                <div class="hidden sm:flex items-center gap-2 pl-2 border-l border-white/15">
                    @if(!empty($siteContact->instagram))
                        <a href="{{ $siteContact->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                           class="w-6 h-6 rounded-full bg-white/10 hover:bg-[#F27B29] flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 1.8A3.95 3.95 0 003.8 7.75v8.5a3.95 3.95 0 003.95 3.95h8.5a3.95 3.95 0 003.95-3.95v-8.5a3.95 3.95 0 00-3.95-3.95h-8.5zm4.25 3.2a5 5 0 110 10 5 5 0 010-10zm0 1.8a3.2 3.2 0 100 6.4 3.2 3.2 0 000-6.4zm5.25-2.3a1.15 1.15 0 110 2.3 1.15 1.15 0 010-2.3z"/></svg>
                        </a>
                    @endif
                    @if(!empty($siteContact->facebook))
                        <a href="{{ $siteContact->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                           class="w-6 h-6 rounded-full bg-white/10 hover:bg-[#F27B29] flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.5v3h2.8v8h3.2z"/></svg>
                        </a>
                    @endif
                    @if(!empty($siteContact->youtube))
                        <a href="{{ $siteContact->youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                           class="w-6 h-6 rounded-full bg-white/10 hover:bg-[#F27B29] flex items-center justify-center transition-colors">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M21.6 7.2a2.7 2.7 0 00-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5A2.7 2.7 0 002.4 7.2 28.4 28.4 0 002 12a28.4 28.4 0 00.4 4.8 2.7 2.7 0 001.9 1.9c1.7.5 7.7.5 7.7.5s6 0 7.7-.5a2.7 2.7 0 001.9-1.9A28.4 28.4 0 0022 12a28.4 28.4 0 00-.4-4.8zM10 15.2V8.8l5.3 3.2-5.3 3.2z"/></svg>
                        </a>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- =========================================================
         2. MAIN GLASSMORPHIC NAVIGATION BAR (Distinct Pill Nav)
    ========================================================== --}}
    <div id="amairaMainNav"
         class="bg-white/95 backdrop-blur-md border-b border-[#F2E2D6] transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-[74px] md:h-[82px] gap-4">

                {{-- Brand Logo --}}
                <a href="{{ $homeHref }}" class="flex items-center gap-3 shrink-0 group focus:outline-none">
                    <img src="{{ $headerLogoUrl }}"
                         alt="Amaira Pet Shop - Be a Dog Parent"
                         class="h-12 md:h-14 w-auto object-contain transition-transform duration-300 group-hover:scale-[1.03]">
                </a>

                {{-- Desktop Centered Pill Navigation Capsule --}}
                <nav aria-label="Primary Navigation"
                     class="hidden lg:flex items-center gap-1 bg-[#FFF8F3] border border-[#F2E2D6] rounded-full px-2 py-1.5 shadow-[0_2px_10px_rgba(74,35,30,0.04)]">

                    {{-- Home --}}
                    <a href="{{ $homeHref }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ $isHome ? 'bg-[#4A231E] text-white shadow-sm' : 'text-[#4A231E] hover:bg-white hover:text-[#F27B29]' }}">
                        Home
                    </a>

                    {{-- Breeds Mega-Dropdown --}}
                    <div class="relative group" data-dropdown>
                        <button type="button"
                                data-dropdown-btn
                                aria-expanded="false"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ $isBreeds ? 'bg-[#4A231E] text-white shadow-sm' : 'text-[#4A231E] hover:bg-white hover:text-[#F27B29]' }}">
                            <span>Breeds</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        {{-- Mega Dropdown Panel --}}
                        <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-1/2 -translate-x-1/2 top-full pt-3 w-[560px] z-50">
                            <div class="bg-white rounded-2xl border border-[#F2E2D6] shadow-[0_20px_50px_rgba(74,35,30,0.12)] overflow-hidden">
                                <div class="p-5">
                                    <div class="flex items-center justify-between pb-3 mb-3 border-b border-[#F5EAE1]">
                                        <div>
                                            <p class="text-[11px] font-bold uppercase tracking-wider text-[#F27B29]">Explore Pure Breeds</p>
                                            <h3 class="text-sm font-bold text-[#4A231E]">Find Your Ideal Companion</h3>
                                        </div>
                                        <a href="{{ $breedsHref }}"
                                           class="text-xs font-semibold text-[#A84B36] hover:text-[#F27B29] inline-flex items-center gap-1">
                                            View All Breeds
                                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/></svg>
                                        </a>
                                    </div>

                                    @if($navCategories->isNotEmpty())
                                        <div class="grid grid-cols-2 gap-1.5">
                                            @foreach($navCategories->take(10) as $cat)
                                                <a href="{{ url('/category/' . $cat->slug_url) }}"
                                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl hover:bg-[#FFF8F3] text-sm font-medium text-[#4A231E] hover:text-[#F27B29] transition-colors group/item">
                                                    <span class="w-2 h-2 rounded-full bg-[#F27B29]/40 group-hover/item:bg-[#F27B29] transition-colors shrink-0"></span>
                                                    <span class="truncate">{{ $cat->categories }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <div class="grid grid-cols-2 gap-1.5">
                                            @foreach(['Golden Retriever', 'Shih Tzu', 'Labrador', 'Siberian Husky', 'Toy Poodle', 'German Shepherd'] as $sampleBreed)
                                                <a href="{{ $breedsHref }}"
                                                   class="flex items-center gap-2.5 px-3 py-2 rounded-xl hover:bg-[#FFF8F3] text-sm font-medium text-[#4A231E] hover:text-[#F27B29] transition-colors">
                                                    <span class="w-2 h-2 rounded-full bg-[#F27B29]/50 shrink-0"></span>
                                                    <span>{{ $sampleBreed }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    @endif
                                </div>

                                {{-- Bottom Quick Strip inside Mega Menu --}}
                                <div class="bg-[#FFF8F3] px-5 py-3 border-t border-[#F2E2D6] flex items-center justify-between gap-3">
                                    <span class="text-xs text-[#6B443B]">Need help picking the right breed for your home?</span>
                                    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi Amaira Pet Shop, I need guidance choosing the right puppy breed for my family.') }}"
                                       target="_blank" rel="noopener noreferrer"
                                       class="shrink-0 inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-xs font-semibold transition-colors">
                                        Ask Our Expert
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- About Us Dropdown --}}
                    <div class="relative group" data-dropdown>
                        <button type="button"
                                data-dropdown-btn
                                aria-expanded="false"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ $isAbout ? 'bg-[#4A231E] text-white shadow-sm' : 'text-[#4A231E] hover:bg-white hover:text-[#F27B29]' }}">
                            <span>About Us</span>
                            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:rotate-180" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>

                        <div class="invisible opacity-0 translate-y-2 group-hover:visible group-hover:opacity-100 group-hover:translate-y-0 transition-all duration-200 absolute left-0 top-full pt-3 w-60 z-50">
                            <div class="bg-white rounded-2xl border border-[#F2E2D6] shadow-[0_18px_40px_rgba(74,35,30,0.12)] p-2">
                                <a href="{{ $aboutHref }}" class="flex items-center justify-between px-3.5 py-2.5 rounded-xl text-sm font-medium text-[#4A231E] hover:bg-[#FFF8F3] hover:text-[#F27B29] transition-colors">
                                    <span>Our Story</span>
                                    <span class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-[#FFF0E4] text-[#A84B36]">Amaira</span>
                                </a>
                                <a href="{{ $aboutHref }}#why-amaira" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium text-[#4A231E] hover:bg-[#FFF8F3] hover:text-[#F27B29] transition-colors">
                                    Health &amp; Vaccination Promise
                                </a>
                                <a href="{{ $homeHref }}#happy-families" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium text-[#4A231E] hover:bg-[#FFF8F3] hover:text-[#F27B29] transition-colors">
                                    Happy Pet Parents
                                </a>
                                @foreach($navCustomPages as $cPage)
                                    <a href="{{ url('/page/' . $cPage->slug_url) }}" class="block px-3.5 py-2.5 rounded-xl text-sm font-medium text-[#4A231E] hover:bg-[#FFF8F3] hover:text-[#F27B29] transition-colors capitalize">
                                        {{ $cPage->page_title }}
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    {{-- Gallery --}}
                    <a href="{{ $galleryHref }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ $isGallery ? 'bg-[#4A231E] text-white shadow-sm' : 'text-[#4A231E] hover:bg-white hover:text-[#F27B29]' }}">
                        Gallery
                    </a>

                    {{-- Blog --}}
                    <a href="{{ $blogHref }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ $isBlog ? 'bg-[#4A231E] text-white shadow-sm' : 'text-[#4A231E] hover:bg-white hover:text-[#F27B29]' }}">
                        Blog
                    </a>

                    {{-- Contact --}}
                    <a href="{{ $contactHref }}"
                       class="px-4 py-2 rounded-full text-sm font-semibold transition-all duration-200 {{ $isContact ? 'bg-[#4A231E] text-white shadow-sm' : 'text-[#4A231E] hover:bg-white hover:text-[#F27B29]' }}">
                        Contact
                    </a>
                </nav>

                {{-- Right Action Cluster --}}
                <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">

                    {{-- Quick Breed Search Trigger --}}
                    <button type="button"
                            id="amairaSearchOpen"
                            aria-label="Search Dog Breeds"
                            class="w-10 h-10 rounded-full bg-[#FFF8F3] border border-[#F2E2D6] text-[#4A231E] hover:border-[#F27B29] hover:text-[#F27B29] flex items-center justify-center transition-all duration-200 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                        </svg>
                    </button>

                    {{-- WhatsApp Instant Chat Button --}}
                    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi Amaira Pet Shop! I would like to enquire about available puppies.') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       aria-label="WhatsApp Amaira Pet Shop"
                       class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full bg-[#EBF9F0] border border-[#C6ECD4] text-[#1D8F4E] hover:bg-[#25D366] hover:text-white hover:border-[#25D366] transition-all duration-200">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.86 11.86 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.18-3.47-8.42zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.85 9.85 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.89 6.99c0 5.45-4.44 9.88-9.9 9.88zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
                        </svg>
                    </a>

                    {{-- Primary Warm Gradient CTA Button --}}
                    <a href="{{ $contactHref }}"
                       class="hidden md:inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-sm font-bold shadow-[0_6px_18px_rgba(242,123,41,0.32)] hover:shadow-[0_8px_22px_rgba(168,75,54,0.38)] hover:-translate-y-0.5 transition-all duration-200">
                        <span>Book a Visit</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>

                    {{-- Mobile Hamburger Button --}}
                    <button type="button"
                            id="amairaMenuOpen"
                            aria-label="Open Menu"
                            aria-expanded="false"
                            class="lg:hidden w-10 h-10 rounded-full bg-[#4A231E] text-white hover:bg-[#A84B36] flex items-center justify-center transition-colors cursor-pointer">
                        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h12"/>
                        </svg>
                    </button>
                </div>

            </div>
        </div>
    </div>

    {{-- =========================================================
         3. SLIDE-DOWN QUICK BREED SEARCH BAR
    ========================================================== --}}
    <div id="amairaSearchBar"
         class="hidden bg-[#FFF8F3] border-b border-[#F2E2D6] shadow-lg">
        <div class="max-w-3xl mx-auto px-4 py-4">
            <form action="{{ $breedsHref }}" method="GET" class="flex items-center gap-2">
                <div class="relative flex-1">
                    <svg class="w-4 h-4 text-[#A84B36] absolute left-4 top-1/2 -translate-y-1/2" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m1.85-5.15a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                    <input type="text"
                           id="amairaSearchInput"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Search puppies by breed (e.g. Shih Tzu, Golden Retriever, Husky, Toy Poodle)..."
                           class="w-full pl-11 pr-4 py-3 rounded-full bg-white border border-[#E7CFC0] text-sm text-[#4A231E] placeholder-[#9B7A70] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                </div>
                <button type="submit"
                        class="px-5 py-3 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-sm font-semibold transition-colors cursor-pointer shrink-0">
                    Search
                </button>
                <button type="button"
                        id="amairaSearchClose"
                        aria-label="Close Search"
                        class="w-10 h-10 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:text-[#F27B29] flex items-center justify-center shrink-0 cursor-pointer">
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </form>
        </div>
    </div>
</header>

{{-- =========================================================
     4. MOBILE OFF-CANVAS DRAWER (Zero Horizontal Overflow)
========================================================== --}}
<div id="amairaDrawerBackdrop"
     class="fixed inset-0 z-[60] bg-[#4A231E]/50 backdrop-blur-sm opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>

<aside id="amairaMobileDrawer"
       aria-label="Mobile Navigation"
       class="fixed top-0 right-0 z-[70] h-full w-[86%] max-w-sm bg-white shadow-2xl translate-x-full transition-transform duration-300 ease-out flex flex-col lg:hidden">

    {{-- Drawer Header --}}
    <div class="flex items-center justify-between px-5 py-4 border-b border-[#F2E2D6] bg-[#FFF8F3]">
        <img src="{{ $headerLogoUrl }}" alt="Amaira Pet Shop" class="h-11 w-auto object-contain">
        <button type="button"
                id="amairaMenuClose"
                aria-label="Close Menu"
                class="w-9 h-9 rounded-full bg-white border border-[#E7CFC0] text-[#4A231E] hover:text-[#F27B29] flex items-center justify-center cursor-pointer">
            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    {{-- Drawer Scrollable Links --}}
    <div class="flex-1 overflow-y-auto px-5 py-5 space-y-2">
        <a href="{{ $homeHref }}"
           class="block px-4 py-3 rounded-xl text-sm font-semibold {{ $isHome ? 'bg-[#FFF0E4] text-[#A84B36]' : 'text-[#4A231E] hover:bg-[#FFF8F3]' }}">
            Home
        </a>

        {{-- Mobile Breeds Accordion --}}
        <div class="rounded-xl border border-[#F2E2D6] overflow-hidden">
            <button type="button"
                    data-mobile-accordion="mobileBreedsPanel"
                    class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold text-[#4A231E] bg-[#FFFDFB] cursor-pointer">
                <span>Dog Breeds</span>
                <svg class="w-4 h-4 text-[#F27B29] transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="mobileBreedsPanel" class="hidden bg-[#FFF8F3] px-3 py-2 space-y-1 border-t border-[#F2E2D6]">
                <a href="{{ $breedsHref }}" class="block px-3 py-2 rounded-lg text-xs font-bold text-[#F27B29]">
                    All Available Breeds →
                </a>
                @foreach($navCategories->take(10) as $cat)
                    <a href="{{ url('/category/' . $cat->slug_url) }}" class="block px-3 py-2 rounded-lg text-sm text-[#4A231E] hover:bg-white">
                        {{ $cat->categories }}
                    </a>
                @endforeach
            </div>
        </div>

        {{-- Mobile About Accordion --}}
        <div class="rounded-xl border border-[#F2E2D6] overflow-hidden">
            <button type="button"
                    data-mobile-accordion="mobileAboutPanel"
                    class="w-full flex items-center justify-between px-4 py-3 text-sm font-semibold text-[#4A231E] bg-[#FFFDFB] cursor-pointer">
                <span>About Amaira</span>
                <svg class="w-4 h-4 text-[#F27B29] transition-transform duration-200" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                </svg>
            </button>
            <div id="mobileAboutPanel" class="hidden bg-[#FFF8F3] px-3 py-2 space-y-1 border-t border-[#F2E2D6]">
                <a href="{{ $aboutHref }}" class="block px-3 py-2 rounded-lg text-sm text-[#4A231E] hover:bg-white">Our Story</a>
                <a href="{{ $aboutHref }}#why-amaira" class="block px-3 py-2 rounded-lg text-sm text-[#4A231E] hover:bg-white">Health &amp; Vaccination Promise</a>
                @foreach($navCustomPages as $cPage)
                    <a href="{{ url('/page/' . $cPage->slug_url) }}" class="block px-3 py-2 rounded-lg text-sm text-[#4A231E] hover:bg-white capitalize">
                        {{ $cPage->page_title }}
                    </a>
                @endforeach
            </div>
        </div>

        <a href="{{ $galleryHref }}"
           class="block px-4 py-3 rounded-xl text-sm font-semibold {{ $isGallery ? 'bg-[#FFF0E4] text-[#A84B36]' : 'text-[#4A231E] hover:bg-[#FFF8F3]' }}">
            Gallery
        </a>
        <a href="{{ $blogHref }}"
           class="block px-4 py-3 rounded-xl text-sm font-semibold {{ $isBlog ? 'bg-[#FFF0E4] text-[#A84B36]' : 'text-[#4A231E] hover:bg-[#FFF8F3]' }}">
            Blog &amp; Pet Care Tips
        </a>
        <a href="{{ $contactHref }}"
           class="block px-4 py-3 rounded-xl text-sm font-semibold {{ $isContact ? 'bg-[#FFF0E4] text-[#A84B36]' : 'text-[#4A231E] hover:bg-[#FFF8F3]' }}">
            Contact Us
        </a>

        {{-- Store Address Card --}}
        <div class="mt-4 p-4 rounded-2xl bg-[#FFF8F3] border border-[#F2E2D6] text-xs text-[#6B443B] space-y-1.5">
            <p class="font-bold text-[#4A231E]">Visit Amaira Pet Shop</p>
            <p>{{ $address }}</p>
            <p class="text-[#A84B36] font-medium">{{ $hours }}</p>
        </div>
    </div>

    {{-- Drawer Sticky Bottom CTAs --}}
    <div class="p-4 border-t border-[#F2E2D6] bg-white grid grid-cols-2 gap-2.5">
        <a href="tel:+91{{ substr($phoneRaw, -10) }}"
           class="inline-flex items-center justify-center gap-1.5 py-3 rounded-xl bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-xs font-bold shadow-sm">
            Call Now
        </a>
        <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi Amaira Pet Shop! I want to enquire about puppies.') }}"
           target="_blank" rel="noopener noreferrer"
           class="inline-flex items-center justify-center gap-1.5 py-3 rounded-xl bg-[#25D366] text-white text-xs font-bold shadow-sm">
            WhatsApp
        </a>
    </div>
</aside>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const topBar       = document.getElementById('amairaTopBar');
    const mainNav      = document.getElementById('amairaMainNav');
    const menuOpen     = document.getElementById('amairaMenuOpen');
    const menuClose    = document.getElementById('amairaMenuClose');
    const drawer       = document.getElementById('amairaMobileDrawer');
    const backdrop     = document.getElementById('amairaDrawerBackdrop');
    const searchOpen   = document.getElementById('amairaSearchOpen');
    const searchClose  = document.getElementById('amairaSearchClose');
    const searchBar    = document.getElementById('amairaSearchBar');
    const searchInput  = document.getElementById('amairaSearchInput');

    // 1. Sticky scroll effect (hides utility ribbon & adds refined elevation)
    function handleScroll() {
        const scrolled = window.scrollY > 40;
        if (topBar) {
            topBar.style.maxHeight = scrolled ? '0px' : '40px';
            topBar.style.opacity   = scrolled ? '0' : '1';
        }
        if (mainNav) {
            mainNav.classList.toggle('shadow-[0_10px_30px_rgba(74,35,30,0.08)]', scrolled);
        }
    }
    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    // 2. Mobile Off-Canvas Drawer
    function openDrawer() {
        drawer.classList.remove('translate-x-full');
        backdrop.classList.remove('opacity-0', 'pointer-events-none');
        document.body.style.overflow = 'hidden';
        if (menuOpen) menuOpen.setAttribute('aria-expanded', 'true');
    }
    function closeDrawer() {
        drawer.classList.add('translate-x-full');
        backdrop.classList.add('opacity-0', 'pointer-events-none');
        document.body.style.overflow = '';
        if (menuOpen) menuOpen.setAttribute('aria-expanded', 'false');
    }
    if (menuOpen)  menuOpen.addEventListener('click', openDrawer);
    if (menuClose) menuClose.addEventListener('click', closeDrawer);
    if (backdrop)  backdrop.addEventListener('click', closeDrawer);

    // 3. Mobile Accordions
    document.querySelectorAll('[data-mobile-accordion]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            const targetId = btn.getAttribute('data-mobile-accordion');
            const panel = document.getElementById(targetId);
            const icon = btn.querySelector('svg');
            if (!panel) return;
            const isHidden = panel.classList.toggle('hidden');
            if (icon) icon.style.transform = isHidden ? 'rotate(0deg)' : 'rotate(180deg)';
        });
    });

    // 4. Quick Breed Search Toggle
    function toggleSearch(forceClose) {
        if (!searchBar) return;
        const willHide = forceClose === true ? true : !searchBar.classList.contains('hidden');
        searchBar.classList.toggle('hidden', willHide);
        if (!willHide && searchInput) {
            setTimeout(() => searchInput.focus(), 60);
        }
    }
    if (searchOpen)  searchOpen.addEventListener('click', () => toggleSearch(false));
    if (searchClose) searchClose.addEventListener('click', () => toggleSearch(true));

    // Close overlays on Escape key
    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            closeDrawer();
            toggleSearch(true);
        }
    });
});
</script>
@endpush
