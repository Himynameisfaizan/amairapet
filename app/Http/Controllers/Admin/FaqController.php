<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Faq;
use App\Services\HtmlSanitizerService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class FaqController extends Controller
{
    public function index(Request $request): View
    {
        $category = trim((string) $request->input('category', ''));

        $faqs = Faq::query()
            ->when($category !== '', fn ($q) => $q->where('category', $category))
            ->orderBy('display_order')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.faqs.index', compact('faqs', 'category'));
    }

    public function create(): View
    {
        return view('admin.faqs.form', ['faq' => new Faq(['category' => 'general', 'status' => true])]);
    }

    public function store(Request $request, HtmlSanitizerService $sanitizer): RedirectResponse
    {
        $data = $this->validateFaq($request, $sanitizer);
        $faq = Faq::create($data);

        AdminAuditLog::record('faq_created', null, Faq::class, $faq->id);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ add ho gaya.');
    }

    public function edit(Faq $faq): View
    {
        return view('admin.faqs.form', compact('faq'));
    }

    public function update(Request $request, Faq $faq, HtmlSanitizerService $sanitizer): RedirectResponse
    {
        $data = $this->validateFaq($request, $sanitizer);
        $faq->update($data);

        AdminAuditLog::record('faq_updated', null, Faq::class, $faq->id);

        return redirect()->route('admin.faqs.index')->with('success', 'FAQ update ho gaya.');
    }

    public function destroy(Faq $faq): RedirectResponse
    {
        $id = $faq->id;
        $faq->delete();

        AdminAuditLog::record('faq_deleted', null, Faq::class, $id);

        return back()->with('success', 'FAQ delete ho gaya.');
    }

    private function validateFaq(Request $request, HtmlSanitizerService $sanitizer): array
    {
        $validated = $request->validate([
            'question' => ['required', 'string', 'max:500'],
            'answer' => ['required', 'string'],
            'category' => ['required', 'string', 'max:100'],
            'display_order' => ['nullable', 'integer', 'min:0'],
            'status' => ['nullable', 'boolean'],
        ]);

        $validated['answer'] = $sanitizer->clean($validated['answer']);
        $validated['status'] = $request->boolean('status', true);
        $validated['display_order'] = (int) ($validated['display_order'] ?? 0);

        return $validated;
    }
}
