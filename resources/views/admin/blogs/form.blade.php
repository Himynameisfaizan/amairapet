@extends('admin.layouts.app')

@section('title', $blog->exists ? 'Edit Blog' : 'Write Blog')
@section('page_title', $blog->exists ? 'Edit Blog Article' : 'Publish New Blog Article')

@section('content')
    <div class="max-w-5xl space-y-5">
        <a href="{{ route('admin.blogs.index') }}" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">&larr; Back to Blogs</a>

        <form method="POST"
              action="{{ $blog->exists ? route('admin.blogs.update', $blog->blog_id) : route('admin.blogs.store') }}"
              enctype="multipart/form-data"
              class="space-y-6"
              x-data="{
                  title: @js(old('title', $blog->title ?? '')),
                  slug: @js(old('slug', $blog->slug ?? '')),
                  manualSlug: @js($blog->exists)
              }">
            @csrf
            @if ($blog->exists) @method('PUT') @endif

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Blog Title <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" x-model="title" @input="if (!manualSlug) slug = slugifyText(title)" required
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">URL Slug <span class="text-rose-500">*</span></label>
                        <input type="text" name="slug" x-model="slug" @input="manualSlug = true" required
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 font-mono text-xs focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Author Name</label>
                        <input type="text" name="author" value="{{ old('author', $blog->author ?? auth('admin')->user()?->name) }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Publish Date</label>
                        <input type="datetime-local" name="published_at" value="{{ old('published_at', ($blog->published_at ?? now())->format('Y-m-d\TH:i')) }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Short Excerpt (Optional)</label>
                    <textarea name="excerpt" rows="2" placeholder="Brief summary for blog cards..."
                              class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">{{ old('excerpt', $blog->excerpt) }}</textarea>
                </div>

                <x-admin.ckeditor name="description" label="Article Content (CKEditor 5)" :value="$blog->description" :required="true" />

                <x-admin.image-upload name="image" label="Featured Cover Image" :current="$blog->image_url" />
            </div>

            <x-admin.seo-card
                :metaTitle="$blog->meta_title"
                :metaDesc="$blog->meta_desc"
                :metaKey="$blog->meta_key"
                :schemaMarkup="$blog->schema_markup" />

            <div class="flex items-center justify-between rounded-2xl border border-slate-200/80 bg-white px-6 py-4 shadow-2xs">
                <label class="inline-flex items-center gap-2.5 text-sm font-medium text-slate-700 cursor-pointer">
                    <input type="checkbox" name="status" value="1" @checked(old('status', $blog->exists ? $blog->status : true))
                           class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                    <span>Publish immediately</span>
                </label>

                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-2.5 text-sm font-semibold text-white shadow-sm cursor-pointer">
                    {{ $blog->exists ? 'Update Blog' : 'Publish Blog' }}
                </button>
            </div>
        </form>
    </div>
@endsection
