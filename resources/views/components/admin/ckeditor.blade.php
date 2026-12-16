@props([
    'name',
    'label' => 'Description',
    'value' => '',
    'required' => false,
    'height' => '260px',
])

@php
    $editorId = 'ckeditor_' . preg_replace('/[^a-zA-Z0-9_]/', '_', $name) . '_' . uniqid();
@endphp

<div class="space-y-1.5">
    <label for="{{ $editorId }}" class="block text-xs font-semibold uppercase tracking-wider text-slate-600">
        {{ $label }} @if($required)<span class="text-rose-500">*</span>@endif
    </label>
    <textarea id="{{ $editorId }}" name="{{ $name }}" class="js-ckeditor w-full rounded-xl border border-slate-200 p-3 text-sm" data-height="{{ $height }}">{!! old($name, $value) !!}</textarea>
    <p class="text-[11px] text-slate-400">Rich text HTML is automatically sanitized on save (XSS protected).</p>
</div>

@once
    @push('styles')
        <style>
            .ck-editor__editable_inline {
                min-height: 240px;
                border-bottom-left-radius: 0.75rem !important;
                border-bottom-right-radius: 0.75rem !important;
                padding: 0.5rem 1rem !important;
                font-size: 0.875rem;
            }
            .ck.ck-toolbar {
                border-top-left-radius: 0.75rem !important;
                border-top-right-radius: 0.75rem !important;
                background: #f8fafc !important;
                border-color: #e2e8f0 !important;
            }
            .ck.ck-editor__main > .ck-editor__editable {
                border-color: #e2e8f0 !important;
            }
            .ck.ck-editor__main > .ck-editor__editable.ck-focused {
                border-color: #6366f1 !important;
                box-shadow: 0 0 0 4px rgba(99, 102, 241, 0.1) !important;
            }
        </style>
    @endpush
    @push('scripts')
        <script src="https://cdn.ckeditor.com/ckeditor5/41.4.2/classic/ckeditor.js"></script>
        <script>
            document.addEventListener('DOMContentLoaded', function () {
                document.querySelectorAll('textarea.js-ckeditor').forEach(function (el) {
                    if (el.dataset.ckReady) return;
                    el.dataset.ckReady = '1';
                    ClassicEditor.create(el, {
                        toolbar: [
                            'heading', '|',
                            'bold', 'italic', 'link', 'bulletedList', 'numberedList', '|',
                            'blockQuote', 'insertTable', '|',
                            'undo', 'redo'
                        ]
                    }).catch(function (error) {
                        console.error('CKEditor init error:', error);
                    });
                });
            });
        </script>
    @endpush
@endonce
