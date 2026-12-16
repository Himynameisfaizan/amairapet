@extends('admin.layouts.app')

@section('title', 'Inquiries')
@section('page_title', 'Customer Inquiries & Leads')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <form method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search name, phone, email..."
                       class="w-full sm:w-64 rounded-xl border border-slate-200 px-3.5 py-2 text-xs focus:border-indigo-500 focus:outline-none">
                <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-indigo-500 focus:outline-none">
                    <option value="">All Status</option>
                    <option value="0" @selected($status === '0')>New</option>
                    <option value="1" @selected($status === '1')>Read</option>
                    <option value="2" @selected($status === '2')>Contacted</option>
                    <option value="3" @selected($status === '3')>Converted</option>
                    <option value="4" @selected($status === '4')>Spam</option>
                </select>
                <button type="submit" class="rounded-xl bg-slate-100 hover:bg-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 cursor-pointer">Filter</button>
            </form>

            <a href="{{ route('admin.inquiries.export') }}"
               class="inline-flex items-center gap-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 px-4 py-2 text-xs font-bold text-white shadow-sm shrink-0">
                Export CSV
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($inquiries as $inquiry)
                <div class="p-5 flex flex-col lg:flex-row lg:items-center justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                    <div class="space-y-1 flex-1 min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <p class="text-sm font-bold text-slate-900">{{ $inquiry->name }}</p>
                            <span class="rounded-full px-2.5 py-0.5 text-[11px] font-semibold ring-1 ring-inset {{ $inquiry->status_color }}">
                                {{ $inquiry->status_label }}
                            </span>
                            <span class="text-[11px] text-slate-400">{{ $inquiry->created_at?->format('d M Y, h:i A') }}</span>
                        </div>
                        <p class="text-xs text-slate-600">
                            <strong>Phone:</strong> {{ $inquiry->phone ?? '—' }} &bull;
                            <strong>Email:</strong> {{ $inquiry->email ?? '—' }}
                        </p>
                        @if ($inquiry->subject)
                            <p class="text-xs font-semibold text-indigo-700">{{ $inquiry->subject }}</p>
                        @endif
                        <p class="text-xs text-slate-600">{{ $inquiry->message }}</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        <form method="POST" action="{{ route('admin.inquiries.status', $inquiry) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PUT')
                            <select name="status" onchange="this.form.submit()" class="rounded-xl border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 focus:border-indigo-500">
                                <option value="0" @selected((int) $inquiry->status === 0)>New</option>
                                <option value="1" @selected((int) $inquiry->status === 1)>Read</option>
                                <option value="2" @selected((int) $inquiry->status === 2)>Contacted</option>
                                <option value="3" @selected((int) $inquiry->status === 3)>Converted</option>
                                <option value="4" @selected((int) $inquiry->status === 4)>Spam</option>
                            </select>
                        </form>

                        <form method="POST" action="{{ route('admin.inquiries.destroy', $inquiry) }}" class="js-confirm-delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-sm text-slate-500">No inquiries found.</div>
            @endforelse
        </div>

        <div class="px-6 py-4 border-t border-slate-100">{{ $inquiries->links() }}</div>
    </div>
@endsection
