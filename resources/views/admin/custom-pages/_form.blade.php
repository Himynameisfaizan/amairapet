@if($errors->any())
    <div class="p-4 rounded-xl bg-red-50 border border-red-200 text-red-700 text-sm space-y-1">
        @foreach($errors->all() as $err)
            <p>• {{ $err }}</p>
        @endforeach
    </div>
@endif

<div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
    {{-- Left Main Content --}}
    <div class="lg:col-span-8 space-y-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Page Details &amp; Content</h2>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Page Title (H1) *</label>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Page Title (H1) *</label>
                <input type="text" id="cpTitle" name="page_title" value="{{ old('page_title', $page->page_title) }}" required
                       placeholder="e.g. Puppies for Sale in Noida | Trusted Pet Shop Near You"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Breadcrumb / Card Badge Label *</label>
                    <input type="text" id="cpBreadcrumb" name="breadcrumb_title" value="{{ old('breadcrumb_title', $page->breadcrumb_title) }}"
                           placeholder="e.g. Puppies in Noida"
                           class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1.5">Clean SEO URL Slug</label>
                    <div class="flex items-center rounded-xl border border-slate-300 overflow-hidden focus-within:border-orange-500">
                        <span class="px-3 py-2.5 bg-slate-100 text-xs font-mono text-slate-500 shrink-0">/locations/</span>
                        <input type="text" id="cpSlug" name="slug_url" value="{{ old('slug_url', $page->slug_url) }}"
                               placeholder="puppies-for-sale-in-noida"
                               class="w-full px-3 py-2.5 text-sm font-mono focus:outline-none">
                    </div>
                </div>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Subtitle / Short Card Summary (Optional)</label>
                <input type="text" name="subtitle" value="{{ old('subtitle', $page->subtitle) }}"
                       placeholder="Healthy, vaccinated pure breed puppies delivered across Noida with original vet booklet."
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Full Page Content (Use H2 Headings for Auto Table of Contents) *</label>
                <textarea id="cpContentEditor" name="content" rows="14"
                          class="w-full px-4 py-3 rounded-xl border border-slate-300 text-sm">{{ old('content', $page->content) }}</textarea>
            </div>
        </div>

        {{-- SEO & Schema Card --}}
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Technical SEO &amp; JSON-LD Schema</h2>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Meta Title</label>
                <input type="text" name="meta_title" value="{{ old('meta_title', $page->meta_title) }}"
                       placeholder="e.g. Puppies for Sale in Noida | Amaira Pet Shop"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Meta Description</label>
                <textarea name="meta_desc" rows="3"
                          placeholder="150–160 character compelling SEO description..."
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">{{ old('meta_desc', $page->meta_desc) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Meta Keywords (Comma-separated)</label>
                <input type="text" name="meta_key" value="{{ old('meta_key', $page->meta_key) }}"
                       placeholder="puppies for sale in Noida, dog shop in Noida, buy puppy Noida, Amaira Pet Shop"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:outline-none focus:border-orange-500">
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 mb-1.5">Custom JSON-LD Schema Markup (Optional — Auto WebPage + Breadcrumb schema runs if blank)</label>
                <textarea name="schema_markup" rows="6"
                          placeholder='{"@@context":"https://schema.org","@@type":"WebPage","name":"..."}'
                          class="w-full px-4 py-2.5 rounded-xl border border-slate-300 font-mono text-xs focus:outline-none focus:border-orange-500">{{ old('schema_markup', $page->schema_markup) }}</textarea>
            </div>
        </div>
    </div>

    {{-- Right Sidebar: Publish & Cover Image --}}
    <div class="lg:col-span-4 space-y-5">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Publish Settings</h2>

            <label class="flex items-center gap-3 cursor-pointer">
                <input type="checkbox" name="status" value="1" {{ old('status', $page->status ?? 1) ? 'checked' : '' }}
                       class="w-4 h-4 accent-orange-600 rounded">
                <span class="text-sm font-semibold text-slate-800">Publish Page Live</span>
            </label>

            <button type="submit"
                    class="w-full py-3 px-5 rounded-xl bg-orange-600 hover:bg-orange-700 text-white text-sm font-bold shadow-sm cursor-pointer transition">
                {{ $submitLabel ?? 'Save Custom Page' }}
            </button>

            <a href="{{ route('admin.custom-pages.index') }}"
               class="block w-full text-center py-2.5 px-4 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-semibold">
                Cancel &amp; Back
            </a>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-6 space-y-4">
            <h2 class="text-base font-bold text-slate-900 border-b border-slate-100 pb-3">Featured Cover Image</h2>

            @if(!empty($page->featured_image))
                <div class="space-y-2">
                    <img src="{{ \App\Services\MediaService::url($page->featured_image, 'pages') }}"
                         alt="Current Cover" class="w-full aspect-[16/10] object-cover rounded-xl border border-slate-200">
                    <label class="inline-flex items-center gap-2 text-xs text-red-600 font-semibold cursor-pointer">
                        <input type="checkbox" name="remove_image" value="1">
                        <span>Remove current image</span>
                    </label>
                </div>
            @endif

            <input type="file" name="featured_image" accept="image/jpeg,image/png,image/webp"
                   class="w-full text-xs text-slate-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:bg-orange-50 file:text-orange-700 file:font-semibold hover:file:bg-orange-100">
            <p class="text-[11px] text-slate-500">Recommended: 1200×675px (JPG, PNG, WebP • Max 3MB). Saved to <code>public/uploads/pages/</code>.</p>
        </div>
    </div>
</div>

{{-- CKEditor 5 + Auto Slug Script --}}
<script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const editorEl = document.getElementById('cpContentEditor');
    if (editorEl && window.ClassicEditor) {
        ClassicEditor.create(editorEl).catch(console.error);
    }

    const titleInput = document.getElementById('cpTitle');
    const slugInput  = document.getElementById('cpSlug');
    const crumbInput = document.getElementById('cpBreadcrumb');

    if (titleInput && slugInput) {
        let slugEdited = slugInput.value.trim() !== '';
        slugInput.addEventListener('input', () => { slugEdited = slugInput.value.trim() !== ''; });

        titleInput.addEventListener('input', () => {
            if (!slugEdited) {
                slugInput.value = titleInput.value
                    .toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .trim()
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-');
            }
            if (crumbInput && crumbInput.dataset.touched !== '1') {
                crumbInput.value = titleInput.value;
            }
        });
        if (crumbInput) {
            crumbInput.addEventListener('input', () => { crumbInput.dataset.touched = '1'; });
        }
    }
});
</script>
