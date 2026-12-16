@php
    $admin = auth('admin')->user();
@endphp

<header class="sticky top-0 z-30 h-16 bg-white/95 backdrop-blur border-b border-slate-200 px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
        {{-- Mobile Menu Toggle --}}
        <button @click="sidebarOpen = true" type="button"
                class="lg:hidden rounded-xl p-2 text-slate-600 hover:bg-slate-100">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
            </svg>
        </button>

        {{-- Desktop Collapse Toggle --}}
        <button @click="sidebarCollapsed = !sidebarCollapsed" type="button"
                class="hidden lg:inline-flex rounded-xl p-2 text-slate-500 hover:bg-slate-100 hover:text-slate-800"
                title="Toggle sidebar">
            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h10.5m-10.5 5.25h16.5" />
            </svg>
        </button>

        <h1 class="text-base sm:text-lg font-semibold text-slate-900 truncate">
            @yield('page_title', 'Dashboard')
        </h1>
    </div>

    <div class="flex items-center gap-2 sm:gap-3 shrink-0">
        {{-- Visit Live Site --}}
        <a href="{{ url('/') }}" target="_blank" rel="noopener"
           class="hidden sm:inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50">
            <svg class="h-3.5 w-3.5 text-slate-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" />
            </svg>
            Visit Site
        </a>

        {{-- Quick Cache Clear --}}
        <form method="POST" action="{{ route('admin.system.clear-cache') }}" class="hidden md:block">
            @csrf
            <button type="submit"
                    class="inline-flex items-center gap-1.5 rounded-xl border border-slate-200 bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-slate-50"
                    title="Clear Laravel cache">
                <svg class="h-3.5 w-3.5 text-amber-500" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 13.5l10.5-11.25L12 10.5h8.25L9.75 21.75 12 13.5H3.75z" />
                </svg>
                Clear Cache
            </button>
        </form>

        {{-- Profile Dropdown --}}
        <div class="relative" x-data="{ open: false }">
            <button @click="open = !open" @click.outside="open = false" type="button"
                    class="flex items-center gap-2.5 rounded-xl border border-slate-200 bg-white py-1 pl-1.5 pr-3 hover:bg-slate-50">
                @if ($admin?->avatar_url)
                    <img src="{{ $admin->avatar_url }}" alt="{{ $admin->name }}" class="h-8 w-8 rounded-lg object-cover">
                @else
                    <div class="h-8 w-8 rounded-lg bg-indigo-600 text-white text-xs font-bold flex items-center justify-center">
                        {{ $admin?->initials ?? 'AD' }}
                    </div>
                @endif
                <div class="hidden sm:block text-left leading-tight">
                    <p class="text-xs font-semibold text-slate-800 max-w-[120px] truncate">{{ $admin?->name }}</p>
                    <p class="text-[10px] text-slate-500 uppercase">{{ str_replace('_', ' ', $admin?->role ?? 'admin') }}</p>
                </div>
                <svg class="h-4 w-4 text-slate-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                </svg>
            </button>

            <div x-show="open" x-cloak x-transition
                 class="absolute right-0 mt-2 w-52 rounded-2xl border border-slate-200 bg-white py-1.5 shadow-lg z-50">
                <div class="px-4 py-2 border-b border-slate-100">
                    <p class="text-xs font-semibold text-slate-800 truncate">{{ $admin?->name }}</p>
                    <p class="text-[11px] text-slate-500 truncate">{{ $admin?->email }}</p>
                </div>
                <a href="{{ route('admin.profile.edit') }}"
                   class="block px-4 py-2 text-sm text-slate-700 hover:bg-slate-50">
                    Profile & Security
                </a>
                <form method="POST" action="{{ route('admin.logout') }}">
                    @csrf
                    <button type="submit"
                            class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50">
                        Sign Out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
