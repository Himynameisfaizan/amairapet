<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ config('cms.brand_name') }}</title>

    {{-- Uses project Vite Tailwind build when available, else Tailwind CDN fallback --}}
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        :root {
            --cms-primary: {{ config('cms.primary_color', '#4f46e5') }};
            --cms-accent: {{ config('cms.accent_color', '#f59e0b') }};
        }
        [x-cloak] { display: none !important; }
    </style>
    @stack('styles')
</head>
<body class="h-full font-sans antialiased text-slate-800 overflow-x-hidden"
      x-data="{ sidebarOpen: false, sidebarCollapsed: false }">

    <div class="min-h-full flex">
        {{-- Mobile Sidebar Backdrop --}}
        <div x-show="sidebarOpen"
             x-cloak
             x-transition.opacity
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-900/60 backdrop-blur-xs lg:hidden"></div>

        {{-- Responsive Sidebar --}}
        @include('admin.layouts.partials.sidebar')

        {{-- Main Content Wrapper --}}
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-200"
             :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-64'">

            {{-- Sticky Topbar --}}
            @include('admin.layouts.partials.topbar')

            {{-- Page Body --}}
            <main class="flex-1 p-4 sm:p-6 lg:p-8 max-w-full">
                <x-admin.alert />
                @yield('content')
            </main>

            <footer class="border-t border-slate-200 bg-white px-4 sm:px-6 lg:px-8 py-3.5 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} {{ config('cms.brand_name') }}. All rights reserved.</span>
                <span>Secure Admin CMS &bull; Laravel {{ app()->version() }}</span>
            </footer>
        </div>
    </div>

    @stack('scripts')
</body>
</html>
