<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Blog;
use App\Services\HtmlSanitizerService;
use App\Services\SecureUploadService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BlogController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status');

        $blogs = Blog::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('title', 'like', "%{$search}%")
                    ->orWhere('slug', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            }))
            ->when($status !== null && $status !== '', fn ($q) => $q->where('status', (int) $status))
            ->orderByDesc('blog_id')
            ->paginate(12)
            ->withQueryString();

        return view('admin.blogs.index', compact('blogs', 'search', 'status'));
    }

    public function create(): View
    {
        return view('admin.blogs.form', ['blog' => new Blog()]);
    }

    public function store(Request $request, HtmlSanitizerService $sanitizer, SecureUploadService $uploader): RedirectResponse
    {
        $data = $this->validateBlog($request, null, $sanitizer);

        if ($request->hasFile('image')) {
            $data['image'] = $uploader->uploadImage($request->file('image'), 'uploads/blogs', 1400);
        }

        $blog = Blog::create($data);
        AdminAuditLog::record('blog_created', null, Blog::class, $blog->blog_id);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post successfully publish ho gaya.');
    }

    public function edit(int $id): View
    {
        $blog = Blog::findOrFail($id);

        return view('admin.blogs.form', compact('blog'));
    }

    public function update(Request $request, int $id, HtmlSanitizerService $sanitizer, SecureUploadService $uploader): RedirectResponse
    {
        $blog = Blog::findOrFail($id);
        $data = $this->validateBlog($request, $blog->blog_id, $sanitizer);

        if ($request->hasFile('image')) {
            $uploader->deleteFile($blog->image);
            $data['image'] = $uploader->uploadImage($request->file('image'), 'uploads/blogs', 1400);
        }

        $blog->update($data);
        AdminAuditLog::record('blog_updated', null, Blog::class, $blog->blog_id);

        return redirect()->route('admin.blogs.index')->with('success', 'Blog post update ho gaya.');
    }

    public function destroy(int $id, SecureUploadService $uploader): RedirectResponse
    {
        $blog = Blog::findOrFail($id);
        $uploader->deleteFile($blog->image);
        $blog->delete();

        AdminAuditLog::record('blog_deleted', null, Blog::class, $id);

        return back()->with('success', 'Blog post delete ho gaya.');
    }

    private function validateBlog(Request $request, ?int $ignoreId, HtmlSanitizerService $sanitizer): array
    {
        $mimes = implode(',', config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']));
        $maxKb = (int) config('cms.security.max_image_kb', 3072);

        $slug = Str::slug((string) ($request->input('slug') ?: $request->input('title')));
        $request->merge(['slug' => $slug]);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('blogs', 'slug')->ignore($ignoreId, 'blog_id'),
            ],
            'author' => ['nullable', 'string', 'max:100'],
            'excerpt' => ['nullable', 'string', 'max:1000'],
            'description' => ['required', 'string'],
            'image' => ['nullable', 'image', "mimes:{$mimes}", "max:{$maxKb}"],
            'status' => ['nullable', 'boolean'],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_desc' => ['nullable', 'string', 'max:500'],
            'meta_key' => ['nullable', 'string', 'max:1000'],
            'schema_markup' => ['nullable', 'json'],
        ], [
            'schema_markup.json' => 'Schema markup valid JSON hona chahiye.',
        ]);

        unset($validated['image']);
        $validated['author'] = $validated['author'] ?: (auth('admin')->user()?->name ?? 'Admin');
        $validated['description'] = $sanitizer->clean($validated['description']);
        $validated['status'] = $request->boolean('status', true);
        $validated['published_at'] = $validated['published_at'] ?? now();

        return $validated;
    }
}
