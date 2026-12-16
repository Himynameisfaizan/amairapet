<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\SiteSetting;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class LogoController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allCached();

        return view('admin.logos.index', compact('settings'));
    }

    public function update(Request $request, SecureUploadService $uploader): RedirectResponse
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $validated = $request->validate([
            'site_name' => ['required', 'string', 'max:120'],
            'site_tagline' => ['nullable', 'string', 'max:255'],
            'primary_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'accent_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'header_logo' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'footer_logo' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'mobile_logo' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'favicon' => ['nullable', 'image', "mimes:{$mimes},ico", 'max:1024'],
        ]);

        SiteSetting::setValue('site_name', $validated['site_name'], 'branding');
        SiteSetting::setValue('site_tagline', $validated['site_tagline'] ?? '', 'branding');
        if (! empty($validated['primary_color'])) {
            SiteSetting::setValue('primary_color', $validated['primary_color'], 'branding');
        }
        if (! empty($validated['accent_color'])) {
            SiteSetting::setValue('accent_color', $validated['accent_color'], 'branding');
        }

        $logoSlots = [
            'header_logo' => 'header',
            'footer_logo' => 'footer',
            'mobile_logo' => 'mobile',
            'favicon' => 'favicon',
        ];

        $updatedSlots = [];

        foreach ($logoSlots as $inputKey => $legacyLocation) {
            if ($request->hasFile($inputKey)) {
                $old = SiteSetting::getValue($inputKey);
                $uploader->deleteFile($old);

                $maxWidth = $inputKey === 'favicon' ? 256 : 800;
                $path = $uploader->uploadImage($request->file($inputKey), 'uploads/logos', $maxWidth);

                SiteSetting::setValue($inputKey, $path, 'branding', 'image');
                $updatedSlots[] = $inputKey;

                // Keep legacy `logos` table synced if present
                if (Schema::hasTable('logos')) {
                    DB::table('logos')->where('location', $legacyLocation)->update(['is_active' => 0]);
                    DB::table('logos')->insert([
                        'logo_path' => $path,
                        'location' => $legacyLocation,
                        'is_active' => 1,
                        'uploaded_at' => now(),
                    ]);
                }
            }
        }

        AdminAuditLog::record('logos_updated', null, SiteSetting::class, null, null, [
            'site_name' => $validated['site_name'],
            'updated_logos' => $updatedSlots,
        ]);

        return back()->with('success', 'Logos & Branding successfully update ho gaye.');
    }
}
