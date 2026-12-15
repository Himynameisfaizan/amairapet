@php
    $phoneRaw = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9999558041'));
    $wpRaw    = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl   = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;

    $familyFallbacks = [
        'https://images.unsplash.com/photo-1544568100-847a948585b9?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1518717758536-85ae29035b6d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1552053831-71594a27632d?auto=format&fit=crop&w=600&q=80',
        'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=600&q=80',
    ];

    $familyLabels = [
        'Verified Pet Parent • Delhi NCR',
        'Happy Puppy Handover',
        'Adopted with Health Card',
        'Amaira Family Member',
        '100% Healthy & Playful',
        'Trusted Adoption Story',
    ];

    $familyCards = [];
    if (isset($happyCustomers) && $happyCustomers->isNotEmpty()) {
        foreach ($happyCustomers->values() as $i => $hc) {
            $raw = ltrim((string) ($hc->image_path ?? ''), '/');
            $familyCards[] = [
                'src'      => $raw !== '' ? (str_starts_with($raw, 'http') ? $raw : asset($raw)) : $familyFallbacks[$i % count($familyFallbacks)],
                'fallback' => $familyFallbacks[$i % count($familyFallbacks)],
                'caption'  => $familyLabels[$i % count($familyLabels)],
            ];
        }
    } else {
        foreach ($familyFallbacks as $i => $url) {
            $familyCards[] = [
                'src'      => $url,
                'fallback' => $url,
                'caption'  => $familyLabels[$i % count($familyLabels)],
            ];
        }
    }
@endphp

<section id="happy-families" class="relative py-20 lg:py-28 bg-[#FFFDFB] overflow-hidden">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6 mb-12 amaira-reveal">
            <div class="max-w-2xl">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                    <svg class="w-3.5 h-3.5 text-[#F27B29]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M6.267 3.455a3.066 3.066 0 001.745-.723 3.066 3.066 0 013.976 0 3.066 3.066 0 001.745.723 3.066 3.066 0 012.812 2.812c.051.643.304 1.254.723 1.745a3.066 3.066 0 010 3.976 3.066 3.066 0 00-.723 1.745 3.066 3.066 0 01-2.812 2.812 3.066 3.066 0 00-1.745.723 3.066 3.066 0 01-3.976 0 3.066 3.066 0 00-1.745-.723 3.066 3.066 0 01-2.812-2.812 3.066 3.066 0 00-.723-1.745 3.066 3.066 0 010-3.976 3.066 3.066 0 00.723-1.745 3.066 3.066 0 012.812-2.812zm7.44 5.252a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    Why Pet Parents Trust Amaira
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#4A231E] leading-[1.15]">
                    Built on <span class="text-[#F27B29]">Honest Health Records</span> &amp; Real Family Smiles
                </h2>
            </div>
            <p class="text-sm sm:text-base text-[#6B443B] max-w-md leading-relaxed">
                Bringing a puppy home is an emotional decision. We keep every single detail transparent—from live video previews and vet cards to lifetime care advice.
            </p>
        </div>

        {{-- =========================================================
             ASYMMETRIC BENTO TRUST ARCHITECTURE
        ========================================================== --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            {{-- LEFT: DEEP ESPRESSO VERIFIED AUTHORITY CARD --}}
            <div class="lg:col-span-5 amaira-reveal">
                <div class="h-full rounded-[2rem] bg-[#4A231E] text-white p-7 sm:p-8 flex flex-col justify-between relative overflow-hidden shadow-[0_24px_60px_rgba(74,35,30,0.22)]">

                    {{-- Subtle Warm Corner Glow --}}
                    <div aria-hidden="true" class="absolute -top-20 -right-20 w-64 h-64 rounded-full bg-[#F27B29]/25 blur-3xl"></div>
                    <div aria-hidden="true" class="absolute -bottom-24 -left-16 w-56 h-56 rounded-full bg-[#A84B36]/30 blur-3xl"></div>

                    <div class="relative space-y-6">
                        {{-- Google-Verified Style Rating Pill --}}
                        <div class="inline-flex items-center gap-3 bg-white/10 backdrop-blur-md border border-white/15 rounded-2xl px-4 py-3">
                            <div class="w-10 h-10 rounded-xl bg-white flex items-center justify-center shrink-0 shadow-sm">
                                {{-- Clean Multi-Color Google G SVG --}}
                                <svg class="w-5 h-5" viewBox="0 0 24 24">
                                    <path fill="#4285F4" d="M23.49 12.27c0-.79-.07-1.54-.2-2.27H12v4.51h6.47a5.54 5.54 0 01-2.4 3.63v3.02h3.88c2.27-2.09 3.54-5.17 3.54-8.89z"/>
                                    <path fill="#34A853" d="M12 24c3.24 0 5.95-1.07 7.94-2.9l-3.88-3.02c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.72-4.96H1.27v3.11A12 12 0 0012 24z"/>
                                    <path fill="#FBBC05" d="M5.28 14.27A7.2 7.2 0 014.9 12c0-.79.14-1.55.38-2.27V6.62H1.27A12 12 0 000 12c0 1.94.46 3.77 1.27 5.38l4.01-3.11z"/>
                                    <path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.44-3.44C17.95 1.19 15.24 0 12 0 7.31 0 3.25 2.69 1.27 6.62l4.01 3.11c.95-2.85 3.6-4.96 6.72-4.96z"/>
                                </svg>
                            </div>
                            <div>
                                <div class="flex items-center gap-1.5">
                                    <span class="text-lg font-extrabold text-white leading-none">4.9</span>
                                    <div class="flex text-[#FFB547]">
                                        @for($i = 0; $i < 5; $i++)
                                            <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.967a1 1 0 00.95.69h4.175c.969 0 1.371 1.24.588 1.81l-3.378 2.455a1 1 0 00-.364 1.118l1.287 3.967c.3.921-.755 1.688-1.54 1.118l-3.378-2.454a1 1 0 00-1.175 0l-3.378 2.454c-.784.57-1.838-.197-1.539-1.118l1.287-3.967a1 1 0 00-.364-1.118L2.05 9.394c-.783-.57-.38-1.81.588-1.81h4.175a1 1 0 00.95-.69l1.286-3.967z"/></svg>
                                        @endfor
                                    </div>
                                </div>
                                <p class="text-[11px] text-[#FFD3B0] font-medium mt-1">Verified Google Pet Parent Rating</p>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-2xl sm:text-3xl font-extrabold leading-snug text-white">
                                Meet, Verify &amp; Only Then Welcome Your Puppy Home.
                            </h3>
                            <p class="mt-3 text-sm text-[#F0DCD0] leading-relaxed">
                                No stock photos, no pressure. Inspect vaccination cards, observe your puppy playing happily, and talk directly with our breed specialists before making any commitment.
                            </p>
                        </div>

                        {{-- Animated Count-Up Trust Counters --}}
                        <div class="grid grid-cols-2 gap-3.5 pt-2">
                            <div class="rounded-2xl bg-white/8 border border-white/10 p-4">
                                <p class="text-2xl sm:text-3xl font-extrabold text-[#F27B29]">
                                    <span data-count-to="650">650</span>+
                                </p>
                                <p class="text-xs text-[#F6E6DC] mt-1 font-medium">Happy Dog Families</p>
                            </div>
                            <div class="rounded-2xl bg-white/8 border border-white/10 p-4">
                                <p class="text-2xl sm:text-3xl font-extrabold text-[#FFB547]">
                                    <span data-count-to="100">100</span>%
                                </p>
                                <p class="text-xs text-[#F6E6DC] mt-1 font-medium">Vaccinated Handover</p>
                            </div>
                            <div class="rounded-2xl bg-white/8 border border-white/10 p-4">
                                <p class="text-2xl sm:text-3xl font-extrabold text-white">
                                    <span data-count-to="{{ max(25, $totalBreeds ?? 25) }}">{{ max(25, $totalBreeds ?? 25) }}</span>+
                                </p>
                                <p class="text-xs text-[#F6E6DC] mt-1 font-medium">Pure Dog Breeds</p>
                            </div>
                            <div class="rounded-2xl bg-white/8 border border-white/10 p-4">
                                <p class="text-2xl sm:text-3xl font-extrabold text-[#F18A7E]">24/7</p>
                                <p class="text-xs text-[#F6E6DC] mt-1 font-medium">Post-Adoption Care</p>
                            </div>
                        </div>
                    </div>

                    {{-- Direct Trust Action CTA --}}
                    <div class="relative mt-7 pt-6 border-t border-white/15 flex flex-wrap items-center justify-between gap-3">
                        <span class="text-xs text-[#FFD3B0] font-medium">Want to see vaccination records live?</span>
                        <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi Amaira Pet Shop, I want to verify available puppies and vaccination records.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-[#F27B29] hover:bg-[#ff8a3b] text-white text-xs font-bold shadow-md transition-all">
                            <span>Verify on WhatsApp</span>
                            <svg class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- RIGHT: 4-CARD INTERACTIVE TRUST PROMISE BENTO --}}
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-5">

                {{-- Trust Card 1 --}}
                <div class="amaira-reveal group rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] hover:border-[#F27B29]/60 p-6 sm:p-7 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(74,35,30,0.08)] flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-[#F2E2D6] text-[#F27B29] flex items-center justify-center shadow-sm group-hover:bg-[#F27B29] group-hover:text-white transition-colors duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-extrabold text-[#D5B29A]">01</span>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#4A231E]">Original Vet &amp; Vaccine Booklet</h3>
                        <p class="mt-2 text-sm text-[#6B443B] leading-relaxed">
                            Har puppy ke saath vet-signed vaccination card, deworming schedule aur health check report milti hai—zero verbal promises.
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-[#F0DFD2] text-xs font-bold text-[#A84B36] flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#25D366]"></span>
                        100% Documented Health History
                    </div>
                </div>

                {{-- Trust Card 2 --}}
                <div class="amaira-reveal group rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] hover:border-[#F27B29]/60 p-6 sm:p-7 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(74,35,30,0.08)] flex flex-col justify-between" style="transition-delay: 80ms;">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-[#F2E2D6] text-[#A84B36] flex items-center justify-center shadow-sm group-hover:bg-[#A84B36] group-hover:text-white transition-colors duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-extrabold text-[#D5B29A]">02</span>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#4A231E]">Zero Fake Photos — Meet Live</h3>
                        <p class="mt-2 text-sm text-[#6B443B] leading-relaxed">
                            Store par personally aakar puppy se milo ya WhatsApp live video call par puppy ki activity, coat aur temperament real-time dekho.
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-[#F0DFD2] text-xs font-bold text-[#A84B36] flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#F27B29]"></span>
                        In-Store Visit &amp; Live Video Available
                    </div>
                </div>

                {{-- Trust Card 3 --}}
                <div class="amaira-reveal group rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] hover:border-[#F27B29]/60 p-6 sm:p-7 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(74,35,30,0.08)] flex flex-col justify-between" style="transition-delay: 140ms;">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-[#F2E2D6] text-[#F27B29] flex items-center justify-center shadow-sm group-hover:bg-[#F27B29] group-hover:text-white transition-colors duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                                </svg>
                            </div>
                            <span class="text-xs font-extrabold text-[#D5B29A]">03</span>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#4A231E]">Right Breed Match for Your Home</h3>
                        <p class="mt-2 text-sm text-[#6B443B] leading-relaxed">
                            Flat space, family members, climate aur routine samajh kar hum aapko wahi breed suggest karte hain jo aapki family ke liye perfect ho.
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-[#F0DFD2] text-xs font-bold text-[#A84B36] flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#A84B36]"></span>
                        Honest Breed &amp; Weather Consultation
                    </div>
                </div>

                {{-- Trust Card 4 --}}
                <div class="amaira-reveal group rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] hover:border-[#F27B29]/60 p-6 sm:p-7 transition-all duration-300 hover:-translate-y-1 hover:shadow-[0_18px_40px_rgba(74,35,30,0.08)] flex flex-col justify-between" style="transition-delay: 200ms;">
                    <div>
                        <div class="flex items-center justify-between mb-5">
                            <div class="w-12 h-12 rounded-2xl bg-white border border-[#F2E2D6] text-[#A84B36] flex items-center justify-center shadow-sm group-hover:bg-[#A84B36] group-hover:text-white transition-colors duration-300">
                                <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-extrabold text-[#D5B29A]">04</span>
                        </div>
                        <h3 class="text-lg font-extrabold text-[#4A231E]">After-Adoption Diet &amp; Care</h3>
                        <p class="mt-2 text-sm text-[#6B443B] leading-relaxed">
                            Hamara saath handover par khatam nahi hota—age-wise feeding chart, potty training aur grooming tips par lifetime support milta hai.
                        </p>
                    </div>
                    <div class="mt-5 pt-4 border-t border-[#F0DFD2] text-xs font-bold text-[#A84B36] flex items-center gap-1.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#25D366]"></span>
                        Free Starter Feeding Chart Included
                    </div>
                </div>

            </div>
        </div>

        {{-- =========================================================
             SMOOTH AUTO-SCROLLING POLAROID "HAPPY FAMILIES" RIBBON
        ========================================================== --}}
        <div class="mt-14 pt-12 border-t border-[#F2E2D6] amaira-reveal">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 mb-7">
                <div>
                    <p class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">Real Moments</p>
                    <h3 class="text-xl sm:text-2xl font-extrabold text-[#4A231E]">
                        Smiling Pet Parents Who Chose Amaira
                    </h3>
                </div>
                <span class="inline-flex items-center gap-2 text-xs font-semibold text-[#6B443B] bg-[#FFF8F3] border border-[#F2E2D6] px-3.5 py-1.5 rounded-full self-start sm:self-auto">
                    <span class="w-2 h-2 rounded-full bg-[#25D366]"></span>
                    Hover any photo to pause
                </span>
            </div>

            {{-- Infinite Smooth Polaroid Track (No Horizontal Page Overflow) --}}
            <div class="relative overflow-hidden py-3 -mx-2 px-2">
                {{-- Soft Edge Masks --}}
                <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 left-0 w-10 sm:w-20 bg-gradient-to-r from-[#FFFDFB] to-transparent z-10"></div>
                <div aria-hidden="true" class="pointer-events-none absolute inset-y-0 right-0 w-10 sm:w-20 bg-gradient-to-l from-[#FFFDFB] to-transparent z-10"></div>

                <div class="amaira-polaroid-track flex gap-5 w-max">
                    @for($loopCopy = 0; $loopCopy < 2; $loopCopy++)
                        @foreach($familyCards as $idx => $card)
                            <div class="w-52 sm:w-60 shrink-0 bg-white rounded-2xl p-2.5 pb-4 border border-[#F2E2D6] shadow-[0_10px_28px_rgba(74,35,30,0.08)] transition-transform duration-300 hover:scale-[1.03] hover:rotate-0 {{ $idx % 2 === 0 ? '-rotate-1' : 'rotate-1' }}">
                                <div class="aspect-[4/4.3] rounded-xl overflow-hidden bg-[#FFF8F3]">
                                    <img src="{{ $card['src'] }}"
                                         onerror="this.onerror=null;this.src='{{ $card['fallback'] }}';"
                                         alt="{{ $card['caption'] }}"
                                         loading="lazy"
                                         class="w-full h-full object-cover">
                                </div>
                                <div class="mt-3 px-1 flex items-center justify-between gap-2">
                                    <span class="text-xs font-bold text-[#4A231E] truncate">{{ $card['caption'] }}</span>
                                    <svg class="w-4 h-4 text-[#F27B29] shrink-0" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                </div>
                            </div>
                        @endforeach
                    @endfor
                </div>
            </div>
        </div>

    </div>
</section>
