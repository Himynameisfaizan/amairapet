<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Banner;
use App\Models\HeroSection;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class BannerController extends Controller
{
    public function index(): View
    {
        $hero = Schema::hasTable('hero_section') ? HeroSection::first() : null;
        $banners = Banner::orderBy('display_order')->orderByDesc('id')->get();

        return view('admin.banners.index', compact('hero', 'banners'));
    }

    public function updateHero(Request $request, SecureUploadService $uploader): RedirectResponse
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:2000'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'button_link' => ['nullable', 'string', 'max:255'],
            'image' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'mobile_image' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
        ]);

        $hero = HeroSection::first() ?? new HeroSection();
        $hero->fill([
            'title' => $validated['title'],
            'subtitle' => $validated['subtitle'] ?? null,
            'description' => $validated['description'],
            'button_text' => $validated['button_text'] ?? 'Explore Now',
            'button_link' => $validated['button_link'] ?? '#breeds',
            'status' => 1,
        ]);

        if ($request->hasFile('image')) {
            $uploader->deleteFile($hero->image_url);
            $hero->image_url = $uploader->uploadImage($request->file('image'), 'uploads/hero', 1920);
        }

        if ($request->hasFile('mobile_image')) {
            $uploader->deleteFile($hero->mobile_image_url);
            $hero->mobile_image_url = $uploader->uploadImage($request->file('mobile_image'), 'uploads/hero', 900);
        }

        $hero->save();

        AdminAuditLog::record('hero_updated', null, HeroSection::class, $hero->id);

        return back()->with('success', 'Main Hero Section update ho gaya.');
    }

    public function create(): View
    {
        return view('admin.banners.form', ['banner' => new Banner()]);
    }

    public function store(Request $request, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateBanner($request, true);
        $data['banner_path'] = $uploader->uploadImage($request->file('banner_image'), 'uploads/banners', 1920);

        if ($request->hasFile('mobile_banner_image')) {
            $data['mobile_banner_path'] = $uploader->uploadImage($request->file('mobile_banner_image'), 'uploads/banners', 900);
        }

        $banner = Banner::create($data);
        AdminAuditLog::record('banner_created', null, Banner::class, $banner->id);

        return redirect()->route('admin.banners.index')->with('success', 'Banner successfully add ho gaya.');
    }

    public function edit(Banner $banner): View
    {
        return view('admin.banners.form', compact('banner'));
    }

    public function update(Request $request, Banner $banner, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateBanner($request, false);

        if ($request->hasFile('banner_image')) {
            $uploader->deleteFile($banner->banner_path);
            $data['banner_path'] = $uploader->uploadImage($request->file('banner_image'), 'uploads/banners', 1920);
        }

        if ($request->hasFile('mobile_banner_image')) {
            $uploader->deleteFile($banner->mobile_banner_path);
            $data['mobile_banner_path'] = $uploader->uploadImage($request->file('mobile_banner_image'), 'uploads/banners', 900);
        }

        $banner->update($data);
        AdminAuditLog::record('banner_updated', null, Banner::class, $banner->id);

        return redirect()->route('admin.banners.index')->with('success', 'Banner update ho gaya.');
    }

    public function destroy(Banner $banner, SecureUploadService $uploader): RedirectResponse
    {
        $bannerId = $banner->id;
        $uploader->deleteFile($banner->banner_path);
        $uploader->deleteFile($banner->mobile_banner_path);
        $banner->delete();

        AdminAuditLog::record('banner_deleted', null, Banner::class, $bannerId);

        return back()->with('success', 'Banner delete ho gaya.');
    }

    private function validateBanner(Request $request, bool $isCreate): array
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $validated = $request->validate([
            'placement' => ['required', 'in:hero,slider,promo'],
            'title' => ['required', 'string', 'max:150'],
            'subtitle' => ['nullable', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'button_text' => ['nullable', 'string', 'max:100'],
            'link_url' => ['nullable', 'string', 'max:255'],
            'display_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'status' => ['nullable', 'boolean'],
            'banner_image' => [$isCreate ? 'required' : 'nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'mobile_banner_image' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
        ]);

        unset($validated['banner_image'], $validated['mobile_banner_image']);
        $validated['status'] = $request->boolean('status', true);
        $validated['display_order'] = (int) ($validated['display_order'] ?? 0);

        return $validated;
    }
}
