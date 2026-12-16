@extends('admin.layouts.app')

@section('title', 'Hero & Banners')
@section('page_title', 'Hero Section & Promotional Banners')

@section('content')
    <div class="space-y-8">
        {{-- Section 1: Main Hero Section Editor --}}
        @if ($hero !== null)
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-slate-100 pb-4 mb-5">
                    <div>
                        <span class="inline-flex items-center rounded-full bg-indigo-50 px-2.5 py-0.5 text-[11px] font-bold text-indigo-700">Primary Home Hero</span>
                        <h2 class="mt-1 text-base font-bold text-slate-900">Main Hero Banner Content</h2>
                        <p class="text-xs text-slate-500">Home page ka top title, subtitle, description, CTA button aur background image update karein.</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('admin.banners.hero.update') }}" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Hero Title <span class="text-rose-500">*</span></label>
                            <input type="text" name="title" value="{{ old('title', $hero->title) }}" required
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Subtitle / Eyebrow Badge</label>
                            <input type="text" name="subtitle" value="{{ old('subtitle', $hero->subtitle) }}" placeholder="e.g. Trusted Pet Shop in Delhi NCR"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Description <span class="text-rose-500">*</span></label>
                        <textarea name="description" rows="3" required
                                  class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">{{ old('description', $hero->description) }}</textarea>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">CTA Button Text</label>
                            <input type="text" name="button_text" value="{{ old('button_text', $hero->button_text) }}" placeholder="See available puppies"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">CTA Button Link</label>
                            <input type="text" name="button_link" value="{{ old('button_link', $hero->button_link) }}" placeholder="#breeds or /breeds"
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <x-admin.image-upload name="image" label="Desktop Background Image" :current="$hero->desktop_preview_url" hint="Recommended: 1920x900px WEBP/JPG" />
                        <x-admin.image-upload name="mobile_image" label="Mobile Background Image (Optional)" :current="$hero->mobile_preview_url" hint="Recommended: 800x900px vertical image" />
                    </div>

                    <div class="flex justify-end">
                        <button type="submit"
                                class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-5 py-2.5 text-xs font-bold text-white shadow-sm transition-all hover:-translate-y-0.5 cursor-pointer">
                            Update Hero Section
                        </button>
                    </div>
                </form>
            </div>
        @endif

        {{-- Section 2: Slider / Promo Banners List --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white shadow-2xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Slider &amp; Promotional Banners</h2>
                    <p class="text-xs text-slate-500">Multi-slide hero carousel ya promotional strips manage karein.</p>
                </div>
                <a href="{{ route('admin.banners.create') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-slate-900 hover:bg-indigo-600 px-4 py-2 text-xs font-semibold text-white transition-colors">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" />
                    </svg>
                    Add New Banner
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/80 text-left text-[11px] font-bold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-6 py-3">Banner</th>
                            <th class="px-6 py-3">Placement</th>
                            <th class="px-6 py-3">Order</th>
                            <th class="px-6 py-3">Status</th>
                            <th class="px-6 py-3 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($banners as $banner)
                            <tr class="hover:bg-slate-50/70 transition-colors">
                                <td class="px-6 py-3.5">
                                    <div class="flex items-center gap-4">
                                        <img src="{{ $banner->image_url }}" alt="{{ $banner->title }}"
                                             class="h-14 w-24 rounded-xl object-cover border border-slate-200 bg-slate-100 shrink-0">
                                        <div class="min-w-0 max-w-md">
                                            <p class="font-semibold text-slate-900 truncate">{{ $banner->title }}</p>
                                            <p class="text-xs text-slate-500 truncate mt-0.5">{{ $banner->description }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-3.5">
                                    <span class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700 uppercase">{{ $banner->placement }}</span>
                                </td>
                                <td class="px-6 py-3.5 text-xs font-mono text-slate-600">{{ $banner->display_order }}</td>
                                <td class="px-6 py-3.5">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold {{ $banner->status ? 'bg-emerald-50 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
                                        {{ $banner->status ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-3.5 text-right whitespace-nowrap space-x-2">
                                    <a href="{{ route('admin.banners.edit', $banner) }}"
                                       class="inline-flex rounded-lg border border-slate-200 px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-200">
                                        Edit
                                    </a>
                                    <form method="POST" action="{{ route('admin.banners.destroy', $banner) }}" class="inline js-confirm-delete">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                            Delete
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">No slider banners added yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
