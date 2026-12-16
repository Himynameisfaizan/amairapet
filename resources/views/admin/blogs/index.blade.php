@extends('admin.layouts.app')

@section('title', 'Blogs')
@section('page_title', 'Blog & Articles Manager')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col md:flex-row md:items-center justify-between gap-4">
            <form method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search blog title or slug..."
                       class="w-full sm:w-64 rounded-xl border border-slate-200 px-3.5 py-2 text-xs focus:border-indigo-500 focus:outline-none">
                <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-indigo-500 focus:outline-none">
                    <option value="">All Status</option>
                    <option value="1" @selected($status === '1')>Published</option>
                    <option value="0" @selected($status === '0')>Draft</option>
                </select>
                <button type="submit" class="rounded-xl bg-slate-100 hover:bg-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 cursor-pointer">Filter</button>
            </form>

            <a href="{{ route('admin.blogs.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm">
                + Write New Blog
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Article</th>
                        <th class="px-6 py-3">Author</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3">Date</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($blogs as $blog)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3.5">
                                    @if ($blog->image_url)
                                        <img src="{{ $blog->image_url }}" alt="{{ $blog->title }}" class="h-12 w-16 rounded-xl object-cover border border-slate-200 bg-slate-100 shrink-0">
                                    @endif
                                    <div class="min-w-0 max-w-md">
                                        <p class="font-semibold text-slate-900 truncate">{{ $blog->title }}</p>
                                        <p class="text-[11px] font-mono text-slate-400 truncate">/blog/{{ $blog->slug }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-slate-600 whitespace-nowrap">{{ $blog->author }}</td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $blog->status ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                                    {{ $blog->status ? 'Published' : 'Draft' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-slate-500 whitespace-nowrap">
                                {{ $blog->created_at?->format('d M Y') ?? '—' }}
                            </td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.blogs.edit', $blog->blog_id) }}"
                                   class="inline-flex rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">Edit</a>
                                <form method="POST" action="{{ route('admin.blogs.destroy', $blog->blog_id) }}" class="inline js-confirm-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">No blog posts found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100">{{ $blogs->links() }}</div>
    </div>
@endsection
