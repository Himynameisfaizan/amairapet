@php
    $phoneRaw = preg_replace('/\D+/', '', (string) ($siteContact->phone ?? '9876543210'));
    $wpRaw    = preg_replace('/\D+/', '', (string) ($siteContact->wp_number ?? $phoneRaw));
    $wpIntl   = (strlen($wpRaw) === 10) ? ('91' . $wpRaw) : $wpRaw;
    $siteName = $siteSettings['site_name'] ?? 'Amaira Pet Shop';

    $faqList = [];

    // 1. Load live active FAQs from `faqs` table (added via Admin Panel)
    if (isset($faqs) && $faqs->isNotEmpty()) {
        foreach ($faqs as $f) {
            $qText = trim((string) ($f->question ?? ''));
            $aText = trim((string) ($f->answer ?? ''));
            if ($qText !== '' && $aText !== '') {
                $faqList[] = ['q' => $qText, 'a' => $aText];
            }
        }
    }

    // 2. Fallback defaults ONLY while `faqs` table is empty
    if (empty($faqList)) {
        $faqList = [
            [
                'q' => 'Are all puppies at ' . $siteName . ' vaccinated and vet-checked?',
                'a' => 'Yes, every puppy is thoroughly examined by a licensed veterinarian, dewormed on schedule, and given age-appropriate vaccinations. You receive the original vet-stamped vaccination booklet at the time of handover.',
            ],
            [
                'q' => 'Can I visit the store or see the puppy on live video call before booking?',
                'a' => '100% yes! We strongly encourage families to visit ' . $siteName . ' in person or book an instant WhatsApp video call so you can see the puppy’s activity, coat, and health records live before making any payment.',
            ],
            [
                'q' => 'Which dog breeds are best for apartments and first-time pet parents?',
                'a' => 'Shih Tzu, Toy Poodle, Maltipoo, Bichon Frise, Beagle, Indian Spitz, and Labrador are wonderful choices for first-time dog parents. Share your home size and routine with us and we will suggest the ideal match.',
            ],
            [
                'q' => 'How is puppy pricing decided at ' . $siteName . '?',
                'a' => 'Puppy price depends on breed, bloodline quality, coat/color, age, and KCI registration status. We always give you an upfront, transparent quote with zero hidden charges.',
            ],
            [
                'q' => 'Do you guide us on diet, grooming, and potty training after adoption?',
                'a' => 'Absolutely! Every family gets a customized age-wise feeding chart, summer/winter care instructions, and lifetime WhatsApp support from our team whenever you have a question.',
            ],
            [
                'q' => 'Is safe home delivery available across Delhi NCR and other cities?',
                'a' => 'Yes, we offer comfortable, stress-free doorstep handover across Delhi, Noida, Gurgaon, Ghaziabad, Faridabad, and safe pet-friendly transit to major Indian cities.',
            ],
            [
                'q' => 'Can I reserve a specific breed puppy in advance?',
                'a' => 'Yes, if you are looking for a particular breed, gender, or color, you can share your preference via our inquiry form or WhatsApp. We will notify you with live photos and videos as soon as a healthy litter is ready.',
            ],
        ];
    }

    // Build dynamic FAQPage JSON-LD Schema for rich Google results
    $faqSchema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(fn ($item) => [
            '@type'          => 'Question',
            'name'           => strip_tags($item['q']),
            'acceptedAnswer' => [
                '@type' => 'Answer',
                'text'  => trim(strip_tags($item['a'])),
            ],
        ], $faqList),
    ];
@endphp

@push('head')
<script type="application/ld+json">
{!! json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}
</script>
@endpush

<section id="faq-section" class="relative py-20 lg:py-28 bg-[#FFF8F3] border-t border-[#F2E2D6] overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-start">

            <div class="lg:col-span-4 lg:sticky lg:top-28 amaira-reveal">
                <span class="inline-flex items-center gap-2 px-3.5 py-1 rounded-full bg-white border border-[#F2E2D6] text-xs font-extrabold uppercase tracking-wider text-[#A84B36]">
                    Common Questions
                </span>
                <h2 class="mt-3 text-3xl sm:text-4xl font-extrabold text-[#4A231E] leading-tight">
                    Questions Before You Bring a Puppy Home
                </h2>
                <p class="mt-3 text-sm text-[#6B443B] leading-relaxed">
                    Clear, honest answers to everything pet parents usually ask before visiting {{ $siteName }}.
                </p>

                <div class="mt-6 rounded-3xl bg-white border border-[#F2E2D6] p-6 shadow-[0_12px_30px_rgba(74,35,30,0.06)] space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-11 h-11 rounded-2xl bg-[#FFF0E4] text-[#F27B29] flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2"><path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        </div>
                        <div>
                            <p class="text-sm font-extrabold text-[#4A231E]">Still have a question?</p>
                            <p class="text-xs text-[#6B443B]">Talk directly to our puppy advisor</p>
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-2.5">
                        <a href="tel:+91{{ substr($phoneRaw, -10) }}"
                           class="inline-flex items-center justify-center py-2.5 px-3 rounded-xl bg-[#4A231E] hover:bg-[#A84B36] text-white text-xs font-bold transition-colors">
                            Call Now
                        </a>
                        <a href="https://wa.me/{{ $wpIntl }}?text={{ urlencode('Hi ' . $siteName . ', I have a question about puppies.') }}"
                           target="_blank" rel="noopener noreferrer"
                           class="inline-flex items-center justify-center py-2.5 px-3 rounded-xl bg-[#25D366] hover:bg-[#1fb857] text-white text-xs font-bold transition-colors">
                            WhatsApp
                        </a>
                    </div>
                </div>
            </div>

            <div class="lg:col-span-8 space-y-3.5 amaira-reveal" style="transition-delay: 100ms;">
                @foreach($faqList as $fIdx => $faq)
                    <div class="faq-item rounded-2xl bg-white border border-[#F2E2D6] overflow-hidden transition-all duration-200 {{ $fIdx === 0 ? 'ring-1 ring-[#F27B29]/40 shadow-md' : 'hover:border-[#E7CFC0]' }}">
                        <button type="button"
                                data-faq-toggle
                                aria-expanded="{{ $fIdx === 0 ? 'true' : 'false' }}"
                                class="w-full flex items-center justify-between gap-4 px-5 sm:px-6 py-4.5 text-left cursor-pointer">
                            <span class="text-sm sm:text-base font-extrabold text-[#4A231E]">{{ $faq['q'] }}</span>
                            <span class="faq-icon w-8 h-8 rounded-full bg-[#FFF8F3] border border-[#F2E2D6] text-[#F27B29] flex items-center justify-center shrink-0 transition-transform duration-200 {{ $fIdx === 0 ? 'rotate-45 bg-[#F27B29] text-white border-[#F27B29]' : '' }}">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                            </span>
                        </button>
                        <div class="faq-panel {{ $fIdx === 0 ? '' : 'hidden' }} px-5 sm:px-6 pb-5 pt-0 text-sm text-[#6B443B] leading-relaxed border-t border-[#F8EFE8]">
                            <div class="pt-3.5">{!! nl2br(e(strip_tags($faq['a']))) !!}</div>
                        </div>
                    </div>
                @endforeach
            </div>

        </div>
    </div>
</section>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = document.querySelectorAll('.faq-item');
    items.forEach(item => {
        const btn   = item.querySelector('[data-faq-toggle]');
        const panel = item.querySelector('.faq-panel');
        const icon  = item.querySelector('.faq-icon');
        if (!btn || !panel) return;

        btn.addEventListener('click', () => {
            const willOpen = panel.classList.contains('hidden');
            items.forEach(other => {
                const oPanel = other.querySelector('.faq-panel');
                const oBtn   = other.querySelector('[data-faq-toggle]');
                const oIcon  = other.querySelector('.faq-icon');
                oPanel.classList.add('hidden');
                oBtn.setAttribute('aria-expanded', 'false');
                other.classList.remove('ring-1', 'ring-[#F27B29]/40', 'shadow-md');
                if (oIcon) oIcon.classList.remove('rotate-45', 'bg-[#F27B29]', 'text-white', 'border-[#F27B29]');
            });
            if (willOpen) {
                panel.classList.remove('hidden');
                btn.setAttribute('aria-expanded', 'true');
                item.classList.add('ring-1', 'ring-[#F27B29]/40', 'shadow-md');
                if (icon) icon.classList.add('rotate-45', 'bg-[#F27B29]', 'text-white', 'border-[#F27B29]');
            }
        });
    });
});
</script>
@endpush
