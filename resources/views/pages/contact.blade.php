@extends('layouts.app')

@section('content')
@php
    $siteName   = $siteSettings['site_name'] ?? 'Amaira Pet Shop';
    $phoneRaw   = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw      = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl     = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $displayTel = $phoneRaw ? ('+91 ' . substr($phoneRaw, -10, 5) . ' ' . substr($phoneRaw, -5)) : '+91 98765 43210';
    $email      = $siteContact->contact_email ?: ($siteContact->email ?? 'info@amairapet.com');
    $address    = $siteContact->address ?? 'New Delhi, India';
    $hours      = $siteContact->working_hours ?? 'Tue – Sun: 10:00 AM – 8:30 PM';
    $mapEmbed   = !empty($siteContact->map)
        ? $siteContact->map
        : 'https://www.google.com/maps?q=New+Delhi+India&output=embed';

    $inquiryAction = \Illuminate\Support\Facades\Route::has('inquiry.store')
        ? route('inquiry.store')
        : url('/inquiry');

    $contactSchema = [
        '@context' => 'https://schema.org',
        '@type'    => 'ContactPage',
        'name'     => 'Contact ' . $siteName,
        'url'      => url()->current(),
        'mainEntity' => [
            '@type'       => 'PetStore',
            'name'        => $siteName,
            'telephone'   => '+91-' . substr($phoneRaw, -10),
            'email'       => $email,
            'address'     => [
                '@type'          => 'PostalAddress',
                'streetAddress'  => $address,
                'addressCountry' => 'IN',
            ],
            'openingHours' => $hours,
        ],
    ];
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode($contactSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

{{-- =========================================================
     1. WARM CONTACT HERO + 4 INSTANT ACTION CARDS
========================================================== --}}
<section class="relative overflow-hidden bg-gradient-to-br from-[#FFF8F3] via-[#FFFDFB] to-[#FCEEE3] pt-10 pb-16 lg:pt-16 lg:pb-24 border-b border-[#F2E2D6]">
    <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 w-96 h-96 rounded-full bg-[#F27B29]/12 blur-3xl"></div>

    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto">
            <nav aria-label="Breadcrumb" class="inline-flex items-center gap-2 text-xs font-bold text-[#8C685D] bg-white/85 px-4 py-1.5 rounded-full border border-[#F2E2D6] mb-5">
                <a href="{{ url('/') }}" class="hover:text-[#F27B29]">Home</a>
                <span>/</span>
                <span class="text-[#A84B36]">Contact Us</span>
            </nav>

            <h1 class="text-3xl sm:text-5xl font-extrabold text-[#4A231E] leading-[1.12]">
                Let’s Find Your Family’s <span class="text-[#F27B29]">Perfect Puppy</span>
            </h1>
            <p class="mt-4 text-base sm:text-lg text-[#6B443B] leading-relaxed">
                Visit {{ $siteName }} in person, request a live WhatsApp video call, or ask anything about breeds, vaccinations, and pricing—we respond quickly and honestly.
            </p>
        </div>

        {{-- 4 Quick Contact Cards --}}
        <div class="mt-12 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 amaira-reveal">
            {{-- Call --}}
            <a href="tel:+91{{ substr($phoneRaw, -10) }}"
               class="group rounded-3xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF0E4] text-[#F27B29] group-hover:bg-[#F27B29] group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                </div>
                <p class="mt-4 text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">Call Directly</p>
                <p class="mt-1 text-base font-extrabold text-[#4A231E]">{{ $displayTel }}</p>
                <p class="mt-1 text-xs text-[#6B443B]">Instant breed &amp; price guidance</p>
            </a>

            {{-- WhatsApp --}}
            <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . '! I want to book a live video call / inquire about puppies.') }}"
               target="_blank" rel="noopener noreferrer"
               class="group rounded-3xl bg-white border border-[#F2E2D6] hover:border-[#25D366] p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all">
                <div class="w-12 h-12 rounded-2xl bg-[#EBF9F0] text-[#1D8F4E] group-hover:bg-[#25D366] group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M20.52 3.48A11.82 11.82 0 0012.06 0C5.49 0 .14 5.35.14 11.92c0 2.1.55 4.15 1.59 5.96L0 24l6.29-1.65a11.86 11.86 0 005.77 1.47h.01c6.57 0 11.92-5.35 11.92-11.92 0-3.18-1.24-6.18-3.47-8.42z"/></svg>
                </div>
                <p class="mt-4 text-xs font-extrabold uppercase tracking-wider text-[#1D8F4E]">WhatsApp Video Call</p>
                <p class="mt-1 text-base font-extrabold text-[#4A231E]">Live Puppy Preview</p>
                <p class="mt-1 text-xs text-[#6B443B]">Usually replies within 10 mins</p>
            </a>

            {{-- Email --}}
            <a href="mailto:{{ $email }}"
               class="group rounded-3xl bg-white border border-[#F2E2D6] hover:border-[#F27B29] p-6 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF0E4] text-[#A84B36] group-hover:bg-[#A84B36] group-hover:text-white flex items-center justify-center transition-colors">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                </div>
                <p class="mt-4 text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">Email Us</p>
                <p class="mt-1 text-sm font-extrabold text-[#4A231E] break-all">{{ $email }}</p>
                <p class="mt-1 text-xs text-[#6B443B]">For detailed queries &amp; records</p>
            </a>

            {{-- Store Timings --}}
            <div class="rounded-3xl bg-white border border-[#F2E2D6] p-6 shadow-sm">
                <div class="w-12 h-12 rounded-2xl bg-[#FFF0E4] text-[#4A231E] flex items-center justify-center">
                    <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                </div>
                <p class="mt-4 text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">Visiting Hours</p>
                <p class="mt-1 text-sm font-extrabold text-[#4A231E]">{{ $hours }}</p>
                <p class="mt-1 text-xs text-[#6B443B]">Walk-ins &amp; scheduled visits welcome</p>
            </div>
        </div>
    </div>
</section>

{{-- =========================================================
     2. FULL INQUIRY FORM + STORE VISIT DETAILS & MAP
========================================================== --}}
<section id="contact-form" class="py-20 lg:py-24 bg-[#FFFDFB]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

            {{-- Left: Detailed Inquiry & Visit Booking Form --}}
            <div class="lg:col-span-7 amaira-reveal">
                <div class="rounded-[2rem] bg-white border border-[#F2E2D6] shadow-[0_20px_55px_rgba(74,35,30,0.08)] p-6 sm:p-9 lg:p-10">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                        Book Visit or Request Photos
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#4A231E]">
                        Send Us Your Puppy Preference
                    </h2>
                    <p class="mt-2 text-sm text-[#6B443B]">
                        Share what you are looking for and our team will call or WhatsApp you with live puppy videos, vaccination details, and upfront pricing.
                    </p>

                    @if(session('inquiry_success'))
                        <div class="mt-5 p-4 rounded-2xl bg-[#EBF9F0] border border-[#BFEAD0] text-sm font-semibold text-[#17693B]">
                            {{ session('inquiry_success') }}
                        </div>
                    @endif
                    @if(session('inquiry_error'))
                        <div class="mt-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-sm font-semibold text-red-700">
                            {{ session('inquiry_error') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="mt-5 p-4 rounded-2xl bg-red-50 border border-red-200 text-xs font-semibold text-red-700 space-y-1">
                            @foreach($errors->all() as $err)
                                <p>• {{ $err }}</p>
                            @endforeach
                        </div>
                    @endif

                    <form action="{{ $inquiryAction }}" method="POST" class="mt-6 space-y-4">
                        @csrf
                        <input type="hidden" name="redirect_anchor" value="contact-form">

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cName" class="block text-xs font-bold text-[#4A231E] mb-1.5">Full Name *</label>
                                <input type="text" id="cName" name="name" value="{{ old('name') }}" required
                                       placeholder="e.g. Rahul Sharma"
                                       class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                            </div>
                            <div>
                                <label for="cPhone" class="block text-xs font-bold text-[#4A231E] mb-1.5">Phone / WhatsApp Number *</label>
                                <input type="tel" id="cPhone" name="phone" value="{{ old('phone') }}" required
                                       placeholder="10-digit mobile number"
                                       class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cEmail" class="block text-xs font-bold text-[#4A231E] mb-1.5">Email Address (Optional)</label>
                                <input type="email" id="cEmail" name="email" value="{{ old('email') }}"
                                       placeholder="you@example.com"
                                       class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                            </div>
                            <div>
                                <label for="cCity" class="block text-xs font-bold text-[#4A231E] mb-1.5">Your City / Area</label>
                                <input type="text" id="cCity" name="city" value="{{ old('city') }}"
                                       placeholder="e.g. South Delhi, Noida, Gurgaon"
                                       class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="cBreed" class="block text-xs font-bold text-[#4A231E] mb-1.5">Preferred Breed</label>
                                <select id="cBreed" name="breed"
                                        class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                                    <option value="">Not decided — guide me</option>
                                    @if(!empty($breedOptions))
                                        @foreach($breedOptions as $bName)
                                            <option value="{{ $bName }}" {{ old('breed') === $bName ? 'selected' : '' }}>{{ $bName }}</option>
                                        @endforeach
                                    @else
                                        @foreach(['Golden Retriever', 'Shih Tzu', 'Toy Poodle', 'Labrador', 'Beagle', 'Siberian Husky', 'German Shepherd', 'Pomeranian'] as $bName)
                                            <option value="{{ $bName }}" {{ old('breed') === $bName ? 'selected' : '' }}>{{ $bName }}</option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div>
                                <label for="cVisitType" class="block text-xs font-bold text-[#4A231E] mb-1.5">How Would You Like to Connect?</label>
                                <select id="cVisitType" name="visit_type"
                                        class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                                    <option value="WhatsApp Live Video Call">WhatsApp Live Video Call</option>
                                    <option value="In-Store Visit">In-Store Visit</option>
                                    <option value="Phone Callback & Pricing">Phone Callback &amp; Pricing</option>
                                    <option value="Breed Selection Guidance">First-Time Breed Guidance</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label for="cMsg" class="block text-xs font-bold text-[#4A231E] mb-1.5">Message / Specific Requirement</label>
                            <textarea id="cMsg" name="message" rows="4"
                                      placeholder="Share preferred gender, budget range, preferred visit day, or any questions..."
                                      class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full py-4 px-6 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-sm sm:text-base font-extrabold shadow-[0_12px_28px_rgba(242,123,41,0.3)] hover:-translate-y-0.5 transition-all cursor-pointer">
                            Submit Inquiry &amp; Request Callback →
                        </button>
                    </form>
                </div>
            </div>

            {{-- Right: Store Address Card + What to Expect When Visiting + Google Map --}}
            <div class="lg:col-span-5 space-y-6 amaira-reveal" style="transition-delay: 100ms;">
                <div class="rounded-3xl bg-[#4A231E] text-white p-7 shadow-xl space-y-4">
                    <span class="inline-block px-3 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-[11px] font-extrabold uppercase tracking-wider">
                        Store Location
                    </span>
                    <h3 class="text-xl font-extrabold">Visit {{ $siteName }} in Person</h3>
                    <p class="text-sm text-[#F0DCD0] leading-relaxed">{{ $address }}</p>
                    <div class="pt-3 border-t border-white/15 space-y-2.5 text-xs text-[#FFD3B0]">
                        <p class="font-bold text-white">What happens during your visit?</p>
                        <p>✓ Meet available puppies in a clean, calm setting</p>
                        <p>✓ Check original vet vaccination &amp; deworming cards</p>
                        <p>✓ Get zero-pressure breed &amp; care advice for your home</p>
                    </div>
                </div>

                <div class="rounded-3xl overflow-hidden border border-[#F2E2D6] shadow-md bg-[#FFF8F3] h-[340px]">
                    <iframe src="{{ $mapEmbed }}"
                            title="{{ $siteName }} Google Map"
                            class="w-full h-full border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

        </div>
    </div>
</section>

{{-- =========================================================
     3. REUSE DYNAMIC FAQ SECTION FOR INSTANT OBJECTION HANDLING
========================================================== --}}
@include('partials.home.faq-section')
@endsection
