<!DOCTYPE html>
<html lang="en-IN" class="scroll-smooth overflow-x-hidden">
<head>
    {{-- Centralized Dynamic SEO: Meta Title, Desc, Keywords, Canonical, OG, JSON-LD Schema --}}
    @include('partials.seo-head')

    {{-- Google Fonts: Outfit + Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Laravel Vite Tailwind CSS & JS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#FFFDFB] text-[#4A231E] font-sans antialiased overflow-x-hidden selection:bg-[#F27B29] selection:text-white">

    {{-- Global Site Header --}}
    @include('partials.header')

    {{-- Main Page Content --}}
    <main id="mainContent" class="min-h-[60vh]">
        @yield('content')
    </main>

    {{-- Global Luxury Espresso Footer + Floating Call/WhatsApp --}}
    @include('partials.footer')

    {{-- Global Scroll-Reveal & Counter Engine (Works automatically across Home + All Inner Pages) --}}
    <script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.__amairaAnimInit) return;
        window.__amairaAnimInit = true;

        const revealEls = document.querySelectorAll('.amaira-reveal');
        if ('IntersectionObserver' in window && revealEls.length) {
            const revealObserver = new IntersectionObserver(function (entries, observer) {
                entries.forEach(function (entry) {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.08, rootMargin: '0px 0px -25px 0px' });
            revealEls.forEach(el => revealObserver.observe(el));
        } else {
            revealEls.forEach(el => el.classList.add('is-visible'));
        }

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
                        if (progress < 1) requestAnimationFrame(tick);
                        else el.textContent = target;
                    }
                    requestAnimationFrame(tick);
                    observer.unobserve(el);
                });
            }, { threshold: 0.35 });
            counters.forEach(c => countObserver.observe(c));
        }
    });
    </script>

    @stack('scripts')
</body>
</html>