@php
    $phoneRaw   = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '+91 9999558041'));
    $wpRaw      = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl     = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $displayTel = $phoneRaw ? ('+91 ' . substr($phoneRaw, -10, 5) . ' ' . substr($phoneRaw, -5)) : '+91 9999558041';
    $email      = $siteContact->contact_email ?: ($siteContact->email ?? 'info@amairapetshop.com');
    $address    = $siteContact->address ?? 'New Delhi, India';
    $hours      = $siteContact->working_hours ?? 'Tue – Sun: 10:00 AM – 8:30 PM';

    $homeHref    = \Illuminate\Support\Facades\Route::has('home') ? route('home') : url('/');
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
    $aboutHref   = \Illuminate\Support\Facades\Route::has('about') ? route('about') : url('/about-us');
    $galleryHref = \Illuminate\Support\Facades\Route::has('gallery') ? route('gallery') : url('/gallery');
    $blogHref    = \Illuminate\Support\Facades\Route::has('blog.index') ? route('blog.index') : url('/blog');
    $contactHref = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');
@endphp

<footer class="relative bg-[#361714] text-[#F6E6DC] pt-16 pb-8 overflow-hidden">
    {{-- Top Warm Accent Strip --}}
    <div aria-hidden="true" class="absolute top-0 inset-x-0 h-1.5 bg-gradient-to-r from-[#F27B29] via-[#F18A7E] to-[#A84B36]"></div>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10">

            {{-- Brand Column --}}
            <div class="lg:col-span-4 space-y-4">
                <a href="{{ $homeHref }}" class="inline-flex items-center bg-white rounded-2xl px-4 py-2.5 shadow-md">
                    <img src="{{ $headerLogoUrl ?? asset('assets/img/logo.png') }}"
                         alt="Amaira Pet Shop - Be a Dog Parent"
                         class="h-12 w-auto object-contain">
                </a>
                <p class="text-sm text-[#E2C8BC] leading-relaxed max-w-sm">
                    Trusted destination for healthy, vet-checked, and fully vaccinated pure breed puppies. Honest health records and lifetime pet parent support.
                </p>
                <div class="flex items-center gap-2.5 pt-1">
                    @if(!empty($siteContact->instagram))
                        <a href="{{ $siteContact->instagram }}" target="_blank" rel="noopener noreferrer" aria-label="Instagram"
                           class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#F27B29] text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M7.75 2h8.5A5.75 5.75 0 0122 7.75v8.5A5.75 5.75 0 0116.25 22h-8.5A5.75 5.75 0 012 16.25v-8.5A5.75 5.75 0 017.75 2zm0 1.8A3.95 3.95 0 003.8 7.75v8.5a3.95 3.95 0 003.95 3.95h8.5a3.95 3.95 0 003.95-3.95v-8.5a3.95 3.95 0 00-3.95-3.95h-8.5zm4.25 3.2a5 5 0 110 10 5 5 0 010-10zm0 1.8a3.2 3.2 0 100 6.4 3.2 3.2 0 000-6.4zm5.25-2.3a1.15 1.15 0 110 2.3 1.15 1.15 0 010-2.3z"/></svg>
                        </a>
                    @endif
                    @if(!empty($siteContact->facebook))
                        <a href="{{ $siteContact->facebook }}" target="_blank" rel="noopener noreferrer" aria-label="Facebook"
                           class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#F27B29] text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M13.5 22v-8h2.7l.4-3h-3.1V9.1c0-.9.3-1.5 1.6-1.5h1.6V4.9c-.3 0-1.3-.1-2.4-.1-2.4 0-4 1.4-4 4.1V11H7.5v3h2.8v8h3.2z"/></svg>
                        </a>
                    @endif
                    @if(!empty($siteContact->youtube))
                        <a href="{{ $siteContact->youtube }}" target="_blank" rel="noopener noreferrer" aria-label="YouTube"
                           class="w-9 h-9 rounded-full bg-white/10 hover:bg-[#F27B29] text-white flex items-center justify-center transition-colors">
                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M21.6 7.2a2.7 2.7 0 00-1.9-1.9C18 4.8 12 4.8 12 4.8s-6 0-7.7.5A2.7 2.7 0 002.4 7.2 28.4 28.4 0 002 12a28.4 28.4 0 00.4 4.8 2.7 2.7 0 001.9 1.9c1.7.5 7.7.5 7.7.5s6 0 7.7-.5a2.7 2.7 0 001.9-1.9A28.4 28.4 0 0022 12a28.4 28.4 0 00-.4-4.8zM10 15.2V8.8l5.3 3.2-5.3 3.2z"/></svg>
                        </a>
                    @endif
                </div>
            </div>

            {{-- Quick Links --}}
            <div class="lg:col-span-2">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#FFD3B0] mb-4">Explore</h3>
                <ul class="space-y-2.5 text-sm text-[#E2C8BC]">
                    <li><a href="{{ $homeHref }}" class="hover:text-[#F27B29] transition-colors">Home</a></li>
                    <li><a href="{{ $aboutHref }}" class="hover:text-[#F27B29] transition-colors">About Amaira</a></li>
                    <li><a href="{{ $breedsHref }}" class="hover:text-[#F27B29] transition-colors">Available Puppies</a></li>
                    <li><a href="{{ $galleryHref }}" class="hover:text-[#F27B29] transition-colors">Photo Gallery</a></li>
                    <li><a href="{{ $blogHref }}" class="hover:text-[#F27B29] transition-colors">Pet Care Blog</a></li>
                    <li><a href="{{ $contactHref }}" class="hover:text-[#F27B29] transition-colors">Contact Us</a></li>
                </ul>
            </div>

            {{-- Popular Breeds (Dynamic from HeaderComposer) --}}
            <div class="lg:col-span-3">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#FFD3B0] mb-4">Popular Breeds</h3>
                <ul class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-1 gap-2.5 text-sm text-[#E2C8BC]">
                    @if(isset($navCategories) && $navCategories->isNotEmpty())
                        @foreach($navCategories->take(6) as $cat)
                            <li>
                                <a href="{{ url('/category/' . $cat->slug_url) }}" class="hover:text-[#F27B29] transition-colors">
                                    {{ $cat->categories }}
                                </a>
                            </li>
                        @endforeach
                    @else
                        <li><a href="{{ $breedsHref }}" class="hover:text-[#F27B29]">Golden Retriever</a></li>
                        <li><a href="{{ $breedsHref }}" class="hover:text-[#F27B29]">Shih Tzu</a></li>
                        <li><a href="{{ $breedsHref }}" class="hover:text-[#F27B29]">Toy Poodle</a></li>
                        <li><a href="{{ $breedsHref }}" class="hover:text-[#F27B29]">Siberian Husky</a></li>
                        <li><a href="{{ $breedsHref }}" class="hover:text-[#F27B29]">German Shepherd</a></li>
                    @endif
                </ul>
            </div>

            {{-- Store Contact --}}
            <div class="lg:col-span-3 space-y-3 text-sm text-[#E2C8BC]">
                <h3 class="text-sm font-extrabold uppercase tracking-wider text-[#FFD3B0] mb-4">Get in Touch</h3>
                <p class="leading-relaxed">{{ $address }}</p>
                <p class="text-[#FFD3B0] font-semibold">{{ $hours }}</p>
                <p>
                    <a href="tel:+91{{ substr($phoneRaw, -10) }}" class="text-white font-bold hover:text-[#F27B29] transition-colors">
                        {{ $displayTel }}
                    </a>
                </p>
                <p>
                    <a href="mailto:{{ $email }}" class="hover:text-[#F27B29] transition-colors break-all">
                        {{ $email }}
                    </a>
                </p>
            </div>

        </div>

        {{-- Copyright Row --}}
        <div class="pt-6 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-[#C7A697]">
            <p>© {{ date('Y') }} Amaira Pet Shop. All rights reserved.</p>
            <p>Healthy, Vaccinated Pure Breed Puppies • Be A Dog Parent</p>
        </div>
    </div>
</footer>

{{-- Floating Instant Call & WhatsApp Action Buttons --}}
<div class="fixed bottom-5 left-5 z-40">
    <a href="tel:+91{{ substr($phoneRaw, -10) }}"
       aria-label="Call Amaira Pet Shop"
       class="w-12 h-12 rounded-full bg-gradient-to-br from-[#F27B29] to-[#A84B36] text-white shadow-[0_10px_25px_rgba(242,123,41,0.4)] hover:scale-108 transition-transform flex items-center justify-center">
        <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
        </svg>
    </a>
</div>

<div class="fixed bottom-5 right-5 z-40">
    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi Amaira Pet Shop! I would like to enquire about available puppies.') }}"
       target="_blank"
       rel="noopener noreferrer"
       aria-label="Chat on WhatsApp"
       class="w-12 h-12 rounded-full bg-[#25D366] text-white shadow-[0_10px_25px_rgba(37,211,102,0.4)] hover:scale-108 transition-transform flex items-center justify-center">
        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24">
            <path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.86 11.86 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.18-3.47-8.42zM12.07 21.8h-.01a9.87 9.87 0 01-5.03-1.38l-.36-.21-3.73.98 1-3.64-.24-.37a9.85 9.85 0 01-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.12 1.03 6.99 2.9a9.82 9.82 0 012.89 6.99c0 5.45-4.44 9.88-9.9 9.88zm5.42-7.41c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.48-1.75-1.65-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.79.37-.27.3-1.04 1.02-1.04 2.48 0 1.46 1.07 2.88 1.22 3.08.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.88.12.57-.09 1.76-.72 2.01-1.41.25-.69.25-1.29.17-1.41-.07-.12-.27-.2-.57-.35z"/>
        </svg>
    </a>
</div>
