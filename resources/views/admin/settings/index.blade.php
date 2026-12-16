@extends('admin.layouts.app')

@section('title', 'Site Settings')
@section('page_title', 'Contact, Social Media & Site Settings')

@section('content')
    <div class="max-w-5xl">
        <form method="POST" action="{{ route('admin.settings.update') }}" class="space-y-6">
            @csrf
            @method('PUT')

            {{-- Contact Info --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-5">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">Business Contact Details</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Contact Email</label>
                        <input type="email" name="contact_email" value="{{ old('contact_email', $settings['contact_email'] ?? '') }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Phone Number</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $settings['contact_phone'] ?? '') }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">WhatsApp Number</label>
                        <input type="text" name="whatsapp_number" value="{{ old('whatsapp_number', $settings['whatsapp_number'] ?? '') }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Working Hours</label>
                        <input type="text" name="working_hours" value="{{ old('working_hours', $settings['working_hours'] ?? '') }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm focus:border-indigo-500 focus:outline-none">
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Primary Address</label>
                    <textarea name="address_primary" rows="2" class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">{{ old('address_primary', $settings['address_primary'] ?? '') }}</textarea>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Google Maps Embed URL</label>
                    <input type="text" name="google_map_embed" value="{{ old('google_map_embed', $settings['google_map_embed'] ?? '') }}"
                           class="w-full rounded-xl border border-slate-200 px-4 py-2.5 font-mono text-xs">
                </div>
            </div>

            {{-- Social Media Links --}}
            <div class="rounded-2xl border border-slate-200/80 bg-white p-6 shadow-2xs space-y-4">
                <h3 class="text-sm font-bold text-slate-900 border-b border-slate-100 pb-3">Social Media Profiles</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    @foreach (['social_facebook' => 'Facebook URL', 'social_instagram' => 'Instagram URL', 'social_youtube' => 'YouTube URL', 'social_twitter' => 'X / Twitter URL', 'social_linkedin' => 'LinkedIn URL'] as $key => $lbl)
                        <div>
                            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">{{ $lbl }}</label>
                            <input type="url" name="{{ $key }}" value="{{ old($key, $settings[$key] ?? '') }}" placeholder="https://..."
                                   class="w-full rounded-xl border border-slate-200 px-4 py-2.5 text-sm">
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Super Admin Only Scripts --}}
            @if (auth('admin')->user()?->canModule('manage_scripts'))
                <div class="rounded-2xl border border-amber-200/80 bg-white p-6 shadow-2xs space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                        <h3 class="text-sm font-bold text-slate-900">Verification &amp; Analytics Scripts</h3>
                        <span class="rounded-full bg-amber-50 px-2.5 py-0.5 text-[10px] font-bold text-amber-700 uppercase">Super Admin Only</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">Google Site Verification Code</label>
                        <input type="text" name="google_site_verification" value="{{ old('google_site_verification', $settings['google_site_verification'] ?? '') }}"
                               class="w-full rounded-xl border border-slate-200 px-4 py-2.5 font-mono text-xs">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold uppercase tracking-wider text-slate-600 mb-1.5">GTM / Analytics Head Script</label>
                        <textarea name="gtm_head_script" rows="4"
                                  class="w-full rounded-xl border border-slate-200 bg-slate-950 text-emerald-300 font-mono text-xs px-4 py-3">{{ old('gtm_head_script', $settings['gtm_head_script'] ?? '') }}</textarea>
                    </div>
                </div>
            @endif

            <div class="flex justify-end">
                <button type="submit"
                        class="rounded-xl bg-indigo-600 hover:bg-indigo-700 px-6 py-3 text-sm font-semibold text-white shadow-md shadow-indigo-600/20 cursor-pointer">
                    Save All Settings
                </button>
            </div>
        </form>
    </div>
@endsection
