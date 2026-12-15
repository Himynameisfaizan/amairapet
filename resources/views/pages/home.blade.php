@extends('layouts.app')

@section('content')
    {{-- 1. Hero Banner + 4-Pillar Floating Trust Bar --}}
    @include('partials.home.hero-banner')

    {{-- 2. Customer Trust Hub + Verified Metrics + Polaroid Happy Families --}}
    @include('partials.home.customer-trust')

    {{-- 3. Signature Filterable Pure Breeds Showcase --}}
    @include('partials.home.featured-breeds')

    {{-- 4. About Amaira Story & Founder Promise --}}
    @include('partials.home.about-story')

    {{-- 5. 4-Step Journey to Dog Parenthood + Amaira vs Typical Sellers --}}
    @include('partials.home.adoption-journey')

    {{-- 6. Google-Verified Style Pet Parent Reviews --}}
    @include('partials.home.google-reviews')

    {{-- 7. Adorable Puppy Moments Bento Gallery + Lightbox --}}
    @include('partials.home.gallery-showcase')

    {{-- 8. Pet Parent Care Guides & Latest Blog Articles --}}
    @include('partials.home.latest-blogs')

    {{-- 9. Interactive Puppy Parent FAQ Accordion --}}
    @include('partials.home.faq-section')

    {{-- 10. Visit Our Store Map + Instant Puppy Inquiry Form --}}
    @include('partials.home.visit-inquiry')
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Lightweight Smooth Scroll-Reveal Animation (IntersectionObserver)
    const revealEls = document.querySelectorAll('.amaira-reveal');
    if ('IntersectionObserver' in window && revealEls.length) {
        const revealObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (entry.isIntersecting) {
                    entry.target.classList.add('is-visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.1, rootMargin: '0px 0px -30px 0px' });

        revealEls.forEach(el => revealObserver.observe(el));
    } else {
        revealEls.forEach(el => el.classList.add('is-visible'));
    }

    // 2. Smooth Count-Up Animation for Customer Trust Metrics
    const counters = document.querySelectorAll('[data-count-to]');
    if ('IntersectionObserver' in window && counters.length) {
        const countObserver = new IntersectionObserver(function (entries, observer) {
            entries.forEach(function (entry) {
                if (!entry.isIntersecting) return;
                const el = entry.target;
                const target = parseInt(el.getAttribute('data-count-to'), 10);
                if (isNaN(target) || target <= 0) return;

                const duration = 1100;
                const startTime = performance.now();

                function tick(now) {
                    const progress = Math.min((now - startTime) / duration, 1);
                    const eased = 1 - Math.pow(1 - progress, 3);
                    el.textContent = Math.floor(eased * target);
                    if (progress < 1) {
                        requestAnimationFrame(tick);
                    } else {
                        el.textContent = target;
                    }
                }
                requestAnimationFrame(tick);
                observer.unobserve(el);
            });
        }, { threshold: 0.35 });

        counters.forEach(c => countObserver.observe(c));
    }
});
</script>
@endpush