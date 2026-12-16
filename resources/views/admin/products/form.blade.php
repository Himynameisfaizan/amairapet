@extends('admin.layouts.app')

@php
    $singular = config('cms.labels.catalog_singular', 'Breed');
    $dynamicAttrs = config('cms.catalog_attributes', []);
@endphp

@section('title', ($product->exists ? 'Edit ' : 'Add ') . $singular)
@section('page_title', ($product->exists ? 'Edit ' : 'Add New ') . $singular)

@section('content')
    <div class="max-w-5xl space-y-5">
        <a href="{{ route('admin.products.index') }}" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">&larr; Back to Catalog</a>

        <form method="POST"
              action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
              enctype="multipart/form-data"
              class="space-y-6"
              x-data="{
                  name: @js(old('pro_name', $product->pro_name ?? '')),
                  slug: @js(old('slug_url', $product->slug_url ?? '')),
                  manualSlug: @js($product->exists)
              }">
            @csrf
            @if ($product->exists) @method('PUT') @endif

            {{-- Core Details --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">Basic Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">{{ $singular }} Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="pro_name" x-model="name" @input="if (!manualSlug) slug = slugifyText(name)" required
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">URL Slug <span class="text-rose-500">*</span></label>
                        <input type="text" name="slug_url" x-model="slug" @input="manualSlug = true" required
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 font-mono text-xs focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                    <div class="sm:col-span-2">
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Category</label>
                        <select name="category_id" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                            <option value="">— Select Category —</option>
                            @foreach ($categories as $cat)
                                <option value="{{ $cat->id }}" @selected(old('category_id', $product->category_id) == $cat->id)>{{ $cat->categories }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Brand / Origin</label>
                        <input type="text" name="brand_name" value="{{ old('brand_name', $product->brand_name) }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Stock</label>
                        <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 1) }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">MRP (&#8377;) Optional</label>
                        <input type="number" step="0.01" min="0" name="mrp" value="{{ old('mrp', $product->mrp) }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Selling Price (&#8377;) Optional</label>
                        <input type="number" step="0.01" min="0" name="selling_price" value="{{ old('selling_price', $product->selling_price) }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Display Order</label>
                        <input type="number" min="0" name="display_order" value="{{ old('display_order', $product->display_order ?? 0) }}"
                               class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>
            </div>

            {{-- Dynamic Reusable Specifications (Driven by config/cms.php!) --}}
            @if (! empty($dynamicAttrs))
                <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <div>
                            <h3 class="text-sm font-bold text-slate-900">{{ $singular }} Specifications</h3>
                            <p class="text-xs text-slate-500">Auto-loaded from <span class="font-mono text-indigo-600">config/cms.php</span> (change per client industry).</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @foreach ($dynamicAttrs as $key => $field)
                            @php $val = old("attrs.{$key}", $product->getAttributeSpec($key, '')); @endphp
                            <div>
                                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">{{ $field['label'] }}</label>
                                @if (($field['type'] ?? 'text') === 'select')
                                    <select name="attrs[{{ $key }}]" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                                        @foreach ($field['options'] ?? [] as $opt)
                                            <option value="{{ $opt }}" @selected($val === $opt)>{{ $opt }}</option>
                                        @endforeach
                                    </select>
                                @else
                                    <input type="text" name="attrs[{{ $key }}]" value="{{ $val }}" placeholder="{{ $field['placeholder'] ?? '' }}"
                                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Descriptions (CKEditor 5) --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Short Summary</label>
                    <textarea name="short_desc" rows="2"
                              class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">{{ old('short_desc', strip_tags((string) $product->short_desc)) }}</textarea>
                </div>

                <x-admin.ckeditor name="description" label="Detailed Description (CKEditor 5)" :value="$product->description" />
            </div>

            {{-- Images --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
                <x-admin.image-upload name="pro_img" label="Main Featured Image" :current="$product->image_url" />

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Additional Gallery Photos (Optional — Multi-select)</label>
                    <input type="file" name="gallery_images[]" multiple accept=".jpg,.jpeg,.png,.webp"
                           class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-slate-100 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-slate-700 hover:file:bg-indigo-50 hover:file:text-indigo-700">
                </div>

                @if ($product->exists && $product->images->isNotEmpty())
                    <div class="grid grid-cols-3 sm:grid-cols-6 gap-3 pt-2">
                        @foreach ($product->images as $img)
                            <div class="relative rounded-xl overflow-hidden border border-slate-200">
                                <img src="{{ $img->image_url }}" class="h-20 w-full object-cover">
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>

            <x-admin.seo-card
                :metaTitle="$product->meta_title"
                :metaDesc="$product->meta_desc"
                :metaKey="$product->meta_key"
                :schemaMarkup="$product->schema_markup" />

            <div class="flex flex-wrap items-center justify-between gap-4 rounded-2xl border border-slate-200/80 bg-white px-6 py-4 shadow-2xs">
                <div class="flex flex-wrap items-center gap-5">
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="status" value="1" @checked(old('status', $product->exists ? $product->status : true)) class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                        <span>Active</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="trending" value="1" @checked(old('trending', $product->trending)) class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                        <span>Featured / Trending</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm font-medium text-slate-700 cursor-pointer">
                        <input type="checkbox" name="new_arrival" value="1" @checked(old('new_arrival', $product->new_arrival)) class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                        <span>New Arrival</span>
                    </label>
                </div>

                <button type="submit" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-2.5 text-sm font-semibold text-white shadow-sm cursor-pointer">
                    {{ $product->exists ? 'Update ' . $singular : 'Save ' . $singular }}
                </button>
            </div>
        </form>
    </div>
@endsection
