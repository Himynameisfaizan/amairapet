@php
    $phoneRaw  = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9999558041'));
    $wpRaw     = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl    = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $aboutHref = \Illuminate\Support\Facades\Route::has('about') ? route('about') : url('/about-us');

    $cleanBrand = fn (?string $text) => $text
        ? str_ireplace(['Kyra Pet Shop', 'Kyra', 'Kisan Trading Co.'], ['Amaira Pet Shop', 'Amaira', 'Amaira Pet Shop'], $text)
        : '';

    $storyHeading = $cleanBrand($aboutUs->title ?? '') ?: 'Raising Healthy Puppies With Love, Honesty & Complete Transparency.';
    $storyBody    = trim(strip_tags($cleanBrand($aboutUs->content ?? '')))
        ?: 'Bringing a puppy home is not a quick purchase—it is welcoming a new family member for the next 12 to 15 years. At Amaira Pet Shop, every puppy is raised in a hygienic, affectionate environment with timely vaccinations, clear vet records, and genuine post-adoption support.';

    $photoMain = !empty($aboutUs->image1)
        ? asset(ltrim($aboutUs->image1, '/'))
        : 'https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=900&q=85';

    $photoTop = !empty($aboutUs->image2)
        ? asset(ltrim($aboutUs->image2, '/'))
        : 'https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=600&q=80';

    $photoBottom = !empty($aboutUs->image3)
        ? asset(ltrim($aboutUs->image3, '/'))
        : 'https://images.unsplash.com/photo-1537151608828-ea2b11777ee8?auto=format&fit=crop&w=600&q=80';
@endphp

<section id="why-amaira" class="relative py-20 lg:py-28 bg-[#FFFDFB] overflow-hidden">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-14 items-center">

            {{-- LEFT: WARM EDITORIAL ARCH COLLAGE --}}
            <div class="lg:col-span-6 amaira-reveal">
                <div class="relative max-w-lg mx-auto lg:max-w-none">

                    {{-- Soft Organic Backdrop Shape --}}
                    <div aria-hidden="true" class="absolute -inset-4 rounded-[3rem] bg-gradient-to-tr from-[#FFF0E4] via-[#FCEEE3] to-transparent -rotate-2"></div>

                    <div class="relative grid grid-cols-12 gap-4 items-end">
                        {{-- Tall Arch Main Portrait --}}
                        <div class="col-span-7">
                            <div class="rounded-t-[9rem] rounded-b-[2rem] overflow-hidden border-4 border-white shadow-[0_24px_55px_rgba(74,35,30,0.16)] aspect-[3/4] bg-[#FFF0E4]">
                                <img src="{{ $photoMain }}"
                                     onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1548199973-03cce0bbc87b?auto=format&fit=crop&w=900&q=85';"
                                     alt="Healthy pure breed puppies at Amaira Pet Shop"
                                     loading="lazy"
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                            </div>
                        </div>

                        {{-- Right Stacked Secondary Tiles --}}
                        <div class="col-span-5 space-y-4">
                            <div class="rounded-3xl overflow-hidden border-4 border-white shadow-[0_16px_38px_rgba(74,35,30,0.13)] aspect-square bg-[#FFF0E4]">
                                <img src="{{ $photoTop }}"
                                     onerror="this.onerror=null;this.src='https://images.unsplash.com/photo-1583511655857-d19b40a7a54e?auto=format&fit=crop&w=600&q=80';"
                                     alt="Playful puppy care at Amaira Pet Shop"
                                     loading="lazy"
                                     class="w-full h-full object-cover hover:scale-105 transition-transform duration-700">
                            </div>

                            {{-- Warm Espresso Heritage Pill Card --}}
                            <div class="rounded-3xl bg-[#4A231E] text-white p-5 shadow-xl relative overflow-hidden">
                                <div aria-hidden="true" class="absolute -right-6 -bottom-6 w-20 h-20 rounded-full bg-[#F27B29]/30 blur-xl"></div>
                                <p class="text-3xl font-extrabold text-[#F27B29] leading-none">100%</p>
                                <p class="mt-1.5 text-xs font-bold text-white leading-snug">Ethical &amp; Hygienic Puppy Care</p>
                                <p class="mt-1 text-[11px] text-[#FFD3B0]">Vet-examined before handover</p>
                            </div>
                        </div>
                    </div>

                    {{-- Floating Bottom-Left Care Badge --}}
                    <div class="mt-4 sm:mt-0 sm:absolute sm:-bottom-5 sm:left-6 bg-white rounded-2xl px-4 py-3 border border-[#F2E2D6] shadow-[0_14px_35px_rgba(74,35,30,0.12)] inline-flex items-center gap-3 amaira-float-slow">
                        <div class="w-10 h-10 rounded-xl bg-gradient-to-br from-[#F27B29] to-[#A84B36] text-white flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-xs font-extrabold text-[#4A231E]">Be A Dog Parent</p>
                            <p class="text-[11px] text-[#6B443B]">First-time owner guidance included</p>
                        </div>
                    </div>
                </div>
            </div>

            {{-- RIGHT: EDITORIAL STORY + CARE PILLARS + FOUNDER NOTE --}}
            <div class="lg:col-span-6 space-y-6 amaira-reveal" style="transition-delay: 100ms;">
                <div>
                    <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-[#FFF0E4] text-[#A84B36] text-xs font-extrabold uppercase tracking-wider">
                        About Amaira Pet Shop
                    </span>
                    <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E] leading-[1.16]">
                        {{ $storyHeading }}
                    </h2>
                    <p class="mt-4 text-sm sm:text-base text-[#6B443B] leading-relaxed">
                        {{ $storyBody }}
                    </p>
                </div>

                {{-- 3 Clean Care Commitments --}}
                <div class="space-y-3.5 pt-1">
                    <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-[#FFF8F3] border border-[#F2E2D6]">
                        <span class="w-8 h-8 rounded-xl bg-[#F27B29]/15 text-[#F27B29] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.6"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-[#4A231E]">Complete Health &amp; Deworming Transparency</h3>
                            <p class="text-xs text-[#6B443B] mt-0.5">Har puppy ka vaccination record, deworming dates aur veterinary checkup details aapko handover se pehle dikhaye jaate hain.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-[#FFF8F3] border border-[#F2E2D6]">
                        <span class="w-8 h-8 rounded-xl bg-[#A84B36]/15 text-[#A84B36] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.6"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-[#4A231E]">Climate &amp; Apartment-Smart Breed Advice</h3>
                            <p class="text-xs text-[#6B443B] mt-0.5">Hum sirf puppy sell nahi karte—aapke home space, kids aur Indian weather ke hisaab se best breed suggest karte hain.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3.5 p-4 rounded-2xl bg-[#FFF8F3] border border-[#F2E2D6]">
                        <span class="w-8 h-8 rounded-xl bg-[#4A231E]/10 text-[#4A231E] flex items-center justify-center shrink-0 mt-0.5">
                            <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.6"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/></svg>
                        </span>
                        <div>
                            <h3 class="text-sm font-extrabold text-[#4A231E]">Safe Pan-India &amp; Delhi NCR Handover</h3>
                            <p class="text-xs text-[#6B443B] mt-0.5">Store pickup ya stress-free doorstep delivery—dono mein starter diet plan aur WhatsApp vet/care assistance free milti hai.</p>
                        </div>
                    </div>
                </div>

                {{-- Warm Editorial Promise Quote Box --}}
                <blockquote class="relative rounded-2xl bg-gradient-to-r from-[#FFF0E4] to-[#FFF8F3] border-l-4 border-[#F27B29] p-5">
                    <p class="text-sm font-semibold italic text-[#4A231E] leading-relaxed">
                        "Our promise is simple: every puppy leaves Amaira Pet Shop healthy, active, and loved—and every pet parent stays backed by our team whenever they need advice."
                    </p>
                    <footer class="mt-2.5 flex items-center justify-between gap-3">
                        <span class="text-xs font-extrabold text-[#A84B36]">— Team Amaira Pet Shop</span>
                        <span class="text-[11px] font-bold px-2.5 py-0.5 rounded-full bg-white text-[#4A231E] border border-[#F2E2D6]">Verified Care Standard</span>
                    </footer>
                </blockquote>

                {{-- Action Buttons --}}
                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <a href="{{ $aboutHref }}"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-[#4A231E] hover:bg-[#A84B36] text-white text-sm font-bold shadow-md transition-all">
                        <span>Read Our Full Story</span>
                        <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.3"><path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                    </a>
                    <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi Amaira Pet Shop! I would love to talk to a breed advisor.') }}"
                       target="_blank" rel="noopener noreferrer"
                       class="inline-flex items-center gap-2 px-6 py-3.5 rounded-full bg-white border-2 border-[#E7CFC0] hover:border-[#F27B29] text-[#4A231E] hover:text-[#F27B29] text-sm font-bold transition-colors">
                        <span>Talk to Breed Advisor</span>
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>
