@extends('layouts.app')

@section('content')
@php
    use App\Services\MediaService;

    $siteName    = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw    = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw       = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl      = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $breedsHref  = \Illuminate\Support\Facades\Route::has('breeds.index') ? route('breeds.index') : url('/breeds');
    $healthHref  = \Illuminate\Support\Facades\Route::has('health.promise') ? route('health.promise') : url('/health-vaccination-promise');
    $parentsHref = \Illuminate\Support\Facades\Route::has('happy.parents') ? route('happy.parents') : url('/happy-pet-parents');
    $contactHref = \Illuminate\Support\Facades\Route::has('contact') ? route('contact') : url('/contact');

    $cleanBrand = fn (?string $text) => $text
        ? str_ireplace(['Kyra Pet Shop', 'Kyra', 'Kisan Trading Co.'], [$siteName, 'Amaira', $siteName], $text)
        : '';

    $heroTitle = $cleanBrand($aboutUs->title ?? '') ?: 'A Pet Shop Built Around Healthy Puppies & Honest Guidance.';
    $heroLead  = trim(strip_tags($cleanBrand($aboutUs->short_description ?: ($aboutUs->content ?? ''))))
        ?: 'At Amaira Pet Shop, we believe welcoming a dog into your family should feel joyful, transparent, and stress-free. Every puppy is vet-checked, age-vaccinated, and handed over with original health records and lifetime support.';

    $fbImg1 = 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=1000&q=85';
    $fbImg2 = 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=700&q=80';
    $fbImg3 = 'https://images.unsplash.com/photo-1587300003388-59208cc962cb?auto=format&fit=crop&w=700&q=80';

    $img1 = MediaService::url($aboutUs->image1 ?? null, 'about_us', $fbImg1);
    $img2 = MediaService::url($aboutUs->image2 ?? null, 'about_us', $fbImg2);
    $img3 = MediaService::url($aboutUs->image3 ?? null, 'about_us', $fbImg3);

    $coreValues = [
        ['01', 'Health Over Hype', 'Hum kabhi bhi underweight, un-vaccinated, ya stressed puppies handover nahi karte. Har puppy ka vet inspection aur deworming schedule pehle complete hota hai.'],
        ['02', 'Zero Stock-Photo Tricks', 'Jo puppy aap live video call ya store visit par pasand karte ho, wahi exact puppy aapko original vaccination card ke saath milta hai.'],
        ['03', 'Honest Breed Matching', 'Har breed har flat ya Indian weather ke liye ideal nahi hoti. Hum aapki lifestyle, space aur experience sun kar sahi companion recommend karte hain.'],
        ['04', 'Fair & Clear Pricing', 'Pehle din se hi crystal-clear quotation — koi hidden delivery fees, fake paperwork charges, ya last-minute surprises nahi.'],
        ['05', 'Hygienic Early Care', 'Clean sanitized living spaces, age-appropriate starter nutrition, aur early human socialization taaki puppy aapke ghar mein aasani se ghul-mil jaye.'],
        ['06', 'Lifetime Parent Helpline', 'Diet change, booster vaccine dates, potty training, ya summer grooming—adoption ke mahino baad bhi hamari team ek WhatsApp message par available hai.'],
    ];

    $milestones = [
        ['Step 1', 'Ethical Selection', 'Sirf healthy, active aur pure-bloodline litters ko select kiya jata hai with proper parental health verification.'],
        ['Step 2', 'Vet Exam & Deworming', 'Certified veterinarian dwara coat, appetite, temperature aur initial deworming + age vaccination complete hoti hai.'],
        ['Step 3', 'Transparent Live Meet', 'Family store par aakar ya live WhatsApp video par puppy ka nature aur health booklet khud verify karti hai.'],
        ['Step 4', 'Guided Handover', 'Starter feeding chart, care checklist aur lifetime WhatsApp support ke saath aapka naya best friend ghar jata hai.'],
    ];
@endphp

{{-- =========================================================
     1. WARM EDITORIAL HERO + BREADCRUMB
========================================================== --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-16 lg:pt-16 lg:pb-24 border-b border-[#F2E2D6]">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>
    <div aria-hidden="true" class="pointer-events-none absolute bottom-0 -left-24 w-80 h-80 rounded-full bg-[#A84B36]/10 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        {{-- Breadcrumb --}}
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-6">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29] transition-colors">Home</a>
            <span>/</span>
            <span class="text-[#A84B36]">About Us</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
            <div class="lg:col-span-6 space-y-6">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                    Our Story • {{ $siteName }}
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-[1.12] tracking-tight">
                    {{ $heroTitle }}
                </h1>
                <p class="text-base sm:text-lg text-[#6B443B] leading-relaxed">
                    {{ $heroLead }}
                </p>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="{{ $healthHref }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-sm font-bold shadow-[0_10px_25px_rgba(242,123,41,0.3)] transition-all">
                        <span>Our Health &amp; Vaccine Promise</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="{{ $parentsHref }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white border-2 border-[#E7CFC0] hover:border-[#F27B29] text-[#4A231E] hover:text-[#F27B29] text-sm font-bold transition-colors">
                        <span>See Happy Pet Parents</span>
                    </a>
                </div>
            </div>

            {{-- Right 3-Photo Editorial Collage --}}
            <div class="lg:col-span-6">
                <div class="relative grid grid-cols-12 gap-4 items-center">
                    <div class="col-span-7">
                        <div class="rounded-[2rem] overflow-hidden border-4 border-white shadow-[0_24px_55px_rgba(74,35,30,0.16)] aspect-[4/4.6] bg-[#FFF0E4]">
                            <img src="{{ $img1 }}" onerror="this.onerror=null;this.src='{{ $fbImg1 }}';"
                                 alt="{{ $siteName }} Pure Breed Puppies" class="w-full h-full object-cover">
                        </div>
                    </div>
                    <div class="col-span-5 space-y-4">
                        <div class="rounded-3xl overflow-hidden border-4 border-white shadow-lg aspect-square bg-[#FFF0E4]">
                            <img src="{{ $img2 }}" onerror="this.onerror=null;this.src='{{ $fbImg2 }}';"
                                 alt="Happy Puppy Care" class="w-full h-full object-cover">
                        </div>
                        <div class="rounded-3xl overflow-hidden border-4 border-white shadow-lg aspect-[4/3] bg-[#FFF0E4]">
                            <img src="{{ $img3 }}" onerror="this.onerror=null;this.src='{{ $fbImg3 }}';"
                                 alt="Trusted Dog Parent Community" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dynamic Trust Metrics Strip --}}
        <div class="mt-14 grid grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6 amaira-reveal">
            <div class="rounded-3xl bg-white border border-[#F2E2D6] p-6 text-center shadow-sm">
                <p class="text-3xl sm:text-4xl font-extrabold text-[#F27B29]"><span data-count-to="650">650</span>+</p>
                <p class="mt-1 text-xs sm:text-sm font-bold text-[#4A231E]">Happy Dog Families</p>
                <p class="text-[11px] text-[#8C685D] mt-0.5">Across Delhi NCR &amp; India</p>
            </div>
            <div class="rounded-3xl bg-white border border-[#F2E2D6] p-6 text-center shadow-sm">
                <p class="text-3xl sm:text-4xl font-extrabold text-[#A84B36]"><span data-count-to="{{ max(25, $totalBreeds ?? 25) }}">{{ max(25, $totalBreeds ?? 25) }}</span>+</p>
                <p class="mt-1 text-xs sm:text-sm font-bold text-[#4A231E]">Pure Dog Breeds</p>
                <p class="text-[11px] text-[#8C685D] mt-0.5">Toy, Apartment &amp; Guardian</p>
            </div>
            <div class="rounded-3xl bg-white border border-[#F2E2D6] p-6 text-center shadow-sm">
                <p class="text-3xl sm:text-4xl font-extrabold text-[#4A231E]"><span data-count-to="100">100</span>%</p>
                <p class="mt-1 text-xs sm:text-sm font-bold text-[#4A231E]">Vet-Checked Records</p>
                <p class="text-[11px] text-[#8C685D] mt-0.5">Original vaccine booklet</p>
            </div>
            <div class="rounded-3xl bg-white border border-[#F2E2D6] p-6 text-center shadow-sm">
                <p class="text-3xl sm:text-4xl font-extrabold text-[#F27B29]">4.9 ★</p>
                <p class="mt-1 text-xs sm:text-sm font-bold text-[#4A231E]">Google Parent Rating</p>
                <p class="text-[11px] text-[#8C685D] mt-0.5">Verified adoption reviews</p>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     2. MISSION, VISION & DYNAMIC CKEditor CONTENT
========================================================== --}}
<section class="py-20 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-7 amaira-reveal">
            <div class="rounded-[2rem] bg-[#4A231E] text-white p-8 sm:p-10 relative overflow-hidden shadow-xl">
                <div aria-hidden="true" class="absolute -bottom-16 -right-16 w-52 h-52 rounded-full bg-[#F27B29]/25 blur-3xl"></div>
                <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-xs font-extrabold uppercase tracking-wider">Our Mission</span>
                <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold leading-snug">
                    Making Responsible Dog Parenthood Simple, Honest &amp; Joyful.
                </h2>
                <p class="mt-3 text-sm sm:text-base text-[#F0DCD0] leading-relaxed">
                    Bahut se first-time pet parents galat breed selection ya adhoori medical information ki wajah se pareshan ho jaate hain. Hamara mission hai ki har family ko ek healthy, active puppy ke saath-saath sachhi breed guidance aur complete vet transparency mile.
                </p>
            </div>

            <div class="rounded-[2rem] bg-[#FFF8F3] border border-[#F2E2D6] p-8 sm:p-10 relative overflow-hidden shadow-sm">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#FFE9D6] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">Our Vision</span>
                <h2 class="mt-4 text-2xl sm:text-3xl font-extrabold text-[#4A231E] leading-snug">
                    Setting a New Trust Standard for Pet Shops Across India.
                </h2>
                <p class="mt-3 text-sm sm:text-base text-[#6B443B] leading-relaxed">
                    Hum chahte hain ki jab bhi koi family "Be A Dog Parent" soche, toh {{ $siteName }} unke liye trust, hygiene, ethical care aur lifetime companionship ka sabse bharosemand naam ho.
                </p>
            </div>
        </div>

        {{-- Dynamic Rich Content from Admin Panel (`pages` / `about_us` / `about_sections`) --}}
        @if(!empty($aboutUs->content) || (isset($aboutSections) && $aboutSections->isNotEmpty()))
            <div class="mt-14 rounded-[2rem] bg-white border border-[#F2E2D6] p-7 sm:p-10 shadow-sm amaira-reveal">
                <div class="max-w-4xl mx-auto">
                    <span class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">From Our Desk</span>
                    <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-[#4A231E]">Why Families Recommend {{ $siteName }}</h2>
                    <div class="mt-5 space-y-4 text-sm sm:text-base text-[#6B443B] leading-relaxed amaira-prose">
                        {!! $cleanBrand($aboutUs->content ?? '') !!}
                    </div>
                </div>
            </div>
        @endif

        @if(isset($aboutSections) && $aboutSections->isNotEmpty())
            <div class="mt-12 space-y-10">
                @foreach($aboutSections as $sIdx => $sec)
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center rounded-[2rem] bg-[#FFF8F3] border border-[#F2E2D6] p-6 sm:p-8 amaira-reveal">
                        <div class="lg:col-span-5 {{ $sIdx % 2 === 1 ? 'lg:order-2' : '' }}">
                            <div class="rounded-2xl overflow-hidden aspect-[4/3] bg-white border border-[#F2E2D6]">
                                <img src="{{ MediaService::url($sec->image_url ?? null, 'about_us', $fbImg1) }}"
                                     alt="{{ $sec->title }}" loading="lazy" class="w-full h-full object-cover">
                            </div>
                        </div>
                        <div class="lg:col-span-7 space-y-3 {{ $sIdx % 2 === 1 ? 'lg:order-1' : '' }}">
                            @if(!empty($sec->subtitle))
                                <span class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">{{ $sec->subtitle }}</span>
                            @endif
                            <h3 class="text-2xl font-extrabold text-[#4A231E]">{{ $sec->title }}</h3>
                            <div class="text-sm sm:text-base text-[#6B443B] leading-relaxed space-y-3">
                                {!! $cleanBrand($sec->content ?? '') !!}
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif

    </div>
</section>

{{-- =========================================================
     3. 6 CORE TRUST PILLARS
========================================================== --}}
<section id="why-amaira" class="py-20 lg:py-24 bg-[#FFF8F3] border-y border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto amaira-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">
                The Amaira Standard
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E]">
                Six Promises We Keep With <span class="text-[#F27B29]">Every Single Family</span>
            </h2>
            <p class="mt-3 text-sm sm:text-base text-[#6B443B]">
                Trust claims se nahi, transparency aur consistent care se banta hai.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($coreValues as $vIdx => $val)
                <div class="amaira-reveal rounded-3xl bg-white border border-[#F2E2D6] hover:border-[#F27B29]/70 p-7 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300" style="transition-delay: {{ ($vIdx % 3) * 80 }}ms;">
                    <span class="inline-flex items-center justify-center w-11 h-11 rounded-2xl bg-[#FFF0E4] text-[#F27B29] text-sm font-extrabold">
                        {{ $val[0] }}
                    </span>
                    <h3 class="mt-5 text-lg font-extrabold text-[#4A231E]">{{ $val[1] }}</h3>
                    <p class="mt-2.5 text-sm text-[#6B443B] leading-relaxed">{{ $val[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =========================================================
     4. HOW WE CARE FOR EVERY PUPPY (4-STAGE QUALITY FLOW)
========================================================== --}}
<section class="py-20 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-12 amaira-reveal">
            <div class="max-w-2xl">
                <span class="inline-block px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                    Behind The Scenes
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E]">
                    How Every Puppy Is Prepared Before Meeting You
                </h2>
            </div>
            <a href="{{ $healthHref }}" class="inline-flex items-center gap-2 text-sm font-extrabold text-[#A84B36] hover:text-[#F27B29]">
                <span>View Full Vaccination Checklist</span>
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($milestones as $mIdx => $m)
                <div class="amaira-reveal rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6 relative" style="transition-delay: {{ $mIdx * 80 }}ms;">
                    <span class="inline-block px-3 py-1 rounded-full bg-[#4A231E] text-[#FFD3B0] text-xs font-extrabold">{{ $m[0] }}</span>
                    <h3 class="mt-4 text-lg font-extrabold text-[#4A231E]">{{ $m[1] }}</h3>
                    <p class="mt-2 text-sm text-[#6B443B] leading-relaxed">{{ $m[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =========================================================
     5. REUSE DYNAMIC GOOGLE-VERIFIED REVIEWS SECTION
========================================================== --}}
@include('partials.home.google-reviews')

{{-- =========================================================
     6. FINAL WARM CONVERSION STRIP
========================================================== --}}
<section class="py-16 lg:py-20 bg-[#FFF8F3] border-t border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="rounded-[2rem] bg-gradient-to-r from-[#4A231E] via-[#662D24] to-[#A84B36] p-8 sm:p-12 text-white flex flex-col lg:flex-row items-center justify-between gap-7 shadow-2xl amaira-reveal">
            <div class="text-center lg:text-left max-w-2xl">
                <p class="text-xs font-extrabold uppercase tracking-wider text-[#FFD3B0]">Ready to Meet Your Future Best Friend?</p>
                <h2 class="mt-2 text-2xl sm:text-4xl font-extrabold leading-tight">
                    Visit {{ $siteName }} or Schedule a Live Puppy Video Call Today
                </h2>
            </div>
            <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                <a href="{{ $breedsHref }}"
                   class="px-6 py-3.5 rounded-full bg-[#F27B29] hover:bg-[#ff8a3b] text-white text-sm font-extrabold shadow-lg transition-all">
                    Browse Puppies
                </a>
                <a href="{{ $contactHref }}"
                   class="px-6 py-3.5 rounded-full bg-white text-[#4A231E] hover:bg-[#FFF8F3] text-sm font-extrabold shadow-lg transition-all">
                    Book Store Visit
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
