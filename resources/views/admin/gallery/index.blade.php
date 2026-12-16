@extends('admin.layouts.app')

@section('title', 'Gallery Manager')
@section('page_title', 'Gallery & Media Library')

@section('content')
    <div class="space-y-6" x-data="{ lightbox: null, editItem: null }">
        {{-- Multi-Image Upload Box --}}
        <form method="POST" action="{{ route('admin.gallery.store') }}" enctype="multipart/form-data"
              class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-4">
            @csrf
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-bold text-slate-900">Bulk Upload Gallery Photos</h2>
                    <p class="text-xs text-slate-500">Ek baar mein 20 photos tak upload karein (Auto WebP optimized &amp; EXIF stripped).</p>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Album / Tag</label>
                    <select name="album" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                        <option value="general">General Gallery</option>
                        <option value="puppies">Puppies / Products</option>
                        <option value="happy_customers">Happy Customers</option>
                        <option value="certificates">Certificates &amp; Awards</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">Common Title (Optional)</label>
                    <input type="text" name="title" placeholder="Auto-filled from filename if blank"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1">SEO Alt Text (Optional)</label>
                    <input type="text" name="alt_text" placeholder="Describe image for Google SEO"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
            </div>

            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 rounded-2xl border-2 border-dashed border-indigo-200 bg-indigo-50/30 p-5">
                <input type="file" name="images[]" multiple required accept=".jpg,.jpeg,.png,.webp"
                       class="block w-full text-sm text-slate-600 file:mr-4 file:rounded-xl file:border-0 file:bg-indigo-600 file:px-4 file:py-2.5 file:text-xs file:font-semibold file:text-white hover:file:bg-indigo-700 cursor-pointer">
                <button type="submit"
                        class="shrink-0 rounded-xl bg-slate-900 hover:bg-indigo-600 px-6 py-2.5 text-xs font-bold text-white shadow-sm transition-colors cursor-pointer">
                    Upload Photos
                </button>
            </div>
        </form>

        {{-- Album Filter Tabs --}}
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('admin.gallery.index') }}"
               class="rounded-xl px-4 py-2 text-xs font-semibold transition-colors {{ $album === '' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                All Photos
            </a>
            @foreach ($albums as $alb)
                <a href="{{ route('admin.gallery.index', ['album' => $alb]) }}"
                   class="rounded-xl px-4 py-2 text-xs font-semibold capitalize transition-colors {{ $album === $alb ? 'bg-indigo-600 text-white shadow-xs' : 'bg-white border border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                    {{ str_replace('_', ' ', $alb) }}
                </a>
            @endforeach
        </div>

        {{-- Visual Responsive Grid --}}
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 xl:grid-cols-6 gap-4">
            @forelse ($items as $item)
                <div class="group relative rounded-2xl border border-slate-200/80 bg-white overflow-hidden shadow-2xs hover:shadow-md transition-all">
                    <div class="aspect-square bg-slate-100 overflow-hidden cursor-pointer" @click="lightbox = @js($item->image_url)">
                        <img src="{{ $item->image_url }}" alt="{{ $item->alt_text ?? $item->title }}"
                             loading="lazy"
                             class="h-full w-full object-cover transition-transform duration-300 group-hover:scale-105">
                    </div>

                    <div class="p-2.5">
                        <p class="text-xs font-semibold text-slate-800 truncate">{{ $item->title ?: $item->image_name }}</p>
                        <div class="mt-1.5 flex items-center justify-between gap-1">
                            <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-[10px] font-medium text-slate-600 truncate">
                                {{ str_replace('_', ' ', $item->album ?? 'general') }}
                            </span>
                            <form method="POST" action="{{ route('admin.gallery.destroy', $item->getKey()) }}" class="js-confirm-delete">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-md p-1 text-rose-500 hover:bg-rose-50 cursor-pointer" title="Delete">
                                    <svg class="h-3.5 w-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0" />
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-span-full rounded-2xl border border-slate-200 bg-white p-12 text-center text-sm text-slate-500">
                    Gallery abhi empty hai. Upar se photos upload karein.
                </div>
            @endforelse
        </div>

        <div class="mt-4">{{ $items->links() }}</div>

        {{-- Lightbox Modal --}}
        <div x-show="lightbox" x-cloak x-transition.opacity @click="lightbox = null"
             class="fixed inset-0 z-50 flex items-center justify-center bg-slate-950/85 p-4 backdrop-blur-xs">
            <img :src="lightbox" class="max-h-[85vh] max-w-full rounded-2xl shadow-2xl" @click.stop>
        </div>
    </div>
@endsection
