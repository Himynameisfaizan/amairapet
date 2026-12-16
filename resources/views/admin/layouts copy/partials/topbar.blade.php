@php
    $admin = auth('admin')->user();
    $unreadCount = \Illuminate\Support\Facades\Schema::hasTable('inquiries')
        ? \Illuminate\Support\Facades\DB::table('inquiries')
            ->when(\Illuminate\Support\Facades\Schema::hasColumn('inquiries', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
            ->where(fn ($q) => $q->where('status', 0)->orWhere('status', 'new')->orWhereNull('status'))
            ->count()
        : 0;
@endphp

<header class="sticky top-0 z-30 h-16 bg-white/85 backdrop-blur-md border-b border-slate-200/80 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        {{-- Mobile Sidebar Toggle --}}
        <button @click="sidebarOpen = true" type="button"
                class="lg:hidden rounded-xl p-2 text-slate-600 hover:bg-slate-100 transition-colors cursor-pointer">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        {{-- Desktop Collapse Toggle --}}
        <button @click="sidebarCollapsed = !sidebarCollapsed" type="button"
                class="hidden lg:inline-flex rounded-xl p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-900 transition-colors cursor-pointer"
                title="Collapse sidebar">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h10.5m-10.5 5.25h16.5" />
            </svg>
        </button>

        <div class="min-w-0">
            <h1 class="text-sm sm:text-base font-bold text-slate-900 truncate tracking-tight">
                @yield('page_title', 'Dashboard Overview')
            </h1>
        </div>
    </div>

    <div class="flex items-center gap-2 sm:gap-2.5 shrink-0">
        {{-- Quick Module Jump Search (Desktop) --}}
        <div class="relative hidden xl:block" x-data="{
            q: '',
            open: false,
            links: [
                { name: 'Dashboard', url: @js(route('admin.dashboard')) },
                { name: 'Logos & Branding', url: @js(route('admin.logos.index')) },
                { name: 'Hero & Banners', url: @js(route('admin.banners.index')) },
                { name: 'About Us', url: @js(route('admin.about.edit')) },
                { name: 'Gallery Manager', url: @js(route('admin.gallery.index')) },
                { name: 'Blogs', url: @js(route('admin.blogs.index')) },
                { name: 'Categories', url: @js(route('admin.categories.index')) },
                { name: @js(config('cms.labels.catalog_plural', 'Breeds')), url: @js(route('admin.products.index')) },
                { name: 'Testimonials', url: @js(route('admin.testimonials.index')) },
                { name: 'FAQs', url: @js(route('admin.faqs.index')) },
                { name: 'Inquiries Inbox', url: @js(route('admin.inquiries.index')) },
                { name: 'SEO & Schema', url: @js(route('admin.seo.index')) },
                { name: 'Site Settings', url: @js(route('admin.settings.index')) }
            ],
            get filtered() {
                if (!this.q) return this.links.slice(0, 6);
                return this.links.filter(i => i.name.toLowerCase().includes(this.q.toLowerCase()));
            }
        }">
            <div class="relative">
                <svg class="pointer-events-none absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
                </svg>
                <input type="text" x-model="q" @focus="open = true" @click.outside="open = false"
                       placeholder="Jump to module..."
                       class="w-52 rounded-xl border border-slate-200 bg-slate-50/80 pl-9 pr-3 py-1.5 text-xs text-slate-700 placeholder-slate-400 focus:w-64 focus:bg-white focus:border-indigo-400 focus:outline-none focus:ring-4 focus:ring-indigo-500/10 transition-all">
            </div>
            <div x-show="open" x-cloak x-transition
                 class="absolute right-0 mt-2 w-64 rounded-2xl border border-slate-200 bg-white py-1.5 shadow-xl z-50">
                <template x-for="item in filtered" :key="item.url">
                    <a :href="item.url" class="block px-4 py-2 text-xs font-medium text-slate-700 hover:bg-indigo-50 hover:text-indigo-700" x-text="item.name"></a>
                </template>
                <div x-show="filtered.length === 0" class="px-4 py-2.5 text-xs text-slate-400">No module found</div>
            </div>
        </div>

        {{-- Unread Inquiries Bell --}}
        @if (\Illuminate\Support\Facades\Route::has('admin.inquiries.index'))
            <a href="{{ route('admin.inquiries.index') }}"
               title="Inquiries Inbox"
               class="relative rounded-xl border border-slate-200 bg-white p-2 text-slate-600 hover:bg-slate-50 hover:text-indigo-600 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M14.857 17.082a23.848 23.848 0 005.454-1.31A8.967 8.967 0 0118 9.75v-.7V9A6 6 0 006 9v.75a8.967 8.967 0 01-2.312 6.022c1.733.64 3.56 1.085 5.455 1.31m5.714 0a24.255 24.255 0 01-5.714 0m5.714 0a3 3 0 11-5.714 0" />
                </svg>
                @if ($unreadCount > 0)
                    <span class="absolute -top-1 -right-1 flex h-4 min-w-[16px] items-center justify-center rounded-full bg-rose-500 px-1 text-[9px] font-bold text-white ring-2 ring-white">
                        {{ $unreadCount }}
                    </span>
                @endif
            </a>
        @endif

        {{-- Visit Live Site --}}
        <a href="{{ url('/') }}" target="_blank" rel="noopener"
           class="hidden sm:inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-700 transition-colors">
            <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
            Visit Site
        </a>

        {{-- Clear Cache --}}
        <form method="POST" action="{{ route('admin.system.clear-cache') }}" class="hidden md:block">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:border-amber-200 hover:bg-amber-50/60 hover:text-amber-800 transition-colors cursor-pointer"
                    title="Clear Laravel cache">
                <svg class="h-3.5 w-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
                Clear Cache
            </button>
        </form>

        {{-- Profile Menu --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false" type="button"
                    class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white py-1 pl-1.5 pr-2.5 hover:bg-slate-50 transition-colors cursor-pointer">
                @if ($admin?->avatar_url)
                    <img src="{{ $admin->avatar_url }}" alt="{{ $admin->name }}" class="h-7 w-7 rounded-lg object-cover">
                @else
                    <div class="h-7 w-7 rounded-lg bg-gradient-to-br from-indigo-600 to-violet-600 text-white text-[11px] font-bold flex items-center justify-center shadow-xs">
                        {{ $admin?->initials ?? 'AD' }}
                    </div>
                @endif
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-xs font-bold text-slate-800 max-w-[110px] truncate">{{ $admin?->name }}</p>
                    <p class="text-[10px] font-semibold text-indigo-600 uppercase">{{ str_replace('_', ' ', $admin?->role ?? 'admin') }}</p>
                </div>
                <svg class="h-3.5 w-3.5 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div x-show="open" x-cloak x-transition
                 class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white py-1.5 shadow-xl z-50">
                <div class="px-4 py-2.5 border-b border-slate-100">
                    <p class="text-xs font-bold text-slate-900 truncate">{{ $admin?->name }}</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ $admin?->email }}</p>
                </div>
                <a href="{{ route('admin.profile.edit') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Profile &amp; Password Security
                </a>
                <a href="{{ route('admin.settings.index') }}" class="flex items-center gap-2 px-4 py-2 text-xs font-medium text-slate-700 hover:bg-slate-50">
                    Site Settings
                </a>
                <div class="my-1 border-t border-slate-100"></div>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left px-4 py-2 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
