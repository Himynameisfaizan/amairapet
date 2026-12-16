@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
    @php
        $admin = auth('admin')->user();
        $catalogSingular = config('cms.labels.catalog_singular', 'Breed');
        $catalogPlural = config('cms.labels.catalog_plural', 'Breeds');
        $hour = now()->hour;
        $greeting = $hour < 12 ? 'Good morning' : ($hour < 17 ? 'Good afternoon' : 'Good evening');
    @endphp

    {{-- Premium Mesh Hero Card --}}
    <div class="relative overflow-hidden rounded-3xl bg-[#0f172a] p-6 sm:p-7 text-white shadow-lg shadow-slate-900/10 mb-7">
        <div class="pointer-events-none absolute -top-24 -right-24 h-72 w-72 rounded-full bg-indigo-500/30 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-violet-500/20 blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <div class="inline-flex items-center gap-2 rounded-full bg-white/10 border border-white/10 px-3 py-1 text-[11px] font-semibold text-indigo-200 backdrop-blur">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-400 animate-pulse"></span>
                    <span>Security Guard Active &bull; {{ now()->format('D, d M Y') }}</span>
                </div>
                <h2 class="mt-3 text-2xl sm:text-3xl font-extrabold tracking-tight">
                    {{ $greeting }}, {{ $admin->name }}
                </h2>
                <p class="mt-1.5 text-sm text-slate-300 max-w-xl">
                    Manage your entire website content, SEO metadata, {{ strtolower($catalogPlural) }}, media gallery, and customer inquiries from one secure workspace.
                </p>
            </div>

            {{-- Quick Create Actions --}}
            <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                <a href="{{ route('admin.products.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-500 hover:bg-indigo-400 px-4 py-2.5 text-xs font-bold text-white shadow-md shadow-indigo-500/25 transition-all hover:-translate-y-0.5">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add {{ $catalogSingular }}
                </a>
                <a href="{{ route('admin.blogs.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur transition-all hover:-translate-y-0.5">
                    Write Blog
                </a>
                <a href="{{ route('admin.gallery.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-white/10 hover:bg-white/20 border border-white/15 px-4 py-2.5 text-xs font-semibold text-white backdrop-blur transition-all hover:-translate-y-0.5">
                    Upload Media
                </a>
            </div>
        </div>
    </div>

    {{-- Animated KPI Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 mb-7">
        {{-- Card 1: Catalog --}}
        <a href="{{ route('admin.products.index') }}"
           class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs hover:shadow-md hover:border-indigo-200 hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total {{ $catalogPlural }}</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['products']) }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-indigo-50 text-indigo-600 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ number_format($stats['categories']) }} categories</span>
                <span class="font-semibold text-emerald-600">{{ number_format($stats['products_active']) }} active</span>
            </div>
        </a>

        {{-- Card 2: Inquiries --}}
        <a href="{{ route('admin.inquiries.index') }}"
           class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs hover:shadow-md hover:border-violet-200 hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Unread Inquiries</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['inquiries_unread']) }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-violet-50 text-violet-600 group-hover:bg-violet-600 group-hover:text-white transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859m-19.5.338V18a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18v-4.162" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ number_format($stats['inquiries_total']) }} total leads</span>
                <span class="font-semibold text-violet-600">Open inbox &rarr;</span>
            </div>
        </a>

        {{-- Card 3: Blogs & FAQs --}}
        <a href="{{ route('admin.blogs.index') }}"
           class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs hover:shadow-md hover:border-emerald-200 hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Published Blogs</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['blogs']) }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-emerald-50 text-emerald-600 group-hover:bg-emerald-600 group-hover:text-white transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7.5h1.5m-1.5 3h1.5m-7.5 3h7.5m-7.5 3h7.5m3-9h3.375c.621 0 1.125.504 1.125 1.125V18a2.25 2.25 0 01-2.25 2.25" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ number_format($stats['faqs']) }} FAQs active</span>
                <span class="font-semibold text-emerald-600">SEO content &rarr;</span>
            </div>
        </a>

        {{-- Card 4: Gallery & Trust --}}
        <a href="{{ route('admin.gallery.index') }}"
           class="group rounded-2xl border border-slate-200/80 bg-white p-5 shadow-2xs hover:shadow-md hover:border-amber-200 hover:-translate-y-0.5 transition-all duration-200">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Gallery Media</p>
                    <p class="mt-2 text-3xl font-extrabold text-slate-900 tracking-tight">{{ number_format($stats['gallery']) }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-amber-50 text-amber-600 group-hover:bg-amber-500 group-hover:text-white transition-colors">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909" />
                    </svg>
                </span>
            </div>
            <div class="mt-3 flex items-center justify-between text-xs">
                <span class="text-slate-500">{{ number_format($stats['testimonials']) }} reviews</span>
                <span class="font-semibold text-amber-600">{{ number_format($stats['banners']) }} banners</span>
            </div>
        </a>
    </div>

    {{-- Analytics Row: Category Chart + Quick Module Launchpad --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6 mb-7">
        <div class="xl:col-span-2 rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
            <div class="flex items-center justify-between mb-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Content &amp; Catalog Distribution</h3>
                    <p class="text-xs text-slate-500">Live overview of your CMS database modules</p>
                </div>
                <span class="rounded-full bg-slate-100 px-3 py-1 text-[11px] font-semibold text-slate-600">Live DB Sync</span>
            </div>
            <div class="h-64">
                <canvas id="cmsOverviewChart"></canvas>
            </div>
        </div>

        {{-- Quick Website Setup Launchpad --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs flex flex-col justify-between">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Quick Management</h3>
                <p class="text-xs text-slate-500 mt-0.5">Direct jump to high-priority website modules</p>

                <div class="mt-4 grid grid-cols-2 gap-2.5">
                    <a href="{{ route('admin.logos.index') }}" class="rounded-xl border border-slate-200/80 p-3 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all">
                        <p class="text-xs font-bold text-slate-800">Logos</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Header &amp; Footer</p>
                    </a>
                    <a href="{{ route('admin.banners.index') }}" class="rounded-xl border border-slate-200/80 p-3 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all">
                        <p class="text-xs font-bold text-slate-800">Hero Banner</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Slides &amp; CTA</p>
                    </a>
                    <a href="{{ route('admin.about.edit') }}" class="rounded-xl border border-slate-200/80 p-3 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all">
                        <p class="text-xs font-bold text-slate-800">About Us</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">CKEditor Page</p>
                    </a>
                    <a href="{{ route('admin.testimonials.index') }}" class="rounded-xl border border-slate-200/80 p-3 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all">
                        <p class="text-xs font-bold text-slate-800">Testimonials</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $stats['testimonials'] }} Reviews</p>
                    </a>
                    <a href="{{ route('admin.faqs.index') }}" class="rounded-xl border border-slate-200/80 p-3 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all">
                        <p class="text-xs font-bold text-slate-800">FAQs</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $stats['faqs'] }} Questions</p>
                    </a>
                    <a href="{{ route('admin.seo.index') }}" class="rounded-xl border border-slate-200/80 p-3 hover:border-indigo-300 hover:bg-indigo-50/40 transition-all">
                        <p class="text-xs font-bold text-slate-800">SEO &amp; Schema</p>
                        <p class="text-[11px] text-slate-500 mt-0.5">Meta &amp; JSON-LD</p>
                    </a>
                </div>
            </div>

            <div class="mt-4 rounded-xl bg-slate-50 border border-slate-200/70 px-3.5 py-2.5 flex items-center justify-between text-[11px] text-slate-600">
                <span>Last IP: <strong class="font-mono text-slate-800">{{ $admin->last_login_ip ?? request()->ip() }}</strong></span>
                <span class="text-emerald-600 font-semibold">Protected</span>
            </div>
        </div>
    </div>

    {{-- Bottom Row: Inquiries + Security Timeline --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        <div class="xl:col-span-2 rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Recent Inquiries</h3>
                    <p class="text-xs text-slate-500">Latest leads submitted from website forms</p>
                </div>
                <a href="{{ route('admin.inquiries.index') }}" class="text-xs font-semibold text-indigo-600 hover:text-indigo-700">
                    View All &rarr;
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Customer</th>
                            <th class="px-6 py-3">Contact</th>
                            <th class="px-6 py-3">Subject</th>
                            <th class="px-6 py-3">Received</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentInquiries as $inquiry)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-3.5 font-semibold text-slate-900 whitespace-nowrap">{{ $inquiry->name ?? '—' }}</td>
                                <td class="px-6 py-3.5 whitespace-nowrap">
                                    <div class="text-xs font-medium text-slate-700">{{ $inquiry->phone ?? '—' }}</div>
                                    <div class="text-[11px] text-slate-400">{{ $inquiry->email ?? '' }}</div>
                                </td>
                                <td class="px-6 py-3.5 text-xs text-slate-600 max-w-xs truncate">{{ $inquiry->subject ?? 'General Inquiry' }}</td>
                                <td class="px-6 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                    {{ isset($inquiry->created_at) ? \Illuminate\Support\Carbon::parse($inquiry->created_at)->diffForHumans() : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center">
                                    <div class="mx-auto h-10 w-10 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mb-2">
                                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 13.5h3.86a2.25 2.25 0 012.012 1.244l.256.512a2.25 2.25 0 002.013 1.244h3.218a2.25 2.25 0 002.013-1.244l.256-.512a2.25 2.25 0 012.013-1.244h3.859" />
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-slate-700">No inquiries yet</p>
                                    <p class="text-xs text-slate-400 mt-0.5">Website form leads will automatically show up here.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Security Audit Log Timeline --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex items-center justify-between">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Security Audit Trail</h3>
                    <p class="text-xs text-slate-500">Real-time admin activity</p>
                </div>
                <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            </div>

            <div class="p-5 space-y-4">
                @forelse ($recentLogs as $log)
                    @php
                        $dotColor = str_contains($log->event, 'failed') || str_contains($log->event, 'deleted') || str_contains($log->event, 'blocked')
                            ? 'bg-rose-500'
                            : (str_contains($log->event, 'login_success') || str_contains($log->event, 'created') ? 'bg-emerald-500' : 'bg-indigo-500');
                    @endphp
                    <div class="flex items-start gap-3">
                        <span class="mt-1.5 h-2.5 w-2.5 shrink-0 rounded-full {{ $dotColor }} ring-4 ring-slate-100"></span>
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-bold text-slate-800 uppercase tracking-wide truncate">
                                    {{ str_replace('_', ' ', $log->event) }}
                                </p>
                                <span class="text-[10px] text-slate-400 whitespace-nowrap">{{ $log->created_at?->diffForHumans() }}</span>
                            </div>
                            <p class="text-[11px] text-slate-500 truncate mt-0.5">
                                {{ $log->admin?->name ?? 'Guest' }} &bull; <span class="font-mono">{{ $log->ip_address }}</span>
                            </p>
                        </div>
                    </div>
                @empty
                    <p class="text-center text-xs text-slate-400 py-8">No activity logged yet.</p>
                @endforelse
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const ctx = document.getElementById('cmsOverviewChart');
            if (!ctx) return;

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: [@js($catalogPlural), 'Categories', 'Gallery', 'Blogs', 'Banners', 'Reviews', 'FAQs'],
                    datasets: [{
                        label: 'Records',
                        data: [
                            {{ (int) $stats['products'] }},
                            {{ (int) $stats['categories'] }},
                            {{ (int) $stats['gallery'] }},
                            {{ (int) $stats['blogs'] }},
                            {{ (int) $stats['banners'] }},
                            {{ (int) $stats['testimonials'] }},
                            {{ (int) $stats['faqs'] }}
                        ],
                        backgroundColor: [
                            'rgba(79, 70, 229, 0.85)',
                            'rgba(124, 58, 237, 0.85)',
                            'rgba(245, 158, 11, 0.85)',
                            'rgba(16, 185, 129, 0.85)',
                            'rgba(14, 165, 233, 0.85)',
                            'rgba(236, 72, 153, 0.85)',
                            'rgba(100, 116, 139, 0.85)'
                        ],
                        borderRadius: 10,
                        borderSkipped: false,
                        maxBarThickness: 42
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: { precision: 0, color: '#64748b', font: { size: 11 } },
                            grid: { color: '#f1f5f9' },
                            border: { display: false }
                        },
                        x: {
                            ticks: { color: '#475569', font: { size: 11, weight: '600' } },
                            grid: { display: false },
                            border: { display: false }
                        }
                    }
                }
            });
        });
    </script>
@endpush
