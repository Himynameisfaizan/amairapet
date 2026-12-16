<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AboutSection;
use App\Models\AboutUs;
use App\Models\AdminAuditLog;
use App\Services\HtmlSanitizerService;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function edit(): View
    {
        $about = AboutUs::first() ?? new AboutUs();
        $sections = AboutSection::orderBy('section_order')->orderBy('id')->get();

        return view('admin.about.edit', compact('about', 'sections'));
    }

    public function update(Request $request, HtmlSanitizerService $sanitizer, SecureUploadService $uploader): RedirectResponse
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string', 'max:1500'],
            'content' => ['required', 'string'],
            'cta_text' => ['nullable', 'string', 'max:100'],
            'cta_link' => ['nullable', 'string', 'max:255'],
            'image1' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'image2' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'image3' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_desc' => ['nullable', 'string', 'max:500'],
            'meta_key' => ['nullable', 'string', 'max:1000'],
            'schema_markup' => ['nullable', 'json'],
        ], [
            'schema_markup.json' => 'Schema markup valid JSON format mein hona chahiye.',
        ]);

        $about = AboutUs::first() ?? new AboutUs();

        $about->fill([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'short_description' => $validated['short_description'] ?? null,
            'content' => $sanitizer->clean($validated['content']),
            'cta_text' => $validated['cta_text'] ?? null,
            'cta_link' => $validated['cta_link'] ?? null,
            'meta_title' => $validated['meta_title'] ?? null,
            'meta_desc' => $validated['meta_desc'] ?? null,
            'meta_key' => $validated['meta_key'] ?? null,
            'schema_markup' => $validated['schema_markup'] ?? null,
        ]);

        foreach (['image1', 'image2', 'image3'] as $imgField) {
            if ($request->hasFile($imgField)) {
                $uploader->deleteFile($about->{$imgField});
                $about->{$imgField} = $uploader->uploadImage($request->file($imgField), 'uploads/about_us', 1400);
            }
        }

        $about->save();
        AdminAuditLog::record('about_updated', null, AboutUs::class, $about->id);

        return back()->with('success', 'About Us content securely save ho gaya.');
    }

    public function storeSection(Request $request, HtmlSanitizerService $sanitizer, SecureUploadService $uploader): RedirectResponse
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'content' => ['required', 'string'],
            'section_order' => ['nullable', 'integer', 'min:0'],
            'image' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
        ]);

        $path = $request->hasFile('image')
            ? $uploader->uploadImage($request->file('image'), 'uploads/about_us', 1200)
            : null;

        $section = AboutSection::create([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'content' => $sanitizer->clean($validated['content']),
            'image_url' => $path,
            'section_order' => (int) ($validated['section_order'] ?? 0),
            'status' => 1,
        ]);

        AdminAuditLog::record('about_section_created', null, AboutSection::class, $section->id);

        return back()->with('success', 'About section add ho gaya.');
    }

    public function destroySection(AboutSection $section, SecureUploadService $uploader): RedirectResponse
    {
        $id = $section->id;
        $uploader->deleteFile($section->image_url);
        $section->delete();

        AdminAuditLog::record('about_section_deleted', null, AboutSection::class, $id);

        return back()->with('success', 'About section delete ho gaya.');
    }
}
