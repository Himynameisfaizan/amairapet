@php
    $admin = auth('admin')->user();
    $modules = config('cms.modules', []);
    $catalogPlural = config('cms.labels.catalog_plural', 'Products');
    $brandName = \App\Models\SiteSetting::getValue('site_name', config('cms.brand_name', 'Admin CMS'));
    $unreadInquiries = \Illuminate\Support\Facades\Schema::hasTable('inquiries')
        ? \Illuminate\Support\Facades\DB::table('inquiries')
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('inquiries', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->where(fn ($q) => $q->where('status', 0)->orWhere('status', 'new')->orWhereNull('status'))
            ->count()
        : 0;

    $navGroups = [
        [
            'heading' => 'Overview',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'enabled' => true, 'permission' => null, 'icon' => 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z'],
            ],
        ],
        [
            'heading' => 'Website Content',
            'items' => [
                ['label' => 'Logos & Branding', 'route' => 'admin.logos.index', 'active' => 'admin.logos.*', 'enabled' => $modules['logos'] ?? true, 'permission' => 'manage_logos', 'icon' => 'M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z'],
                ['label' => 'Hero & Banners', 'route' => 'admin.banners.index', 'active' => 'admin.banners.*', 'enabled' => $modules['banners'] ?? true, 'permission' => 'manage_banners', 'icon' => 'M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z'],
                ['label' => 'About Us', 'route' => 'admin.about.edit', 'active' => 'admin.about.*', 'enabled' => $modules['about'] ?? true, 'permission' => 'manage_about', 'icon' => 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z'],
                ['label' => 'Gallery', 'route' => 'admin.gallery.index', 'active' => 'admin.gallery.*', 'enabled' => $modules['gallery'] ?? true, 'permission' => 'manage_gallery', 'icon' => 'M6.827 6.175A2.31 2.31 0 015.186 7.23c-.38.054-.757.112-1.134.175C2.999 7.58 2.25 8.507 2.25 9.574V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9.574c0-1.067-.75-1.994-1.802-2.169a47.865 47.865 0 00-1.134-.175 2.31 2.31 0 01-1.64-1.055l-.822-1.316a2.192 2.192 0 00-1.736-1.039 48.774 48.774 0 00-5.232 0 2.192 2.192 0 00-1.736 1.039l-.821 1.316z'],
                ['label' => 'Blogs', 'route' => 'admin.blogs.index', 'active' => 'admin.blogs.*', 'enabled' => $modules['blogs'] ?? true, 'permission' => 'manage_blogs', 'icon' => 'M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25M16.5 7.5V18a2.25 2.25 0 002.25 2.25M16.5 7.5V4.875c0-.621-.504-1.125-1.125-1.125H4.125C3.504 3.75 3 4.254 3 4.875V18a2.25 2.25 0 002.25 2.25h13.5'],
            ],
        ],
        [
            'heading' => 'Catalog & Trust',
            'items' => [
                ['label' => 'Categories', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'enabled' => $modules['categories'] ?? true, 'permission' => 'manage_categories', 'icon' => 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'],
                ['label' => $catalogPlural, 'route' => 'admin.products.index', 'active' => 'admin.products.*', 'enabled' => $modules['products'] ?? true, 'permission' => 'manage_products', 'icon' => 'M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9'],
                ['label' => 'Testimonials', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*', 'enabled' => $modules['testimonials'] ?? true, 'permission' => 'manage_testimonials', 'icon' => 'M11.48 3.499a.562.562 0 011.04 0l2.125 5.111a.563.563 0 00.475.345l5.518.442c.499.04.701.663.321.988l-4.204 3.602a.563.563 0 00-.182.557l1.285 5.385a.562.562 0 01-.84.61l-4.725-2.885a.563.563 0 00-.586 0L6.982 20.54a.562.562 0 01-.84-.61l1.285-5.386a.562.562 0 00-.182-.557l-4.204-3.602a.563.563 0 01.321-.988l5.518-.442a.563.563 0 00.475-.345L11.48 3.5z'],
                ['label' => 'FAQs', 'route' => 'admin.faqs.index', 'active' => 'admin.faqs.*', 'enabled' => $modules['faqs'] ?? true, 'permission' => 'manage_faqs', 'icon' => 'M9.879 7.519c1.171-1.025 3.071-1.025 4.242 0 1.172 1.025 1.172 2.687 0 3.712-.203.179-.43.326-.67.442-.745.361-1.45.999-1.45 1.827v.75M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-9 5.25h.008v.008H12v-.008z'],
            ],
        ],
        [
            'heading' => 'Leads & Settings',
            'items' => [
                ['label' => 'Inquiries', 'route' => 'admin.inquiries.index', 'active' => 'admin.inquiries.*', 'enabled' => $modules['inquiries'] ?? true, 'permission' => 'manage_inquiries', 'badge' => $unreadInquiries, 'icon' => 'M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162c0-.224-.034-.447-.1-.661L19.24 5.338a2.25 2.25 0 00-2.15-1.588H6.911a2.25 2.25 0 00-2.15 1.588L2.35 13.177a2.25 2.25 0 00-.1.661z'],
                ['label' => 'SEO & Schema', 'route' => 'admin.seo.index', 'active' => 'admin.seo.*', 'enabled' => $modules['seo'] ?? true, 'permission' => 'manage_seo', 'icon' => 'M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582'],
                ['label' => 'Site Settings', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'enabled' => $modules['settings'] ?? true, 'permission' => 'manage_settings', 'icon' => 'M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z'],
                ['label' => 'Profile & Security', 'route' => 'admin.profile.edit', 'active' => 'admin.profile.*', 'enabled' => true, 'permission' => null, 'icon' => 'M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z'],
            ],
        ],
    ];
@endphp

<aside class="fixed inset-y-0 left-0 z-50 flex flex-col bg-[#0b1120] text-slate-300 border-r border-slate-800/80 transition-all duration-300 ease-out"
       :class="[
           sidebarOpen ? 'translate-x-0 w-[268px]' : '-translate-x-full lg:translate-x-0',
           sidebarCollapsed ? 'lg:w-20' : 'lg:w-[268px]'
       ]">

    {{-- Top Ambient Glow --}}
    <div class="pointer-events-none absolute top-0 inset-x-0 h-32 bg-gradient-to-b from-indigo-600/15 to-transparent"></div>

    {{-- Brand Header --}}
    <div class="relative h-16 flex items-center justify-between px-4 border-b border-slate-800/70 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
            <div class="h-9 w-9 rounded-xl bg-gradient-to-br from-indigo-500 to-violet-600 flex items-center justify-center font-extrabold text-xs tracking-wider text-white shadow-lg shadow-indigo-500/25 shrink-0">
                {{ strtoupper(substr($brandName, 0, 2)) }}
            </div>
            <div class="truncate" x-show="!sidebarCollapsed">
                <p class="text-sm font-bold text-white truncate tracking-tight">{{ $brandName }}</p>
                <p class="text-[11px] text-slate-400 flex items-center gap-1.5">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    CMS Console
                </p>
            </div>
        </a>

        <button @click="sidebarOpen = false" type="button" class="lg:hidden rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white cursor-pointer">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Scrollable Navigation --}}
    <nav class="relative flex-1 overflow-y-auto sidebar-scroll px-3 py-5 space-y-6">
        @foreach ($navGroups as $group)
            <div>
                <p class="px-3 mb-2 text-[10px] font-bold uppercase tracking-[0.12em] text-slate-500"
                   x-show="!sidebarCollapsed">
                    {{ $group['heading'] }}
                </p>

                <ul class="space-y-1">
                    @foreach ($group['items'] as $item)
                        @continue(! $item['enabled'])
                        @continue($item['permission'] && ! $admin?->canModule($item['permission']))

                        @php
                            $routeExists = \Illuminate\Support\Facades\Route::has($item['route']);
                            $isActive = $routeExists && request()->routeIs($item['active']);
                        @endphp

                        <li>
                            @if ($routeExists)
                                <a href="{{ route($item['route']) }}"
                                   title="{{ $item['label'] }}"
                                   class="group relative flex items-center justify-between gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium transition-all duration-150 {{ $isActive ? 'bg-gradient-to-r from-indigo-600 to-indigo-500 text-white shadow-md shadow-indigo-600/25' : 'text-slate-400 hover:bg-slate-800/70 hover:text-white' }}">
                                    <span class="flex items-center gap-3 min-w-0">
                                        <svg class="h-[18px] w-[18px] shrink-0 transition-transform duration-150 group-hover:scale-110 {{ $isActive ? 'text-white' : 'text-slate-400 group-hover:text-indigo-400' }}"
                                             fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $item['icon'] }}" />
                                        </svg>
                                        <span class="truncate" x-show="!sidebarCollapsed">{{ $item['label'] }}</span>
                                    </span>

                                    @if (! empty($item['badge']) && $item['badge'] > 0)
                                        <span x-show="!sidebarCollapsed"
                                              class="rounded-full px-2 py-0.5 text-[10px] font-bold {{ $isActive ? 'bg-white/20 text-white' : 'bg-indigo-500/20 text-indigo-300' }}">
                                            {{ $item['badge'] }}
                                        </span>
                                    @endif
                                </a>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>

    {{-- Bottom Sign Out --}}
    <div class="relative p-3 border-t border-slate-800/80 shrink-0">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 rounded-xl bg-slate-800/60 hover:bg-rose-600 border border-slate-700/50 hover:border-rose-500 px-3 py-2.5 text-xs font-semibold text-slate-300 hover:text-white transition-all duration-150 cursor-pointer">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                </svg>
                <span x-show="!sidebarCollapsed">Sign Out</span>
            </button>
        </form>
    </div>
</aside>
