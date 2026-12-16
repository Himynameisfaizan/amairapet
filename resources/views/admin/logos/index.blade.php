@extends('admin.layouts.app')

@section('title', 'Logos & Branding')
@section('page_title', 'Logos & Brand Identity')

@section('content')
    <div class="max-w-5xl">
        <div class="mb-6">
            <h2 class="text-lg font-bold text-slate-900">Website Logos &amp; Brand Colors</h2>
            <p class="text-xs text-slate-500 mt-0.5">Header logo, footer logo, mobile logo, favicon aur client brand colors yahan se update karein.</p>
        </div>

        <form method="POST" action="{{ route('admin.logos.update') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Brand Details --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">Brand Details</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Website / Brand Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="site_name" value="{{ old('site_name', $settings['site_name'] ?? config('cms.brand_name')) }}" required
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Tagline</label>
                        <input type="text" name="site_tagline" value="{{ old('site_tagline', $settings['site_tagline'] ?? '') }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-4 focus:ring-indigo-500/10">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Primary Brand Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="primary_color" value="{{ old('primary_color', $settings['primary_color'] ?? '#4f46e5') }}"
                                   class="h-10 w-14 rounded-xl border border-slate-200 cursor-pointer">
                            <span class="text-xs font-mono text-slate-500">{{ old('primary_color', $settings['primary_color'] ?? '#4f46e5') }}</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Accent Color</label>
                        <div class="flex items-center gap-3">
                            <input type="color" name="accent_color" value="{{ old('accent_color', $settings['accent_color'] ?? '#f59e0b') }}"
                                   class="h-10 w-14 rounded-xl border border-slate-200 cursor-pointer">
                            <span class="text-xs font-mono text-slate-500">{{ old('accent_color', $settings['accent_color'] ?? '#f59e0b') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Logo Uploads Grid --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3 mb-5">Logo Assets</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <x-admin.image-upload
                        name="header_logo"
                        label="Header Logo (Light Background)"
                        :current="\App\Services\MediaHelper::url($settings['header_logo'] ?? null)"
                        hint="Recommended: PNG / WEBP transparent (e.g. 240x70px)" />

                    <x-admin.image-upload
                        name="footer_logo"
                        label="Footer Logo (Dark Background)"
                        :current="\App\Services\MediaHelper::url($settings['footer_logo'] ?? null)"
                        hint="Recommended: Light/White PNG or WEBP" />

                    <x-admin.image-upload
                        name="mobile_logo"
                        label="Mobile Header Logo (Optional)"
                        :current="\App\Services\MediaHelper::url($settings['mobile_logo'] ?? null)"
                        hint="Compact horizontal logo for mobile navbar" />

                    <x-admin.image-upload
                        name="favicon"
                        label="Browser Favicon"
                        :current="\App\Services\MediaHelper::url($settings['favicon'] ?? null)"
                        hint="Square 64x64 or 128x128 PNG / WEBP / ICO" />
                </div>
            </div>

            <div class="flex justify-end">
                <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-600/20 transition-all hover:-translate-y-0.5 cursor-pointer">
                    Save Logos &amp; Branding
                </button>
            </div>
        </form>
    </div>
@endsection
