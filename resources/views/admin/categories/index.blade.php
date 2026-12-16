@extends('admin.layouts.app')

@section('title', 'Categories')
@section('page_title', 'Categories Manager')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <form method="GET" class="flex items-center gap-2 flex-1 max-w-md">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search categories..."
                       class="w-full rounded-xl border border-slate-200 px-3.5 py-2 text-xs focus:border-indigo-500 focus:outline-none">
                <button type="submit" class="rounded-xl bg-slate-100 hover:bg-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 cursor-pointer">Search</button>
            </form>

            <a href="{{ route('admin.categories.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm">
                + Add Category
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Parent</th>
                        <th class="px-6 py-3">Items</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($categories as $category)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3">
                                    @if ($category->image_url)
                                        <img src="{{ $category->image_url }}" alt="{{ $category->categories }}" class="h-10 w-10 rounded-xl object-cover border border-slate-200 bg-slate-100 shrink-0">
                                    @else
                                        <div class="h-10 w-10 rounded-xl bg-indigo-50 text-indigo-600 font-bold text-xs flex items-center justify-center shrink-0">
                                            {{ strtoupper(substr($category->categories, 0, 2)) }}
                                        </div>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-slate-900">{{ $category->categories }}</p>
                                        <p class="text-[11px] font-mono text-slate-400">/category/{{ $category->slug_url }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-slate-600">{{ $category->parent?->categories ?? 'Root' }}</td>
                            <td class="px-6 py-3.5">
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700">{{ $category->products_count }}</span>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $category->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $category->status ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.categories.edit', $category) }}"
                                   class="inline-flex rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" class="inline js-confirm-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">No categories found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100">{{ $categories->links() }}</div>
    </div>
@endsection
