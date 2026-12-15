@php
    $steps = [
        [
            'num'   => '01',
            'title' => 'Share Your Home & Lifestyle',
            'desc'  => 'Tell us about your flat/house space, family members, and first-time experience so we shortlist breeds that truly fit you.',
            'tag'   => 'Free Consultation',
        ],
        [
            'num'   => '02',
            'title' => 'Meet Live (Store or Video)',
            'desc'  => 'Visit Amaira Pet Shop in person or hop on a live WhatsApp video call to see your puppy playing in real time.',
            'tag'   => '100% Real-Time',
        ],
        [
            'num'   => '03',
            'title' => 'Verify Vet & Vaccine Card',
            'desc'  => 'Review the original vaccination card, deworming dates, parent lineage info, and health certificate before booking.',
            'tag'   => 'Full Transparency',
        ],
        [
            'num'   => '04',
            'title' => 'Welcome Home + Care Kit',
            'desc'  => 'Take your puppy home (or opt for safe delivery) along with an age-wise diet chart and lifetime WhatsApp care support.',
            'tag'   => 'Lifetime Support',
        ],
    ];

    $comparisonRows = [
        ['Original Vaccination & Deworming Card', 'Always Handed Over', 'Often Missing / Verbal'],
        ['Live Video Call Before Any Advance',    'Yes, Instant Live Call', 'Stock Photos Only'],
        ['Honest Weather & Flat Suitability Advice', 'Tailored Guidance', 'Pushes Costly Breeds'],
        ['Transparent Pricing (No Hidden Fees)',  'Clear Upfront Quote', 'Last-Minute Add-Ons'],
        ['Post-Adoption Diet & Potty Training Help', 'Lifetime Support', 'No Reply After Sale'],
        ['Real Verified Pet Parent Reviews',      '4.9★ Verified Proof', 'Hard to Verify'],
    ];
@endphp

<section id="adoption-journey" class="relative py-20 lg:py-28 bg-[#FFF8F3] border-y border-[#F2E2D6] overflow-hidden">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        {{-- Section Header --}}
        <div class="text-center max-w-3xl mx-auto amaira-reveal">
            <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">
                Simple &amp; Stress-Free Process
            </span>
            <h2 class="mt-4 text-3xl sm:text-4xl lg:text-[42px] font-extrabold text-[#4A231E] leading-[1.15]">
                Your Journey to <span class="text-[#F27B29]">Dog Parenthood</span> in 4 Transparent Steps
            </h2>
            <p class="mt-3 text-sm sm:text-base text-[#6B443B]">
                No rush, no guesswork—every step is designed so you feel 100% confident before welcoming your new best friend.
            </p>
        </div>

        {{-- =========================================================
             CONNECTED 4-STAGE JOURNEY CARDS
        ========================================================== --}}
        <div class="relative mt-14">
            {{-- Horizontal Connector Line on Desktop --}}
            <div aria-hidden="true" class="hidden lg:block absolute top-11 left-[12%] right-[12%] h-0.5 bg-gradient-to-r from-[#F27B29]/20 via-[#F27B29] to-[#A84B36]/30"></div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @foreach($steps as $sIdx => $step)
                    <div class="amaira-reveal relative bg-white rounded-3xl border border-[#F2E2D6] p-6 shadow-[0_12px_32px_rgba(74,35,30,0.06)] hover:shadow-[0_18px_42px_rgba(74,35,30,0.11)] hover:-translate-y-1 transition-all duration-300 flex flex-col justify-between"
                         style="transition-delay: {{ $sIdx * 90 }}ms;">
                        <div>
                            <div class="flex items-center justify-between mb-5">
                                <span class="w-12 h-12 rounded-2xl bg-gradient-to-br from-[#F27B29] to-[#A84B36] text-white text-base font-extrabold flex items-center justify-center shadow-[0_8px_20px_rgba(242,123,41,0.3)]">
                                    {{ $step['num'] }}
                                </span>
                                <span class="text-[11px] font-bold px-3 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36]">
                                    {{ $step['tag'] }}
                                </span>
                            </div>
                            <h3 class="text-lg font-extrabold text-[#4A231E] leading-snug">
                                {{ $step['title'] }}
                            </h3>
                            <p class="mt-2.5 text-sm text-[#6B443B] leading-relaxed">
                                {{ $step['desc'] }}
                            </p>
                        </div>
                        <div class="mt-5 pt-3 border-t border-[#F6ECE4] flex items-center gap-1.5 text-xs font-bold text-[#F27B29]">
                            <span>Step {{ $sIdx + 1 }} of 4</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- =========================================================
             GUARANTEE PACK + AMAIRA VS TYPICAL SELLER MATRIX
        ========================================================== --}}
        <div class="mt-16 grid grid-cols-1 lg:grid-cols-12 gap-7 items-stretch">

            {{-- Left: What Comes With Every Puppy --}}
            <div class="lg:col-span-5 amaira-reveal">
                <div class="h-full rounded-[2rem] bg-[#4A231E] text-white p-7 sm:p-8 shadow-[0_22px_50px_rgba(74,35,30,0.18)] flex flex-col justify-between relative overflow-hidden">
                    <div aria-hidden="true" class="absolute -bottom-16 -right-16 w-52 h-52 rounded-full bg-[#F27B29]/25 blur-3xl"></div>

                    <div class="relative">
                        <span class="inline-block px-3.5 py-1 rounded-full bg-white/10 text-[#FFD3B0] text-xs font-bold uppercase tracking-wider">
                            Amaira Welcome Pack
                        </span>
                        <h3 class="mt-3 text-2xl sm:text-3xl font-extrabold text-white leading-snug">
                            What Every Puppy Comes Home With
                        </h3>
                        <p class="mt-2 text-sm text-[#EBD6C9]">
                            Everything a new dog parent needs for a smooth, confident first week.
                        </p>

                        <ul class="mt-6 space-y-3.5">
                            @foreach([
                                'Original Vaccination Booklet with Vet Stamp & Dates',
                                'Complete Deworming History & Next Due Reminder',
                                'Pure Breed Quality & Health Check Assurance',
                                'Custom Age-Wise Feeding & Nutrition Schedule',
                                'First 30-Day Potty & Home Settling Guide',
                                'Direct WhatsApp Care Support from Amaira Team'
                            ] as $perk)
                                <li class="flex items-start gap-3 text-sm text-[#FFF8F3]">
                                    <span class="w-5 h-5 rounded-full bg-[#F27B29] text-white flex items-center justify-center shrink-0 mt-0.5">
                                        <svg class="w-3 h-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                                    </span>
                                    <span>{{ $perk }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div class="relative mt-7 pt-5 border-t border-white/15">
                        <a href="#inquiry-section"
                           class="w-full inline-flex items-center justify-center gap-2 py-3.5 px-6 rounded-full bg-gradient-to-r from-[#F27B29] to-[#A84B36] hover:from-[#ff8a3b] hover:to-[#b8553e] text-white text-sm font-bold shadow-lg transition-all">
                            <span>Request Available Puppy List</span>
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </a>
                    </div>
                </div>
            </div>

            {{-- Right: Clean Comparison Card --}}
            <div class="lg:col-span-7 amaira-reveal" style="transition-delay: 120ms;">
                <div class="h-full rounded-[2rem] bg-white border border-[#F2E2D6] p-6 sm:p-8 shadow-[0_14px_40px_rgba(74,35,30,0.07)] flex flex-col justify-between">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-3 pb-5 border-b border-[#F2E2D6]">
                            <div>
                                <p class="text-xs font-extrabold uppercase tracking-wider text-[#F27B29]">The Amaira Difference</p>
                                <h3 class="text-xl sm:text-2xl font-extrabold text-[#4A231E]">Amaira Pet Shop vs Typical Sellers</h3>
                            </div>
                            <span class="px-3 py-1 rounded-full bg-[#EBF9F0] text-[#1D8F4E] text-xs font-bold">
                                Zero Compromise on Health
                            </span>
                        </div>

                        <div class="mt-4 overflow-x-auto">
                            <table class="w-full text-left border-collapse">
                                <thead>
                                    <tr class="text-[11px] uppercase tracking-wider text-[#8C685D] border-b border-[#F5EAE1]">
                                        <th class="py-3 pr-3 font-bold">What Matters Most</th>
                                        <th class="py-3 px-3 font-extrabold text-[#4A231E] bg-[#FFF8F3] rounded-t-xl">Amaira Pet Shop</th>
                                        <th class="py-3 pl-3 font-bold">Typical Sellers</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-[#F6ECE4] text-xs sm:text-sm">
                                    @foreach($comparisonRows as $row)
                                        <tr>
                                            <td class="py-3.5 pr-3 font-semibold text-[#4A231E]">{{ $row[0] }}</td>
                                            <td class="py-3.5 px-3 bg-[#FFF8F3] font-bold text-[#1D8F4E]">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 shrink-0 text-[#25D366]" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                                                    <span>{{ $row[1] }}</span>
                                                </span>
                                            </td>
                                            <td class="py-3.5 pl-3 text-[#8C685D]">
                                                <span class="inline-flex items-center gap-1.5">
                                                    <svg class="w-4 h-4 shrink-0 text-[#D97C6C]" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/></svg>
                                                    <span>{{ $row[2] }}</span>
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <p class="mt-5 pt-4 border-t border-[#F5EAE1] text-xs text-[#6B443B]">
                        Tip for first-time dog parents: Always insist on seeing the puppy live and verifying vaccination dates before paying any token amount.
                    </p>
                </div>
            </div>

        </div>
    </div>
</section>
