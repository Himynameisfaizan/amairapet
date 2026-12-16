<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Testimonial;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TestimonialController extends Controller
{
    public function index(): View
    {
        $testimonials = Testimonial::orderBy('display_order')->orderByDesc('id')->paginate(12);

        return view('admin.testimonials.index', compact('testimonials'));
    }

    public function create(): View
    {
        return view('admin.testimonials.form', ['testimonial' => new Testimonial(['rating' => 5, 'is_verified' => true, 'status' => true])]);
    }

    public function store(Request $request, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateTestimonial($request);

        if ($request->hasFile('avatar')) {
            $data['avatar'] = $uploader->uploadImage($request->file('avatar'), 'uploads/testimonials', 400);
        }

        $testimonial = Testimonial::create($data);
        AdminAuditLog::record('testimonial_created', null, Testimonial::class, $testimonial->id);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial add ho gaya.');
    }

    public function edit(Testimonial $testimonial): View
    {
        return view('admin.testimonials.form', compact('testimonial'));
    }

    public function update(Request $request, Testimonial $testimonial, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateTestimonial($request);

        if ($request->hasFile('avatar')) {
            $uploader->deleteFile($testimonial->avatar);
            $data['avatar'] = $uploader->uploadImage($request->file('avatar'), 'uploads/testimonials', 400);
        }

        $testimonial->update($data);
        AdminAuditLog::record('testimonial_updated', null, Testimonial::class, $testimonial->id);

        return redirect()->route('admin.testimonials.index')->with('success', 'Testimonial update ho gaya.');
    }

    public function destroy(Testimonial $testimonial, SecureUploadService $uploader): RedirectResponse
    {
        $id = $testimonial->id;
        $uploader->deleteFile($testimonial->avatar);
        $testimonial->delete();

        AdminAuditLog::record('testimonial_deleted', null, Testimonial::class, $id);

        return back()->with('success', 'Testimonial delete ho gaya.');
    }

    private function validateTestimonial(Request $request): array
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $validated = $request->validate([
            'client_name' => ['required', 'string', 'max:150'],
            'designation' => ['nullable', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'review' => ['required', 'string', 'max:2000'],
            'source' => ['required', 'in:google,website,instagram,video'],
            'video_url' => ['nullable', 'url', 'max:500'],
            'avatar' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'is_verified' => ['nullable', 'boolean'],
            'is_featured' => ['nullable', 'boolean'],
            'status' => ['nullable', 'boolean'],
        ]);

        unset($validated['avatar']);
        $validated['is_verified'] = $request->boolean('is_verified', true);
        $validated['is_featured'] = $request->boolean('is_featured', false);
        $validated['status'] = $request->boolean('status', true);
        $validated['display_order'] = (int) ($validated['display_order'] ?? 0);

        return $validated;
    }
}
