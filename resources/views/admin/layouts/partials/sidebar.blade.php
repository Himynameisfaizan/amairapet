@php
    $admin = auth('admin')->user();
    $modules = config('cms.modules', []);
    $catalogPlural = config('cms.labels.catalog_plural', 'Products');

    $navGroups = [
        [
            'heading' => 'Overview',
            'items' => [
                ['label' => 'Dashboard', 'route' => 'admin.dashboard', 'active' => 'admin.dashboard', 'enabled' => true, 'permission' => null, 'icon' => 'home'],
            ],
        ],
        [
            'heading' => 'Website Content',
            'items' => [
                ['label' => 'Logos & Branding', 'route' => 'admin.logos.index', 'active' => 'admin.logos.*', 'enabled' => $modules['logos'] ?? true, 'permission' => 'manage_logos', 'icon' => 'sparkles'],
                ['label' => 'Hero & Banners', 'route' => 'admin.banners.index', 'active' => 'admin.banners.*', 'enabled' => $modules['banners'] ?? true, 'permission' => 'manage_banners', 'icon' => 'photo'],
                ['label' => 'About Us', 'route' => 'admin.about.edit', 'active' => 'admin.about.*', 'enabled' => $modules['about'] ?? true, 'permission' => 'manage_about', 'icon' => 'document'],
                ['label' => 'Gallery', 'route' => 'admin.gallery.index', 'active' => 'admin.gallery.*', 'enabled' => $modules['gallery'] ?? true, 'permission' => 'manage_gallery', 'icon' => 'squares'],
                ['label' => 'Blogs', 'route' => 'admin.blogs.index', 'active' => 'admin.blogs.*', 'enabled' => $modules['blogs'] ?? true, 'permission' => 'manage_blogs', 'icon' => 'newspaper'],
            ],
        ],
        [
            'heading' => 'Catalog & Trust',
            'items' => [
                ['label' => 'Categories', 'route' => 'admin.categories.index', 'active' => 'admin.categories.*', 'enabled' => $modules['categories'] ?? true, 'permission' => 'manage_categories', 'icon' => 'folder'],
                ['label' => $catalogPlural, 'route' => 'admin.products.index', 'active' => 'admin.products.*', 'enabled' => $modules['products'] ?? true, 'permission' => 'manage_products', 'icon' => 'cube'],
                ['label' => 'Testimonials', 'route' => 'admin.testimonials.index', 'active' => 'admin.testimonials.*', 'enabled' => $modules['testimonials'] ?? true, 'permission' => 'manage_testimonials', 'icon' => 'star'],
                ['label' => 'FAQs', 'route' => 'admin.faqs.index', 'active' => 'admin.faqs.*', 'enabled' => $modules['faqs'] ?? true, 'permission' => 'manage_faqs', 'icon' => 'question'],
            ],
        ],
        [
            'heading' => 'Leads & System',
            'items' => [
                ['label' => 'Inquiries', 'route' => 'admin.inquiries.index', 'active' => 'admin.inquiries.*', 'enabled' => $modules['inquiries'] ?? true, 'permission' => 'manage_inquiries', 'icon' => 'inbox'],
                ['label' => 'SEO & Schema', 'route' => 'admin.seo.index', 'active' => 'admin.seo.*', 'enabled' => $modules['seo'] ?? true, 'permission' => 'manage_seo', 'icon' => 'globe'],
                ['label' => 'Site Settings', 'route' => 'admin.settings.index', 'active' => 'admin.settings.*', 'enabled' => $modules['settings'] ?? true, 'permission' => 'manage_settings', 'icon' => 'cog'],
                ['label' => 'Profile & Security', 'route' => 'admin.profile.edit', 'active' => 'admin.profile.*', 'enabled' => true, 'permission' => null, 'icon' => 'shield'],
                ['label' => 'Custom Pages', 'route' => 'admin.custom-pages.index', 'active' => 'admin.custom-pages.*', 'enabled' => $modules['custom-pages'] ?? true, 'permission' => 'manage_custom_pages', 'icon' => 'file'],
            ],
        ],

        ];
@endphp

<aside class="fixed inset-y-0 left-0 z-50 flex flex-col bg-slate-900 text-slate-200 transition-all duration-200"
       :class="[
           sidebarOpen ? 'translate-x-0 w-64' : '-translate-x-full lg:translate-x-0',
           sidebarCollapsed ? 'lg:w-20' : 'lg:w-64'
       ]">

    {{-- Brand Header --}}
    <div class="h-16 flex items-center justify-between px-4 border-b border-slate-800 shrink-0">
        <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 min-w-0">
            <div class="h-9 w-9 rounded-xl flex items-center justify-center font-bold text-white shadow-sm shrink-0"
                 style="background-color: var(--cms-primary);">
                {{ strtoupper(substr(config('cms.brand_name', 'CMS'), 0, 2)) }}
            </div>
            <div class="truncate" x-show="!sidebarCollapsed">
                <p class="text-sm font-semibold text-white truncate">{{ config('cms.brand_name') }}</p>
                <p class="text-[11px] text-slate-400">Admin Console</p>
            </div>
        </a>

        <button @click="sidebarOpen = false" type="button" class="lg:hidden rounded-lg p-1.5 text-slate-400 hover:bg-slate-800 hover:text-white">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
        @foreach ($navGroups as $group)
            <div>
                <p class="px-3 mb-2 text-[11px] font-semibold uppercase tracking-wider text-slate-500"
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
                                   class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-colors {{ $isActive ? 'bg-indigo-600 text-white shadow-sm' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                    <span class="h-2 w-2 rounded-full shrink-0 {{ $isActive ? 'bg-white' : 'bg-slate-500' }}"></span>
                                    <span class="truncate" x-show="!sidebarCollapsed">{{ $item['label'] }}</span>
                                </a>
                            @else
                                <span title="{{ $item['label'] }} (Coming in next phase)"
                                      class="flex items-center justify-between gap-2 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-500 cursor-not-allowed">
                                    <span class="flex items-center gap-3 min-w-0">
                                        <span class="h-2 w-2 rounded-full shrink-0 bg-slate-700"></span>
                                        <span class="truncate" x-show="!sidebarCollapsed">{{ $item['label'] }}</span>
                                    </span>
                                    <span x-show="!sidebarCollapsed"
                                          class="rounded-md bg-slate-800 px-1.5 py-0.5 text-[10px] font-semibold text-slate-400">
                                        Next
                                    </span>
                                </span>
                            @endif
                        </li>
                    @endforeach
                </ul>
            </div>
        @endforeach

        <div class="pt-2">
    <a href="https://example.com" target="_blank" rel="noopener"
       class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-[13px] font-medium text-slate-400 hover:bg-slate-800/70 hover:text-white transition-all duration-150">
        <svg class="h-[18px] w-[18px] shrink-0 text-slate-400 group-hover:text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
        </svg>
        <span class="truncate" x-show="!sidebarCollapsed">Custom Link</span>
    </a>
</div>
    </nav>

    {{-- Sidebar Footer --}}
    <div class="p-3 border-t border-slate-800 shrink-0">
        <form method="POST" action="{{ route('admin.logout') }}">
            @csrf
            <button type="submit"
                    class="w-full flex items-center justify-center gap-2 rounded-xl bg-slate-800/80 hover:bg-rose-600 px-3 py-2.5 text-sm font-medium text-slate-200 hover:text-white transition-colors">
                <svg class="h-4 w-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15m3 0l3-3m0 0l-3-3m3 3H9" />
                </svg>
                <span x-show="!sidebarCollapsed">Sign Out</span>
            </button>
        </form>
    </div>
</aside>
