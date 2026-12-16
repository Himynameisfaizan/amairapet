@props([
    'metaTitle' => '',
    'metaDesc' => '',
    'metaKey' => '',
    'schemaMarkup' => '',
])

<div x-data="{
        open: false,
        title: @js(old('meta_title', $metaTitle ?? '')),
        desc: @js(old('meta_desc', $metaDesc ?? ''))
    }" class="rounded-2xl border border-slate-200/90 bg-white shadow-2xs overflow-hidden">
    <button type="button" @click="open = !open"
            class="w-full flex items-center justify-between px-5 py-4 text-left hover:bg-slate-50/80 transition-colors cursor-pointer">
        <div class="flex items-center gap-3">
            <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582" />
                </svg>
            </span>
            <div>
                <h3 class="text-sm font-semibold text-slate-900">SEO Meta Tags &amp; JSON-LD Schema</h3>
                <p class="text-xs text-slate-500">Google search snippet preview, keywords &amp; structured data</p>
            </div>
        </div>
        <svg class="h-5 w-5 text-slate-400 transition-transform duration-200" :class="open ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
            <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5" />
        </svg>
    </button>

    <div x-show="open" x-cloak x-transition class="border-t border-slate-100 p-5 space-y-5">
        {{-- Live Google SERP Preview --}}
        <div class="rounded-xl border border-slate-200 bg-slate-50/70 p-4">
            <p class="text-[10px] font-semibold uppercase tracking-wider text-slate-400 mb-2">Live Google Snippet Preview</p>
            <p class="text-base font-medium text-[#1a0dab] leading-snug truncate" x-text="title || 'Page Meta Title Appears Here'"></p>
            <p class="text-xs text-[#006621] mt-0.5 truncate">{{ url('/') }}/</p>
            <p class="text-xs text-slate-600 mt-1 line-clamp-2" x-text="desc || 'Write a compelling meta description between 120 and 160 characters to improve search click-through rate.'"></p>
        </div>

        <div class="grid grid-cols-1 gap-4">
            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="text-xs font-semibold uppercase tracking-wider text-slate-600">Meta Title</label>
                    <span class="text-[11px] font-mono" :class="title.length > 65 ? 'text-amber-600' : 'text-slate-400'" x-text="title.length + ' / 60 chars'"></span>
                </div>
                <input type="text" name="meta_title" x-model="title"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
            </div>

            <div>
                <div class="flex items-center justify-between mb-1">
                    <label class="text-xs font-semibold uppercase tracking-wider text-slate-600">Meta Description</label>
                    <span class="text-[11px] font-mono" :class="desc.length > 165 ? 'text-amber-600' : 'text-slate-400'" x-text="desc.length + ' / 160 chars'"></span>
                </div>
                <textarea name="meta_desc" rows="3" x-model="desc"
                          class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10"></textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Meta Keywords</label>
                <input type="text" name="meta_key" value="{{ old('meta_key', $metaKey ?? '') }}" placeholder="keyword 1, keyword 2, keyword 3"
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">JSON-LD Schema Markup (Optional — Valid JSON only)</label>
                <textarea name="schema_markup" rows="5" placeholder='{"@context":"https://schema.org","@type":"WebPage"}'
                          class="w-full rounded-xl border border-slate-200 bg-slate-950 text-emerald-300 font-mono text-xs px-3.5 py-3 focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">{{ old('schema_markup', $schemaMarkup ?? '') }}</textarea>
            </div>
        </div>
    </div>
</div>
