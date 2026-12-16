@extends('admin.layouts.app')

@php
    $singular = config('cms.labels.catalog_singular', 'Breed');
    $plural = config('cms.labels.catalog_plural', 'Breeds');
@endphp

@section('title', $plural)
@section('page_title', $plural . ' Catalog Manager')

@section('content')
    <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
        <div class="p-5 border-b border-slate-100 flex flex-col lg:flex-row lg:items-center justify-between gap-4">
            <form method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search {{ strtolower($singular) }} name or slug..."
                       class="w-full sm:w-56 rounded-xl border border-slate-200 px-3.5 py-2 text-xs focus:border-indigo-500 focus:outline-none">
                <select name="category_id" class="rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-indigo-500 focus:outline-none">
                    <option value="">All Categories</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" @selected((string) $categoryId === (string) $cat->id)>{{ $cat->categories }}</option>
                    @endforeach
                </select>
                <select name="status" class="rounded-xl border border-slate-200 px-3 py-2 text-xs focus:border-indigo-500 focus:outline-none">
                    <option value="">All Status</option>
                    <option value="1" @selected($status === '1')>Active</option>
                    <option value="0" @selected($status === '0')>Hidden</option>
                </select>
                <button type="submit" class="rounded-xl bg-slate-100 hover:bg-slate-200 px-4 py-2 text-xs font-semibold text-slate-700 cursor-pointer">Filter</button>
            </form>

            <a href="{{ route('admin.products.create') }}"
               class="inline-flex items-center justify-center rounded-xl bg-indigo-600 hover:bg-indigo-700 px-4 py-2.5 text-xs font-bold text-white shadow-sm shrink-0">
                + Add {{ $singular }}
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50/80 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-3">{{ $singular }}</th>
                        <th class="px-6 py-3">Category</th>
                        <th class="px-6 py-3">Price / Stock</th>
                        <th class="px-6 py-3">Status</th>
                        <th class="px-6 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($products as $product)
                        <tr class="hover:bg-slate-50/70 transition-colors">
                            <td class="px-6 py-3.5">
                                <div class="flex items-center gap-3.5">
                                    @if ($product->image_url)
                                        <img src="{{ $product->image_url }}" alt="{{ $product->pro_name }}" class="h-12 w-12 rounded-xl object-cover border border-slate-200 bg-slate-100 shrink-0">
                                    @endif
                                    <div class="min-w-0 max-w-sm">
                                        <p class="font-semibold text-slate-900 truncate">{{ $product->pro_name }}</p>
                                        <p class="text-[11px] font-mono text-slate-400 truncate">{{ $product->slug_url }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-3.5 text-xs text-slate-600">
                                <span class="rounded-lg bg-slate-100 px-2.5 py-1 font-medium">{{ $product->category?->categories ?? 'Uncategorized' }}</span>
                            </td>
                            <td class="px-6 py-3.5 text-xs whitespace-nowrap">
                                @if ((float) $product->selling_price > 0)
                                    <span class="font-bold text-slate-900">&#8377;{{ number_format((float) $product->selling_price) }}</span>
                                @else
                                    <span class="text-slate-400">On Inquiry</span>
                                @endif
                                <div class="text-[11px] text-slate-400">Stock: {{ (int) $product->stock }}</div>
                            </td>
                            <td class="px-6 py-3.5">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $product->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $product->status ? 'Active' : 'Hidden' }}
                                </span>
                            </td>
                            <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                                <a href="{{ route('admin.products.edit', $product) }}"
                                   class="inline-flex rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700">Edit</a>
                                <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline js-confirm-delete">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">Delete</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">No records found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-slate-100">{{ $products->links() }}</div>
    </div>
@endsection
