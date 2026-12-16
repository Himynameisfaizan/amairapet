<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\GalleryItem;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GalleryController extends Controller
{
    public function index(Request $request): View
    {
        $album = $request->string('album')->toString();

        $items = GalleryItem::query()
            ->when($album !== '', fn ($q) => $q->where('album', $album))
            ->orderBy('display_order')
            ->orderByDesc('ID')
            ->paginate(24)
            ->withQueryString();

        $albums = GalleryItem::query()->distinct()->pluck('album')->filter()->values();

        return view('admin.gallery.index', compact('items', 'albums', 'album'));
    }

    public function store(Request $request, SecureUploadService $uploader): RedirectResponse
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $validated = $request->validate([
            'images' => ['required', 'array', 'min:1', 'max:20'],
            'images.*' => ['required', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'album' => ['required', 'string', 'max:80'],
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
        ]);

        $uploadedCount = 0;
        foreach ($request->file('images') as $file) {
            $path = $uploader->uploadImage($file, 'uploads/gallery', 1600);
            $origName = pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME);

            GalleryItem::create([
                'image_name' => $file->getClientOriginalName(),
                'title' => $validated['title'] ?: $origName,
                'alt_text' => $validated['alt_text'] ?: $origName,
                'image_path' => $path,
                'album' => $validated['album'],
                'display_order' => 0,
                'status' => 1,
            ]);

            $uploadedCount++;
        }

        AdminAuditLog::record('gallery_uploaded', null, GalleryItem::class, null, null, [
            'count' => $uploadedCount,
            'album' => $validated['album'],
        ]);

        return back()->with('success', "{$uploadedCount} image(s) safely gallery mein upload ho gayi.");
    }

    public function update(Request $request, int $id): RedirectResponse
    {
        $item = GalleryItem::findOrFail($id);

        $validated = $request->validate([
            'title' => ['nullable', 'string', 'max:255'],
            'alt_text' => ['nullable', 'string', 'max:255'],
            'album' => ['required', 'string', 'max:80'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
        ]);

        $item->update([
            'title' => $validated['title'] ?? $item->title,
            'alt_text' => $validated['alt_text'] ?? $item->alt_text,
            'album' => $validated['album'],
            'display_order' => (int) ($validated['display_order'] ?? 0),
            'status' => $request->boolean('status', true),
        ]);

        AdminAuditLog::record('gallery_updated', null, GalleryItem::class, $item->getKey());

        return back()->with('success', 'Gallery image details update ho gayi.');
    }

    public function destroy(int $id, SecureUploadService $uploader): RedirectResponse
    {
        $item = GalleryItem::findOrFail($id);
        $uploader->deleteFile($item->image_path);
        $item->delete();

        AdminAuditLog::record('gallery_deleted', null, GalleryItem::class, $id);

        return back()->with('success', 'Gallery image delete ho gayi.');
    }
}
