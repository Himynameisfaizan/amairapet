@extends('admin.layouts.app')

@section('title', 'About Us')
@section('page_title', 'About Us Page Manager')

@section('content')
    <div class="space-y-8 max-w-5xl">
        <form method="POST" action="{{ route('admin.about.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
                <div class="border-b border-slate-100 pb-3">
                    <h2 class="text-base font-bold text-slate-900">Main About Us Content</h2>
                    <p class="text-xs text-slate-500">Title, subtitle, short summary aur CKEditor 5 ke saath rich styled content update karein.</p>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Main Title <span class="text-rose-500">*</span></label>
                        <input type="text" name="title" value="{{ old('title', $about->title) }}" required
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Sub-Title</label>
                        <input type="text" name="subtitle" value="{{ old('subtitle', $about->subtitle) }}" placeholder="e.g. Caring for every puppy like family"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Short Intro Summary</label>
                    <textarea name="short_description" rows="2" placeholder="Optional short paragraph for home page about preview..."
                              class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">{{ old('short_description', $about->short_description) }}</textarea>
                </div>

                <x-admin.ckeditor name="content" label="Full About Description (CKEditor 5)" :value="$about->content" :required="true" />

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">CTA Button Text (Optional)</label>
                        <input type="text" name="cta_text" value="{{ old('cta_text', $about->cta_text) }}" placeholder="Contact Us"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">CTA Link (Optional)</label>
                        <input type="text" name="cta_link" value="{{ old('cta_link', $about->cta_link) }}" placeholder="/contact"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 pt-2">
                    <x-admin.image-upload name="image1" label="Primary Image" :current="$about->imageUrl('image1')" />
                    <x-admin.image-upload name="image2" label="Secondary Image" :current="$about->imageUrl('image2')" />
                    <x-admin.image-upload name="image3" label="Gallery Image 3" :current="$about->imageUrl('image3')" />
                </div>
            </div>

            <x-admin.seo-card
                :metaTitle="$about->meta_title"
                :metaDesc="$about->meta_desc"
                :metaKey="$about->meta_key"
                :schemaMarkup="$about->schema_markup" />

            <div class="flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-600/20 transition-all hover:-translate-y-0.5 cursor-pointer">
                    Save About Us Page
                </button>
            </div>
        </form>

        {{-- Extra Repeatable About Sections --}}
        <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
            <div class="border-b border-slate-100 pb-3">
                <h3 class="text-base font-bold text-slate-900">Additional About Sections (Mission / Vision / Story Blocks)</h3>
                <p class="text-xs text-slate-500">Extra alternating content blocks add ya remove karein.</p>
            </div>

            @if ($sections->isNotEmpty())
                <div class="space-y-3">
                    @foreach ($sections as $section)
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-xl border border-slate-200/80 p-4 hover:bg-slate-50/70">
                            <div class="flex items-center gap-4 min-w-0">
                                @if ($section->preview_url)
                                    <img src="{{ $section->preview_url }}" alt="{{ $section->title }}" class="h-14 w-14 rounded-xl object-cover border border-slate-200 shrink-0">
                                @endif
                                <div class="min-w-0">
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ $section->title }}</p>
                                    @if ($section->subtitle)
                                        <p class="text-xs text-indigo-600 font-medium truncate">{{ $section->subtitle }}</p>
                                    @endif
                                    <p class="text-xs text-slate-500 line-clamp-1 mt-0.5">{{ strip_tags($section->content) }}</p>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('admin.about.sections.destroy', $section) }}" class="js-confirm-delete shrink-0">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 hover:bg-rose-50 cursor-pointer">
                                    Remove
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('admin.about.sections.store') }}" enctype="multipart/form-data" class="rounded-2xl bg-slate-50/80 border border-slate-200/80 p-5 space-y-4">
                @csrf
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">+ Add New Section Block</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <input type="text" name="title" required placeholder="Section Title (e.g. Our Mission)"
                           class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    <input type="text" name="subtitle" placeholder="Subtitle (Optional)"
                           class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                    <input type="number" name="section_order" min="0" value="0" placeholder="Order"
                           class="rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <textarea name="content" rows="3" required placeholder="Section content..."
                          class="w-full rounded-xl border border-slate-200 bg-white px-3.5 py-2 text-sm focus:border-indigo-500 focus:outline-none"></textarea>
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <input type="file" name="image" accept=".jpg,.jpeg,.png,.webp" class="text-xs text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-indigo-50 file:px-3 file:py-1.5 file:font-semibold file:text-indigo-700">
                    <button type="submit" class="rounded-xl bg-slate-900 hover:bg-indigo-600 px-5 py-2 text-xs font-semibold text-white cursor-pointer">
                        Add Section Block
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
