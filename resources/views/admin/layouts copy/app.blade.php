<!DOCTYPE html>
<html lang="en" class="h-full bg-[#f8fafc]">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — {{ \App\Models\SiteSetting::getValue('site_name', config('cms.brand_name')) }}</title>

    {{-- Modern SaaS Typography --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
    @endif

    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <style>
        :root {
            --cms-primary: {{ \App\Models\SiteSetting::getValue('primary_color', config('cms.primary_color', '#4f46e5')) }};
            --cms-accent: {{ \App\Models\SiteSetting::getValue('accent_color', config('cms.accent_color', '#f59e0b')) }};
        }
        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        .font-mono { font-family: 'JetBrains Mono', ui-monospace, monospace; }
        [x-cloak] { display: none !important; }

        /* Sleek dark custom scrollbar for sidebar */
        .sidebar-scroll::-webkit-scrollbar { width: 4px; }
        .sidebar-scroll::-webkit-scrollbar-track { background: transparent; }
        .sidebar-scroll::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.2); border-radius: 9999px; }
        .sidebar-scroll:hover::-webkit-scrollbar-thumb { background: rgba(148, 163, 184, 0.4); }

        /* Smooth page entrance animation */
        @keyframes fadeSlideUp {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }
        .animate-page-in {
            animation: fadeSlideUp 0.35s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
    </style>
    @stack('styles')
</head>
<body class="h-full antialiased text-slate-800 overflow-x-hidden selection:bg-indigo-100 selection:text-indigo-800"
      x-data="{ sidebarOpen: false, sidebarCollapsed: false }">

    <div class="min-h-full flex">
        {{-- Mobile Drawer Backdrop --}}
        <div x-show="sidebarOpen"
             x-cloak
             x-transition.opacity.duration.200ms
             @click="sidebarOpen = false"
             class="fixed inset-0 z-40 bg-slate-950/60 backdrop-blur-xs lg:hidden"></div>

        {{-- Premium Dark Sidebar --}}
        @include('admin.layouts.partials.sidebar')

        {{-- Main Shell --}}
        <div class="flex-1 flex flex-col min-w-0 transition-all duration-300 ease-out"
             :class="sidebarCollapsed ? 'lg:pl-20' : 'lg:pl-[268px]'">

            @include('admin.layouts.partials.topbar')

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 max-w-full animate-page-in">
                <x-admin.alert />
                @yield('content')
            </main>

            <footer class="border-t border-slate-200/70 bg-white/70 backdrop-blur px-4 sm:px-6 lg:px-8 py-4 text-xs text-slate-500 flex flex-col sm:flex-row items-center justify-between gap-2">
                <span>&copy; {{ date('Y') }} <strong class="font-semibold text-slate-700">{{ \App\Models\SiteSetting::getValue('site_name', config('cms.brand_name')) }}</strong>. All rights reserved.</span>
                <span class="flex items-center gap-2">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    <span>Secure Laravel CMS &bull; v{{ app()->version() }}</span>
                </span>
            </footer>
        </div>
    </div>

    {{-- Global SweetAlert2 Delete Confirmation & Auto-Slug Helper --}}
    <script>
        document.addEventListener('submit', function (e) {
            const form = e.target;
            if (!form.classList.contains('js-confirm-delete')) return;
            e.preventDefault();

            Swal.fire({
                title: form.dataset.title || 'Delete this item?',
                text: form.dataset.text || 'Yeh action undo nahi ho sakta.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#e11d48',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'Yes, Delete',
                cancelButtonText: 'Cancel',
                customClass: { popup: 'rounded-2xl' }
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });

        function slugifyText(text) {
            return text.toString().toLowerCase().trim()
                .replace(/[^a-z0-9\s-]/g, '')
                .replace(/\s+/g, '-')
                .replace(/-+/g, '-');
        }
    </script>

    @stack('scripts')
</body>
</html>
