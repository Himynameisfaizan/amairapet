@extends('admin.layouts.app')

@section('title', 'SEO & Schema')
@section('page_title', 'Centralized SEO & JSON-LD Schema Manager')

@section('content')
    <div class="max-w-5xl space-y-5">
        @foreach ($pages as $page)
            <div x-data="{ open: {{ $loop->first ? 'true' : 'false' }} }"
                 class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
                <button type="button" @click="open = !open"
                        class="w-full flex items-center justify-between px-6 py-4 text-left hover:bg-slate-50/80 cursor-pointer">
                    <div>
                        <p class="text-sm font-bold text-slate-900">{{ $page->page_name }}</p>
                        <p class="text-[11px] font-mono text-slate-400">Route: {{ $page->route_name ?: $page->page_url }}</p>
                    </div>
                    <svg class="h-5 w-5 text-slate-400 transition-transform" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
                    </svg>
                </button>

                <form x-show="open" x-cloak x-transition method="POST" action="{{ route('admin.seo.update', $page) }}" enctype="multipart/form-data"
                      class="border-t border-slate-100 p-6 space-y-4">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Page Name</label>
                            <input type="text" name="page_name" value="{{ $page->page_name }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Laravel Route Name</label>
                            <input type="text" name="route_name" value="{{ $page->route_name }}" placeholder="home / about / breeds.index" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 font-mono text-xs">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">URL Path</label>
                            <input type="text" name="page_url" value="{{ $page->page_url }}" required class="w-full rounded-xl border border-slate-200 px-3.5 py-2 font-mono text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Meta Title</label>
                        <input type="text" name="meta_title" value="{{ $page->meta_title }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Meta Description</label>
                        <textarea name="meta_desc" rows="2" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">{{ $page->meta_desc }}</textarea>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Meta Keywords</label>
                        <input type="text" name="meta_key" value="{{ $page->meta_key }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Canonical URL (Optional)</label>
                            <input type="url" name="canonical_url" value="{{ $page->canonical_url }}" placeholder="https://www.domain.com/..." class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-sm">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Robots Directive</label>
                            <input type="text" name="robots" value="{{ $page->robots ?? 'index, follow' }}" class="w-full rounded-xl border border-slate-200 px-3.5 py-2 font-mono text-xs">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">JSON-LD Schema (Valid JSON)</label>
                        <textarea name="schema_markup" rows="4" class="w-full rounded-xl border border-slate-200 bg-slate-950 text-emerald-300 font-mono text-xs px-3.5 py-2.5">{{ $page->schema_markup }}</textarea>
                    </div>

                    <div class="flex justify-end">
                        <button type="submit" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-5 py-2 text-xs font-bold text-white cursor-pointer">
                            Save {{ $page->page_name }} SEO
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
@endsection
