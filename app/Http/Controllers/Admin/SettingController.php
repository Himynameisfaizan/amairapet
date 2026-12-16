<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\SiteSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class SettingController extends Controller
{
    public function index(): View
    {
        $settings = SiteSetting::allCached();

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'contact_email' => ['nullable', 'email', 'max:191'],
            'contact_phone' => ['nullable', 'string', 'max:30'],
            'whatsapp_number' => ['nullable', 'string', 'max:30'],
            'working_hours' => ['nullable', 'string', 'max:150'],
            'address_primary' => ['nullable', 'string', 'max:500'],
            'google_map_embed' => ['nullable', 'string', 'max:1000'],
            'social_facebook' => ['nullable', 'url', 'max:255'],
            'social_instagram' => ['nullable', 'url', 'max:255'],
            'social_youtube' => ['nullable', 'url', 'max:255'],
            'social_twitter' => ['nullable', 'url', 'max:255'],
            'social_linkedin' => ['nullable', 'url', 'max:255'],
            'google_site_verification' => ['nullable', 'string', 'max:255'],
            'gtm_head_script' => ['nullable', 'string', 'max:4000'],
        ]);

        $groups = [
            'contact_email' => 'contact',
            'contact_phone' => 'contact',
            'whatsapp_number' => 'contact',
            'working_hours' => 'contact',
            'address_primary' => 'contact',
            'google_map_embed' => 'contact',
            'social_facebook' => 'social',
            'social_instagram' => 'social',
            'social_youtube' => 'social',
            'social_twitter' => 'social',
            'social_linkedin' => 'social',
            'google_site_verification' => 'seo',
        ];

        foreach ($groups as $key => $group) {
            SiteSetting::setValue($key, $validated[$key] ?? '', $group);
        }

        // Only Super Admin or users with `manage_scripts` can update raw GTM / analytics scripts
        if (auth('admin')->user()?->canModule('manage_scripts') && array_key_exists('gtm_head_script', $validated)) {
            SiteSetting::setValue('gtm_head_script', $validated['gtm_head_script'] ?? '', 'scripts', 'code');
        }

        // Keep legacy `contacts` table in sync if it exists so existing frontend works automatically
        if (Schema::hasTable('contacts')) {
            $contactRow = DB::table('contacts')->first();
            if ($contactRow) {
                DB::table('contacts')->where('id', $contactRow->id)->update([
                    'email' => $validated['contact_email'] ?? $contactRow->email,
                    'contact_email' => $validated['contact_email'] ?? $contactRow->contact_email,
                    'phone' => $validated['contact_phone'] ?? $contactRow->phone,
                    'wp_number' => substr((string) ($validated['whatsapp_number'] ?? $contactRow->wp_number), 0, 11),
                    'working_hours' => $validated['working_hours'] ?? $contactRow->working_hours,
                    'address' => $validated['address_primary'] ?? $contactRow->address,
                    'map' => $validated['google_map_embed'] ?? $contactRow->map,
                    'facebook' => $validated['social_facebook'] ?? $contactRow->facebook,
                    'instagram' => $validated['social_instagram'] ?? $contactRow->instagram,
                    'youtube' => $validated['social_youtube'] ?? $contactRow->youtube,
                    'twitter' => $validated['social_twitter'] ?? $contactRow->twitter,
                    'linkdin' => $validated['social_linkedin'] ?? $contactRow->linkdin,
                    'updated_at' => now(),
                ]);
            }
        }

        AdminAuditLog::record('settings_updated', null, SiteSetting::class);

        return back()->with('success', 'Site Settings successfully update ho gayi.');
    }
}
