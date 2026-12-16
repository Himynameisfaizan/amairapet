@extends('admin.layouts.app')

@section('title', 'FAQs')
@section('page_title', 'FAQ Manager (Auto FAQ Schema Ready)')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex flex-wrap gap-2">
                @foreach (['' => 'All', 'general' => 'General', 'home' => 'Home Page', 'about' => 'About', 'pricing' => 'Pricing', 'care' => 'Care'] as $val => $lbl)
                    <a href="{{ route('admin.faqs.index', $val ? ['category' => $val] : []) }}"
                       class="rounded-xl px-3.5 py-1.5 text-xs font-semibold transition-colors {{ $category === $val ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">
                        {{ $lbl }}
                    </a>
                @endforeach
            </div>

            <a href="{{ route('admin.faqs.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm shrink-0">
                + Add FAQ
            </a>
        </div>

        <div class="divide-y divide-slate-100">
            @forelse ($faqs as $faq)
                <div class="p-5 flex flex-col sm:flex-row sm:items-start justify-between gap-4 hover:bg-slate-50/70 transition-colors">
                    <div class="min-w-0 flex-1">
                        <div class="flex items-center gap-2 mb-1">
                            <span class="rounded-md bg-indigo-50 px-2 py-0.5 text-[10px] font-bold uppercase text-indigo-700">{{ $faq->category }}</span>
                            <span class="rounded-md px-2 py-0.5 text-[10px] font-semibold {{ $faq->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                                {{ $faq->status ? 'Active' : 'Hidden' }}
                            </span>
                            <span class="text-[11px] font-mono text-slate-400">Order #{{ $faq->display_order }}</span>
                        </div>
                        <p class="text-sm font-bold text-slate-900">{{ $faq->question }}</p>
                        <p class="mt-1 text-xs text-slate-600 line-clamp-2">{{ strip_tags($faq->answer) }}</p>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <a href="{{ route('admin.faqs.edit', $faq) }}"
                           class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">Edit</a>
                        <form method="POST" action="{{ route('admin.faqs.destroy', $faq) }}" class="js-confirm-delete">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">Delete</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="p-12 text-center text-sm text-slate-500">No FAQs added yet. Click "+ Add FAQ" to create one.</div>
            @endforelse
        </div>

        <div class="px-6 py-4 border-t border-slate-100">{{ $faqs->links() }}</div>
    </div>
@endsection
