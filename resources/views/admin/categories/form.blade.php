@extends('admin.layouts.app')

@section('title', $category->exists ? 'Edit Category' : 'Add Category')
@section('page_title', $category->exists ? 'Edit Category' : 'Create New Category')

@section('content')
    <div class="max-w-4xl space-y-5">
        <a href="{{ route('admin.categories.index') }}" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">&larr; Back to Categories</a>

        <form method="POST"
              action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}"
              enctype="multipart/form-data"
              class="space-y-6"
              x-data="{
                  name: @js(old('categories', $category->categories ?? '')),
                  slug: @js(old('slug_url', $category->slug_url ?? '')),
                  manualSlug: @js($category->exists)
              }">
            @csrf
            @if ($category->exists) @method('PUT') @endif

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Category Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="categories" x-model="name" @input="if (!manualSlug) slug = slugifyText(name)" required
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Slug URL <span class="text-rose-500">*</span></label>
                        <input type="text" name="slug_url" x-model="slug" @input="manualSlug = true" required
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 font-mono text-xs focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Parent Category (Optional)</label>
                        <select name="parent_id" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                            <option value="">— None (Top Level Category) —</option>
                            @foreach ($parents as $parent)
                                <option value="{{ $parent->id }}" @selected(old('parent_id', $category->parent_id) == $parent->id)>{{ $parent->categories }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Display Order</label>
                        <input type="number" name="display_order" min="0" value="{{ old('display_order', $category->display_order ?? 0) }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Description</label>
                    <textarea name="description" rows="3"
                              class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">{{ old('description', $category->description) }}</textarea>
                </div>

                <x-admin.image-upload name="image" label="Category Thumbnail" :current="$category->image_url" />
            </div>

            <x-admin.seo-card
                :metaTitle="$category->meta_title"
                :metaDesc="$category->meta_desc"
                :metaKey="$category->meta_key"
                :schemaMarkup="$category->schema_markup" />

            <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white px-6 py-4 shadow-2xs">
                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="status" value="1" @checked(old('status', $category->exists ? $category->status : true))
                           class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                    <span>Active category</span>
                </label>

                <button type="submit" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-2.5 text-sm font-semibold text-white cursor-pointer">
                    {{ $category->exists ? 'Update Category' : 'Save Category' }}
                </button>
            </div>
        </form>
    </div>
@endsection
