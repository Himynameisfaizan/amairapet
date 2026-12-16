@extends('admin.layouts.app')

@section('title', $faq->exists ? 'Edit FAQ' : 'Add FAQ')
@section('page_title', $faq->exists ? 'Edit FAQ' : 'Create New FAQ')

@section('content')
    <div class="max-w-3xl space-y-5">
        <a href="{{ route('admin.faqs.index') }}" class="text-xs font-semibold text-slate-500 hover:text-indigo-600">&larr; Back to FAQs</a>

        <form method="POST"
              action="{{ $faq->exists ? route('admin.faqs.update', $faq) : route('admin.faqs.store') }}"
              class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
            @csrf
            @if ($faq->exists) @method('PUT') @endif

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Question <span class="text-rose-500">*</span></label>
                <input type="text" name="question" value="{{ old('question', $faq->question) }}" required placeholder="e.g. Are all puppies vaccinated before delivery?"
                       class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Section / Page Category</label>
                    <select name="category" class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                        @foreach (['general' => 'General', 'home' => 'Home Page', 'about' => 'About Page', 'pricing' => 'Pricing & Delivery', 'care' => 'Care & Health'] as $val => $lbl)
                            <option value="{{ $val }}" @selected(old('category', $faq->category ?? 'general') === $val)>{{ $lbl }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Display Order</label>
                    <input type="number" min="0" name="display_order" value="{{ old('display_order', $faq->display_order ?? 0) }}"
                           class="w-full rounded-xl border border-slate-200 px-3.5 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                </div>
            </div>

            <x-admin.ckeditor name="answer" label="Answer (CKEditor 5)" :value="$faq->answer" :required="true" />

            <div class="flex items-center justify-between pt-4 border-t border-slate-100">
                <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="status" value="1" @checked(old('status', $faq->status ?? true)) class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                    <span>Active</span>
                </label>

                <button type="submit" class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-2.5 text-sm font-semibold text-white cursor-pointer">
                    {{ $faq->exists ? 'Update FAQ' : 'Save FAQ' }}
                </button>
            </div>
        </form>
    </div>
@endsection
