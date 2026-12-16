@extends('admin.layouts.app')

@section('title', $testimonial->exists ? 'Edit Review' : 'Add Review')
@section('page_title', $testimonial->exists ? 'Edit Customer Review' : 'Add Customer Testimonial')

@section('content')
    <div class="max-w-3xl space-y-5">
        <a href="{{ route('admin.testimonials.index') }}" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">&larr; Back to Testimonials</a>

        <form method="POST"
              action="{{ $testimonial->exists ? route('admin.testimonials.update', $testimonial) : route('admin.testimonials.store') }}"
              enctype="multipart/form-data"
              class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
            @csrf
            @if ($testimonial->exists) @method('PUT') @endif

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Client Name <span class="text-rose-500">*</span></label>
                    <input type="text" name="client_name" value="{{ old('client_name', $testimonial->client_name) }}" required
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">City / Designation / Breed Bought</label>
                    <input type="text" name="designation" value="{{ old('designation', $testimonial->designation) }}" placeholder="e.g. Rohini, Delhi • Golden Retriever"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Star Rating</label>
                    <select name="rating" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                        @for ($i = 5; $i >= 1; $i--)
                            <option value="{{ $i }}" @selected((int) old('rating', $testimonial->rating ?? 5) === $i)>{{ $i }} Star{{ $i > 1 ? 's' : '' }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Review Source</label>
                    <select name="source" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                        @foreach (['google' => 'Google Review', 'website' => 'Website Direct', 'instagram' => 'Instagram', 'video' => 'Video Review'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('source', $testimonial->source ?? 'google') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Display Order</label>
                    <input type="number" min="0" name="display_order" value="{{ old('display_order', $testimonial->display_order ?? 0) }}"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Review Text <span class="text-rose-500">*</span></label>
                <textarea name="review" rows="4" required
                          class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">{{ old('review', $testimonial->review) }}</textarea>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Video URL (Optional — YouTube / Reel)</label>
                <input type="url" name="video_url" value="{{ old('video_url', $testimonial->video_url) }}" placeholder="https://youtube.com/..."
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <x-admin.image-upload name="avatar" label="Client Photo (Optional)" :current="$testimonial->avatar_url" />

            <div class="flex flex-wrap items-center justify-between gap-4 pt-4 border-t border-slate-100">
                <div class="flex flex-wrap gap-5">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="is_verified" value="1" @checked(old('is_verified', $testimonial->is_verified ?? true)) class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                        <span>Google Verified Badge</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input type="checkbox" name="status" value="1" @checked(old('status', $testimonial->status ?? true)) class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                        <span>Active</span>
                    </label>
                </div>

                <button type="submit" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-2.5 text-sm font-semibold text-white cursor-pointer">
                    {{ $testimonial->exists ? 'Update Review' : 'Save Review' }}
                </button>
            </div>
        </form>
    </div>
@endsection
