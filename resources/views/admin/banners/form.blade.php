@extends('admin.layouts.app')

@section('title', $banner->exists ? 'Edit Banner' : 'Add Banner')
@section('page_title', $banner->exists ? 'Edit Banner' : 'Create New Banner')

@section('content')
    <div class="max-w-4xl">
        <div class="mb-5">
            <a href="{{ route('admin.banners.index') }}" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">&larr; Back to Banners</a>
        </div>

        <form method="POST"
              action="{{ $banner->exists ? route('admin.banners.update', $banner) : route('admin.banners.store') }}"
              enctype="multipart/form-data"
              class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
            @csrf
            @if ($banner->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Title <span class="text-rose-500">*</span></label>
                    <input type="text" name="title" value="{{ old('title', $banner->title) }}" required
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Subtitle</label>
                    <input type="text" name="subtitle" value="{{ old('subtitle', $banner->subtitle) }}"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Description</label>
                <textarea name="description" rows="3"
                          class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">{{ old('description', $banner->description) }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Placement</label>
                    <select name="placement" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                        @foreach (['hero' => 'Hero Banner', 'slider' => 'Home Slider', 'promo' => 'Promo Strip'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('placement', $banner->placement ?? 'hero') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">CTA Button Text</label>
                    <input type="text" name="button_text" value="{{ old('button_text', $banner->button_text) }}"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Display Order</label>
                    <input type="number" name="display_order" min="0" value="{{ old('display_order', $banner->display_order ?? 0) }}"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Link URL</label>
                <input type="text" name="link_url" value="{{ old('link_url', $banner->link_url) }}" placeholder="https://... or /breeds"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <x-admin.image-upload name="banner_image" label="Desktop Banner Image" :current="$banner->image_url" :required="! $banner->exists" />
                <x-admin.image-upload name="mobile_banner_image" label="Mobile Banner Image (Optional)" :current="$banner->mobile_image_url" />
            </div>

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="status" value="1" @checked(old('status', $banner->exists ? $banner->status : true))
                           class="h-4 w-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                    <span>Active &amp; visible on website</span>
                </label>

                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-2.5 text-sm font-semibold text-white shadow-sm cursor-pointer">
                    {{ $banner->exists ? 'Update Banner' : 'Create Banner' }}
                </button>
            </div>
        </form>
    </div>
@endsection
