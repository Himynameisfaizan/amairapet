@extends('admin.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Overview')

@section('content')
    @php
        $admin = auth('admin')->user();
        $catalogPlural = config('cms.labels.catalog_plural', 'Products');
    @endphp

    {{-- Welcome Banner --}}
    <div class="mb-6 rounded-2xl bg-gradient-to-r from-slate-900 via-slate-800 to-indigo-900 p-5 sm:p-6 text-white shadow-sm">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-indigo-300">Security Active &bull; Guard: Admin</p>
                <h2 class="mt-1 text-xl sm:text-2xl font-bold">Welcome back, {{ $admin->name }}</h2>
                <p class="mt-1 text-sm text-slate-300">
                    Last login IP: <span class="font-mono text-white">{{ $admin->last_login_ip ?? request()->ip() }}</span>
                    @if ($admin->last_login_at)
                        &bull; {{ $admin->last_login_at->diffForHumans() }}
                    @endif
                </p>
            </div>
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('admin.profile.edit') }}"
                   class="inline-flex items-center rounded-xl bg-white/10 hover:bg-white/20 px-4 py-2 text-xs font-semibold text-white backdrop-blur transition-colors">
                    Account Security
                </a>
                <a href="{{ url('/') }}" target="_blank" rel="noopener"
                   class="inline-flex items-center rounded-xl bg-indigo-500 hover:bg-indigo-400 px-4 py-2 text-xs font-semibold text-white transition-colors">
                    Open Website
                </a>
            </div>
        </div>
    </div>

    {{-- KPI Cards Grid --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 mb-6">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Total {{ $catalogPlural }}</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($stats['products']) }}</p>
            <p class="mt-1 text-xs text-slate-500">Across {{ number_format($stats['categories']) }} categories</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Unread Inquiries</p>
            <p class="mt-2 text-3xl font-bold text-indigo-600">{{ number_format($stats['inquiries_unread']) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($stats['inquiries_total']) }} total leads received</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Published Blogs</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($stats['blogs']) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($stats['faqs']) }} FAQs configured</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-2xs">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500">Gallery Media</p>
            <p class="mt-2 text-3xl font-bold text-slate-900">{{ number_format($stats['gallery']) }}</p>
            <p class="mt-1 text-xs text-slate-500">{{ number_format($stats['testimonials']) }} customer reviews</p>
        </div>
    </div>

    {{-- Two-Column Activity & Inquiries --}}
    <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
        {{-- Recent Inquiries --}}
        <div class="xl:col-span-2 rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Recent Inquiries</h3>
                <span class="rounded-full bg-indigo-50 px-2.5 py-0.5 text-xs font-semibold text-indigo-700">
                    {{ $stats['inquiries_unread'] }} Unread
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Name</th>
                            <th class="px-5 py-3">Contact</th>
                            <th class="px-5 py-3">Subject</th>
                            <th class="px-5 py-3">Date</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($recentInquiries as $inquiry)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 font-medium text-slate-900 whitespace-nowrap">{{ $inquiry->name ?? '—' }}</td>
                                <td class="px-5 py-3 text-slate-600 whitespace-nowrap">
                                    <div>{{ $inquiry->phone ?? '—' }}</div>
                                    <div class="text-xs text-slate-400">{{ $inquiry->email ?? '' }}</div>
                                </td>
                                <td class="px-5 py-3 text-slate-600 max-w-xs truncate">{{ $inquiry->subject ?? 'General Inquiry' }}</td>
                                <td class="px-5 py-3 text-xs text-slate-500 whitespace-nowrap">
                                    {{ isset($inquiry->created_at) ? \Illuminate\Support\Carbon::parse($inquiry->created_at)->format('d M Y, h:i A') : '—' }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-5 py-8 text-center text-sm text-slate-500">
                                    Abhi koi inquiry record nahi hai.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{-- Security Audit Trail --}}
        <div class="rounded-2xl border border-slate-200 bg-white shadow-2xs overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex items-center justify-between">
                <h3 class="text-sm font-semibold text-slate-900">Security Audit Log</h3>
                <span class="text-xs text-slate-400">Latest 8</span>
            </div>

            <div class="divide-y divide-slate-100">
                @forelse ($recentLogs as $log)
                    <div class="px-5 py-3.5 flex items-start justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-xs font-semibold text-slate-800 uppercase tracking-wide">
                                {{ str_replace('_', ' ', $log->event) }}
                            </p>
                            <p class="text-xs text-slate-500 truncate mt-0.5">
                                {{ $log->admin?->name ?? 'Guest / Unknown' }} &bull; <span class="font-mono">{{ $log->ip_address }}</span>
                            </p>
                        </div>
                        <span class="text-[11px] text-slate-400 whitespace-nowrap">
                            {{ $log->created_at?->diffForHumans() }}
                        </span>
                    </div>
                @empty
                    <div class="px-5 py-8 text-center text-sm text-slate-500">
                        No security events logged yet.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
