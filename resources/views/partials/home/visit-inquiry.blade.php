@php
    $phoneRaw   = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw      = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl     = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $displayTel = $phoneRaw ? ('+91 ' . substr($phoneRaw, -10, 5) . ' ' . substr($phoneRaw, -5)) : '+91 98765 43210';
    $email      = $siteContact->contact_email ?: ($siteContact->email ?? 'info@amairapetshop.com');
    $address    = $siteContact->address ?? 'New Delhi, India';
    $hours      = $siteContact->working_hours ?? 'Tue – Sun: 10:00 AM – 8:30 PM';
    $mapEmbed   = !empty($siteContact->map)
        ? $siteContact->map
        : 'https://www.google.com/maps?q=New+Delhi+India&output=embed';

    $inquiryAction = \Illuminate\Support\Facades\Route::has('inquiry.store')
        ? route('inquiry.store')
        : url('/inquiry');
@endphp

<section id="inquiry-section" class="relative py-20 lg:py-28 bg-[#FFFDFB] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Warm Pre-Footer Highlight Banner --}}
        <div class="mb-14 rounded-[2rem] bg-gradient-to-r from-[#F27B29] via-[#D9602B] to-[#A84B36] p-7 sm:p-10 text-white shadow-[0_24px_55px_rgba(242,123,41,0.28)] relative overflow-hidden amaira-reveal">
            <div aria-hidden="true" class="absolute -top-20 -right-20 w-72 h-72 rounded-full bg-white/15 blur-3xl"></div>
            <div class="relative flex flex-col lg:flex-row items-center justify-between gap-6 text-center lg:text-left">
                <div class="max-w-2xl">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-white/20 text-xs font-extrabold uppercase tracking-wider">
                        Ready to Be a Dog Parent?
                    </span>
                    <h2 class="mt-3 text-2xl sm:text-3xl lg:text-4xl font-extrabold leading-tight">
                        Meet Your New Best Friend Today at Amaira Pet Shop
                    </h2>
                    <p class="mt-2 text-sm sm:text-base text-white/90">
                        Open {{ $hours }} — visit us in person or message on WhatsApp for live puppy videos &amp; vaccination details.
                    </p>
                </div>
                <div class="flex flex-wrap items-center justify-center gap-3 shrink-0">
                    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi Amaira Pet Shop! I want to see available puppies on WhatsApp.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white text-[#4A231E] hover:bg-[#FFF8F3] text-sm font-extrabold shadow-lg transition-all">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#25D366]"></span>
                        <span>Chat on WhatsApp</span>
                    </a>
                    <a href="tel:+91{{ substr($phoneRaw, -10) }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#4A231E] hover:bg-[#351815] text-white text-sm font-extrabold shadow-lg transition-all">
                        <span>Call {{ $displayTel }}</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Split Grid: Store Visit Map + Instant Inquiry Form --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-stretch">

            {{-- Left: Store Details & Map --}}
            <div class="lg:col-span-5 flex flex-col gap-5 amaira-reveal">
                <div class="rounded-3xl bg-[#FFF8F3] border border-[#F2E2D6] p-6 space-y-4">
                    <h3 class="text-xl font-extrabold text-[#4A231E]">Visit Amaira Pet Shop</h3>
                    <div class="space-y-3 text-sm text-[#6B443B]">
                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-white border border-[#F2E2D6] text-[#F27B29] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-[#4A231E]">Store Address</p>
                                <p class="mt-0.5">{{ $address }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-white border border-[#F2E2D6] text-[#A84B36] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-[#4A231E]">Visiting Hours</p>
                                <p class="mt-0.5">{{ $hours }}</p>
                            </div>
                        </div>

                        <div class="flex items-start gap-3">
                            <span class="w-9 h-9 rounded-xl bg-white border border-[#F2E2D6] text-[#F27B29] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                            </span>
                            <div>
                                <p class="text-xs font-bold text-[#4A231E]">Phone &amp; Email</p>
                                <p class="mt-0.5">{{ $displayTel }} • {{ $email }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex-1 min-h-[260px] rounded-3xl overflow-hidden border border-[#F2E2D6] shadow-sm bg-[#FFF8F3]">
                    <iframe src="{{ $mapEmbed }}"
                            title="Amaira Pet Shop Location Map"
                            class="w-full h-full min-h-[260px] border-0"
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade"></iframe>
                </div>
            </div>

            {{-- Right: Instant Puppy Inquiry Form --}}
            <div class="lg:col-span-7 amaira-reveal" style="transition-delay: 100ms;">
                <div class="h-full rounded-[2rem] bg-white border border-[#F2E2D6] shadow-[0_18px_50px_rgba(74,35,30,0.08)] p-6 sm:p-8 lg:p-10">
                    <span class="inline-block px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                        Quick Callback
                    </span>
                    <h3 class="mt-3 text-2xl sm:text-3xl font-extrabold text-[#4A231E]">
                        Looking for a Specific Puppy Breed?
                    </h3>
                    <p class="mt-2 text-sm text-[#6B443B]">
                        Share your details below—we will send you real photos, live video timings, vaccination details, and transparent pricing within minutes.
                    </p>

                    {{-- Flash Feedback --}}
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
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="inqName" class="block text-xs font-bold text-[#4A231E] mb-1.5">Your Name *</label>
                                <input type="text" id="inqName" name="name" value="{{ old('name') }}" required
                                       placeholder="e.g. Rahul Sharma"
                                       class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] placeholder-[#9B7A70] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                            </div>
                            <div>
                                <label for="inqPhone" class="block text-xs font-bold text-[#4A231E] mb-1.5">Phone / WhatsApp Number *</label>
                                <input type="tel" id="inqPhone" name="phone" value="{{ old('phone') }}" required
                                       placeholder="10-digit mobile number"
                                       class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] placeholder-[#9B7A70] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label for="inqEmail" class="block text-xs font-bold text-[#4A231E] mb-1.5">Email (Optional)</label>
                                <input type="email" id="inqEmail" name="email" value="{{ old('email') }}"
                                       placeholder="you@example.com"
                                       class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] placeholder-[#9B7A70] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                            </div>
                            <div>
                                <label for="inqBreed" class="block text-xs font-bold text-[#4A231E] mb-1.5">Preferred Breed</label>
                                <select id="inqBreed" name="breed"
                                        class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">
                                    <option value="">Not sure yet — suggest best breed</option>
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
                        </div>

                        <div>
                            <label for="inqMessage" class="block text-xs font-bold text-[#4A231E] mb-1.5">Any Specific Preference (Gender, Age, City)</label>
                            <textarea id="inqMessage" name="message" rows="3"
                                      placeholder="Tell us if you prefer Male/Female, apartment-friendly breed, or want to schedule a store visit..."
                                      class="w-full px-4 py-3 rounded-xl bg-[#FFFDFB] border border-[#E7CFC0] text-sm text-[#4A231E] placeholder-[#9B7A70] focus:outline-none focus:border-[#F27B29] focus:ring-2 focus:ring-[#F27B29]/20">{{ old('message') }}</textarea>
                        </div>

                        <button type="submit"
                                class="w-full py-4 px-6 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#e06a1b] hover:to-[#8f3d2b] text-white text-sm sm:text-base font-extrabold shadow-[0_12px_28px_rgba(242,123,41,0.3)] hover:shadow-[0_14px_34px_rgba(168,75,54,0.38)] hover:-translate-y-0.5 transition-all duration-200 cursor-pointer">
                            Send Puppy Inquiry →
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
