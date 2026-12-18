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

    $checkpoints = [
        ['01', 'Eyes, Ears & Coat Inspection', 'Clear bright eyes, odor-free clean ears, glossy healthy coat aur zero ticks/skin irritation verify kiya jata hai.'],
        ['02', 'Active Appetite & Energy Test', 'Handover se pehle puppy ki feeding habit, playfulness aur healthy stool consistency daily monitor ki jati hai.'],
        ['03', 'Age-Wise Deworming Complete', '2nd, 4th, 6th aur 8th week ke standard veterinary protocol ke hisaab se deworming dates card par mention hoti hain.'],
        ['04', 'Core Puppy Vaccination Started', 'Parvo, Distemper & 7-in-1 / 9-in-1 schedule vet sticker aur signature ke saath original booklet mein milta hai.'],
        ['05', 'Pure Breed & Lineage Honesty', 'Coat texture, bone structure aur expected adult size ke baare mein 100% honest briefing di jati hai.'],
        ['06', 'Safe Transition Diet Chart', 'Naye ghar mein stomach upset avoid karne ke liye exact starter kibble brand, meal timings aur portion chart diya jata hai.'],
    ];

    $vaccineSchedule = [
        ['4 – 6 Weeks',  'Deworming + Puppy DP (Starter Shield)', 'Protects against early Parvovirus & Canine Distemper exposure', 'Done / Verified'],
        ['6 – 8 Weeks',  'First 7-in-1 / DHPPiL Combination',     'Core immunity against 7 major viral & bacterial infections',   'Vet Booklet Signed'],
        ['10 – 12 Weeks','Booster 7-in-1 / 9-in-1 + Anti-Rabies', 'Strengthens long-term antibodies + Rabies protection',         'Reminder Shared'],
        ['14 – 16 Weeks','Final Puppy Booster + Kennel Cough',    'Completes full puppyhood immunization before outdoor walks',   'Vet Guided'],
        ['Annual',       'Yearly 9-in-1 + Anti-Rabies Booster',   'Lifetime annual shield + quarterly deworming routine',         'Lifetime Support'],
    ];

    $deliverables = [
        'Original Vet-Stamped Vaccination Booklet with Batch Stickers',
        'Complete Deworming History & Next Due Date Calendar',
        'Breed-Specific Starter Feeding & Hydration Guide',
        'Delhi NCR Summer Heat & Winter Sweater Care Checklist',
        '7-Day Home Settling & Potty Training Starter Tips',
        'Direct WhatsApp Helpline with Amaira Pet Care Specialists',
    ];
@endphp

{{-- =========================================================
     1. HERO BANNER + TRUST PROMISE BADGE
========================================================== --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-16 lg:pt-16 lg:pb-24 border-b border-[#F2E2D6]">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -left-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-6">
            <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
            <span>/</span>
            <a href="{{ url('/about-us') }}" class="hover:text-[#F27B29]">About Us</a>
            <span>/</span>
            <span class="text-[#A84B36]">Health &amp; Vaccination Promise</span>
        </nav>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-center">
            <div class="lg:col-span-7 space-y-5">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#EBF9F0] border border-[#C6ECD4] text-[#1D8F4E] text-xs font-extrabold uppercase tracking-wider">
                    <span class="w-2 h-2 rounded-full bg-[#25D366]"></span>
                    100% Vet-Verified Standard
                </span>
                <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-[1.12]">
                    Our Health &amp; <span class="text-[#F27B29]">Vaccination Promise</span> for Every Puppy
                </h1>
                <p class="text-base sm:text-lg text-[#6B443B] leading-relaxed max-w-2xl">
                    At {{ $siteName }}, a puppy’s health comes before everything else. We never ask you to trust verbal claims—we show you the live puppy, vet-stamped vaccination booklet, and deworming schedule before you make any decision.
                </p>
                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . '! Please share sample vaccination records and available healthy puppies.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] text-white text-sm font-bold shadow-lg transition-all">
                        <span>Verify Health Records on WhatsApp</span>
                    </a>
                    <a href="{{ $breedsHref }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white border-2 border-[#E7CFC0] hover:border-[#F27B29] text-[#4A231E] text-sm font-bold transition-colors">
                        <span>Explore Healthy Puppies</span>
                    </a>
                </div>
            </div>

            {{-- Right Shield Summary Card --}}
            <div class="lg:col-span-5">
                <div class="rounded-[2rem] bg-[#4A231E] text-white p-7 sm:p-8 shadow-2xl relative overflow-hidden">
                    <div aria-hidden="true" class="absolute -top-16 -right-16 w-48 h-48 rounded-full bg-[#F27B29]/25 blur-3xl"></div>
                    <div class="relative space-y-5">
                        <div class="w-14 h-14 rounded-2xl bg-gradient-to-br from-[#F27B29] to-[#A84B36] flex items-center justify-center shadow-lg">
                            <svg class="w-7 h-7 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <h2 class="text-2xl font-extrabold">Zero-Risk Transparency Guarantee</h2>
                        <ul class="space-y-3 text-sm text-[#F6E6DC]">
                            <li class="flex items-center gap-2.5"><span class="w-2 h-2 rounded-full bg-[#25D366]"></span> 6-Point Physical &amp; Vet Pre-Check</li>
                            <li class="flex items-center gap-2.5"><span class="w-2 h-2 rounded-full bg-[#F27B29]"></span> Original Vaccine Stickers &amp; Vet Sign</li>
                            <li class="flex items-center gap-2.5"><span class="w-2 h-2 rounded-full bg-[#FFD3B0]"></span> Live Store / WhatsApp Video Inspection</li>
                            <li class="flex items-center gap-2.5"><span class="w-2 h-2 rounded-full bg-[#25D366]"></span> Post-Adoption Vet &amp; Diet Guidance</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     2. 6-POINT PRE-HANDOVER HEALTH CHECKLIST
========================================================== --}}
<section class="py-20 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto amaira-reveal">
            <span class="inline-block px-4 py-1.5 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                Pre-Handover Protocol
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E]">
                Our 6-Point Puppy Health Verification
            </h2>
            <p class="mt-3 text-sm sm:text-base text-[#6B443B]">
                Har puppy ko aapke ghar bhejne se pehle in 6 essential medical &amp; hygiene checkpoints se pass hona zaroori hai.
            </p>
        </div>

        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($checkpoints as $idx => $cp)
                <div class="amaira-reveal rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6 sm:p-7 hover:border-[#F27B29]/70 hover:shadow-lg transition-all" style="transition-delay: {{ ($idx % 3) * 70 }}ms;">
                    <div class="flex items-center justify-between mb-4">
                        <span class="px-3 py-1 rounded-xl bg-white border border-[#F2E2D6] text-xs font-extrabold text-[#F27B29]">CHECK {{ $cp[0] }}</span>
                        <svg class="w-5 h-5 text-[#25D366]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                    </div>
                    <h3 class="text-lg font-extrabold text-[#4A231E]">{{ $cp[1] }}</h3>
                    <p class="mt-2 text-sm text-[#6B443B] leading-relaxed">{{ $cp[2] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- =========================================================
     3. STANDARD PUPPY VACCINATION & DEWORMING SCHEDULE TABLE
========================================================== --}}
<section class="py-20 lg:py-24 bg-[#FFF8F3] border-y border-[#F2E2D6]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="max-w-3xl mb-10 amaira-reveal">
            <span class="inline-block px-3.5 py-1 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">
                Immunization Roadmap
            </span>
            <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E]">
                Complete Puppy Vaccination Schedule (India)
            </h2>
            <p class="mt-2 text-sm sm:text-base text-[#6B443B]">
                Har naye pet parent ko samajhne ke liye ki puppy ki immunity kaise step-by-step build hoti hai.
            </p>
        </div>

        <div class="rounded-[2rem] bg-white border border-[#F2E2D6] shadow-sm overflow-hidden amaira-reveal">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#4A231E] text-[#FFD3B0] text-xs uppercase tracking-wider">
                            <th class="py-4 px-6 font-extrabold">Puppy Age</th>
                            <th class="py-4 px-6 font-extrabold">Vaccine / Care Step</th>
                            <th class="py-4 px-6 font-extrabold">Why It Matters</th>
                            <th class="py-4 px-6 font-extrabold">Amaira Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F5EAE1] text-sm">
                        @foreach($vaccineSchedule as $row)
                            <tr class="hover:bg-[#FFFDFB] transition-colors">
                                <td class="py-4 px-6 font-extrabold text-[#F27B29] whitespace-nowrap">{{ $row[0] }}</td>
                                <td class="py-4 px-6 font-bold text-[#4A231E]">{{ $row[1] }}</td>
                                <td class="py-4 px-6 text-[#6B443B]">{{ $row[2] }}</td>
                                <td class="py-4 px-6 whitespace-nowrap">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-[#EBF9F0] text-[#1D8F4E] text-xs font-bold">
                                        <span class="w-1.5 h-1.5 rounded-full bg-[#25D366]"></span>
                                        {{ $row[3] }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        {{-- What You Receive Box --}}
        <div class="mt-10 rounded-[2rem] bg-white border border-[#F2E2D6] p-7 sm:p-9 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center amaira-reveal">
            <div class="lg:col-span-5">
                <span class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">Handover Checklist</span>
                <h3 class="mt-2 text-2xl sm:text-3xl font-extrabold text-[#4A231E]">What Goes Home In Your Puppy Folder</h3>
                <p class="mt-2 text-sm text-[#6B443B] leading-relaxed">
                    Aapko sirf ek cute puppy nahi, balki unki healthy upbringing ke liye poora documented starter kit milta hai.
                </p>
            </div>
            <div class="lg:col-span-7 grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                @foreach($deliverables as $item)
                    <div class="flex items-start gap-3 p-3.5 rounded-2xl bg-[#FFF8F3] border border-[#F2E2D6]">
                        <span class="w-5 h-5 rounded-full bg-[#F27B29] text-white flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <span class="text-xs sm:text-sm font-semibold text-[#4A231E]">{{ $item }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     4. DYNAMIC CERTIFICATES & DOCUMENTS (Shown automatically if files exist in DB/disk)
========================================================== --}}
@php
    $validCerts = collect($certificates ?? [])->filter(fn ($c) => MediaService::existsOnDisk($c->image ?? null, 'certificates'));
@endphp
@if($validCerts->isNotEmpty())
<section class="py-16 lg:py-20 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-2xl mx-auto mb-10 amaira-reveal">
            <span class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">Verified Credentials</span>
            <h2 class="mt-2 text-2xl sm:text-3xl font-extrabold text-[#4A231E]">Our Registrations &amp; Care Certificates</h2>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-5 amaira-reveal">
            @foreach($validCerts as $cert)
                <div class="rounded-2xl bg-white border border-[#F2E2D6] p-3 shadow-sm">
                    <img src="{{ MediaService::url($cert->image, 'certificates') }}" alt="{{ $cert->title ?: 'Amaira Certificate' }}"
                         loading="lazy" class="w-full aspect-[4/3] object-cover rounded-xl">
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- =========================================================
     5. REUSE DYNAMIC FAQ SECTION + CTA
========================================================== --}}
@include('partials.home.faq-section')

<section class="py-16 bg-[#FFFDFB]">
    <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 text-center amaira-reveal">
        <div class="rounded-[2rem] bg-gradient-to-r from-[#F27B29] to-[#A84B36] p-8 sm:p-11 text-white shadow-xl">
            <h2 class="text-2xl sm:text-3xl font-extrabold">Want to Inspect Vaccination Cards Before Visiting?</h2>
            <p class="mt-2 text-sm sm:text-base text-white/90 max-w-xl mx-auto">
                Message us on WhatsApp and our specialist will share live videos and health details of currently available puppies.
            </p>
            <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
                <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', please share available puppies with vaccination details.') }}"
                   target="_blank" rel="noopener noreferrer"
                   class="px-6 py-3.5 rounded-full bg-white text-[#4A231E] font-extrabold text-sm shadow-md hover:bg-[#FFF8F3] transition-colors">
                    Chat on WhatsApp
                </a>
                <a href="{{ $contactHref }}"
                   class="px-6 py-3.5 rounded-full bg-[#4A231E] text-white font-extrabold text-sm shadow-md hover:bg-[#351815] transition-colors">
                    Book Store Visit
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
