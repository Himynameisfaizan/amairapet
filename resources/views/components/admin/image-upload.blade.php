@props([
    'name',
    'label' => 'Upload Image',
    'current' => null,
    'hint' => 'JPG, PNG or WEBP (Max 3MB)',
    'required' => false,
])

<div x-data="{
        preview: @js($current),
        fileName: '',
        handleFile(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => this.preview = e.target.result;
            reader.readAsDataURL(file);
        }
    }" class="space-y-2">
    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600">
        {{ $label }} @if($required)<span class="text-rose-500">*</span>@endif
    </label>

    <div class="group relative flex flex-col sm:flex-row items-center gap-4 rounded-2xl border-2 border-dashed border-slate-200 bg-slate-50/60 p-4 transition-all hover:border-indigo-300 hover:bg-indigo-50/20">
        <div class="h-20 w-28 shrink-0 overflow-hidden rounded-xl border border-slate-200 bg-white flex items-center justify-center shadow-2xs">
            <template x-if="preview">
                <img :src="preview" alt="Preview" class="h-full w-full object-contain p-1">
            </template>
            <template x-if="!preview">
                <svg class="h-7 w-7 text-slate-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 15.75l5.159-5.159a2.25 2.25 0 013.182 0l5.159 5.159m-1.5-1.5l1.409-1.409a2.25 2.25 0 013.182 0l2.909 2.909M3.75 21h16.5A2.25 2.25 0 0022.5 18.75V5.25A2.25 2.25 0 0020.25 3H3.75A2.25 2.25 0 001.5 5.25v13.5A2.25 2.25 0 003.75 21z" />
                </svg>
            </template>
        </div>

        <div class="flex-1 text-center sm:text-left min-w-0">
            <label class="inline-flex items-center gap-2 rounded-xl bg-white border border-slate-200 px-3.5 py-2 text-xs font-semibold text-slate-700 shadow-2xs hover:bg-indigo-50 hover:text-indigo-700 hover:border-indigo-200 transition-colors cursor-pointer">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5m-13.5-9L12 3m0 0l4.5 4.5M12 3v13.5" />
                </svg>
                <span x-text="fileName ? 'Change Image' : 'Choose Image'"></span>
                <input type="file" name="{{ $name }}" accept=".jpg,.jpeg,.png,.webp,.ico"
                       @if($required) required @endif
                       @change="handleFile($event)" class="sr-only">
            </label>
            <p class="mt-1.5 text-[11px] text-slate-500 truncate" x-text="fileName || @js($hint)"></p>
        </div>
    </div>
</div>
