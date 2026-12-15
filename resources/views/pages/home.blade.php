@extends('layouts.app')

@section('content')
    {{-- Section 1: Editorial Warm-Luxury Hero Banner + 4-Pillar Trust Bar --}}
    @include('partials.home.hero-banner')

    {{-- Section 2: Customer Trust Hub + Verified Rating + Happy Families Polaroid Wall --}}
    @include('partials.home.customer-trust')

    {{-- Section 3: Signature Filterable Pure Breeds Showcase --}}
    @include('partials.home.featured-breeds')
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
        }, { threshold: 0.12, rootMargin: '0px 0px -40px 0px' });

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
