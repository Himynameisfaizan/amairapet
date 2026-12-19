{{-- Note: Agar tumhara admin layout `layouts.admin` hai toh neeche `@extends` update kar dena --}}
@extends('admin.layouts.app')

@section('title', 'Custom SEO & Location Pages')

@section('content')
<div class="p-4 sm:p-6 max-w-7xl mx-auto space-y-6">

    {{-- Header Row --}}
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Custom &amp; Location SEO Pages</h1>
            <p class="text-sm text-slate-500 mt-0.5">
                Create city landing pages &amp; SEO guides. Live hub:
                <a href="{{ url('/locations') }}" target="_blank" class="text-orange-600 font-semibold hover:underline">/locations ↗</a>
            </p>
        </div>
        <a href="{{ route('admin.custom-pages.create') }}"
           class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-semibold shadow-sm transition">
            <span>+ Add Custom Page</span>
        </a>
    </div>

    @if(session('success'))
        <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm font-medium">
            {{ session('success') }}
        </div>
    @endif

    {{-- Search & Filter Bar --}}
    <form method="GET" class="bg-white rounded-2xl border border-slate-200 p-4 flex flex-col sm:flex-row gap-3">
        <input type="text" name="q" value="{{ $search }}" placeholder="Search by page title, slug, or city..."
               class="flex-1 px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
        <select name="status" class="px-4 py-2.5 rounded-xl border border-slate-300 text-sm bg-white focus:outline-none focus:border-orange-500">
            <option value="">All Status</option>
            <option value="1" {{ $status === '1' ? 'selected' : '' }}>Published</option>
            <option value="0" {{ $status === '0' ? 'selected' : '' }}>Draft</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-slate-900 hover:bg-slate-800 text-white text-sm font-semibold cursor-pointer">
            Filter
        </button>
    </form>

    {{-- Pages Table --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-xs overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase tracking-wider text-slate-600">
                    <tr>
                        <th class="py-3.5 px-5 font-semibold">Page</th>
                        <th class="py-3.5 px-5 font-semibold">Live SEO URL</th>
                        <th class="py-3.5 px-5 font-semibold">Status</th>
                        <th class="py-3.5 px-5 font-semibold">Updated</th>
                        <th class="py-3.5 px-5 font-semibold text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pages as $pg)
                        <tr class="hover:bg-slate-50/70">
                            <td class="py-3.5 px-5">
                                <div class="flex items-center gap-3">
                                    @if(!empty($pg->featured_image))
                                        <img src="{{ \App\Services\MediaService::url($pg->featured_image, 'pages') }}"
                                             alt="{{ $pg->page_title }}" class="w-12 h-10 rounded-lg object-cover border border-slate-200 shrink-0">
                                    @else
                                        <div class="w-12 h-10 rounded-lg bg-orange-50 text-orange-600 font-bold text-xs flex items-center justify-center shrink-0">SEO</div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="font-semibold text-slate-900 truncate max-w-xs">{{ $pg->page_title }}</p>
                                        <p class="text-xs text-slate-500 truncate max-w-xs">{{ $pg->breadcrumb_title }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="py-3.5 px-5">
                                <a href="{{ url('/locations/' . $pg->slug_url) }}" target="_blank"
                                   class="text-xs font-mono text-orange-600 hover:underline">
                                    /locations/{{ $pg->slug_url }} ↗
                                </a>
                            </td>
                            <td class="py-3.5 px-5">
                                <form action="{{ route('admin.custom-pages.toggle', $pg) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                            class="px-3 py-1 rounded-full text-xs font-semibold cursor-pointer {{ $pg->status ? 'bg-emerald-100 text-emerald-800' : 'bg-slate-200 text-slate-700' }}">
                                        {{ $pg->status ? 'Published' : 'Draft' }}
                                    </button>
                                </form>
                            </td>
                            <td class="py-3.5 px-5 text-xs text-slate-500">
                                {{ optional($pg->updated_at)->format('d M Y') }}
                            </td>
                            <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.custom-pages.edit', $pg) }}"
                                   class="inline-flex px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-800 text-xs font-semibold">
                                    Edit
                                </a>
                                <form action="{{ route('admin.custom-pages.destroy', $pg) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Delete this custom page?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="inline-flex px-3 py-1.5 rounded-lg bg-red-50 hover:bg-red-100 text-red-700 text-xs font-semibold cursor-pointer">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-slate-500">
                                No custom pages found. Click <strong>+ Add Custom Page</strong> to publish your first SEO location page!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($pages->hasPages())
            <div class="p-4 border-t border-slate-100">{{ $pages->links() }}</div>
        @endif
    </div>
</div>
@endsection
