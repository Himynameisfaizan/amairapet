<!DOCTYPE html>
<html lang="en-IN" class="scroll-smooth overflow-x-hidden">
<head>
    {{-- Centralized Dynamic SEO: Meta Title, Desc, Keywords, Canonical, OG, JSON-LD Schema --}}
    @include('partials.seo-head')

    {{-- Google Fonts: Outfit (Friendly Premium Headings) + Plus Jakarta Sans (Clean Body) --}}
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

    {{-- Footer placeholder (Next step mein design karenge) --}}
    @hasSection('footer')
        @yield('footer')
    @endif

    {{-- Stacked Page & Partial Scripts --}}
    @stack('scripts')
</body>
</html>
