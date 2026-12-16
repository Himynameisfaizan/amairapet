<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use App\Models\Inquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class InquiryController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->input('search', ''));
        $status = $request->input('status');

        $inquiries = Inquiry::query()
            ->when($search !== '', fn ($q) => $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('subject', 'like', "%{$search}%");
            }))
            ->when($status !== null && $status !== '', fn ($q) => $q->where('status', (int) $status))
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.inquiries.index', compact('inquiries', 'search', 'status'));
    }

    public function updateStatus(Request $request, Inquiry $inquiry): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'integer', 'in:0,1,2,3,4'],
            'admin_notes' => ['nullable', 'string', 'max:2000'],
        ]);

        $inquiry->update([
            'status' => $validated['status'],
            'admin_notes' => $validated['admin_notes'] ?? $inquiry->admin_notes,
            'read_at' => $inquiry->read_at ?? now(),
            'read_by' => auth('admin')->id(),
        ]);

        AdminAuditLog::record('inquiry_updated', null, Inquiry::class, $inquiry->id, null, [
            'status' => $validated['status'],
        ]);

        return back()->with('success', 'Inquiry status update ho gaya.');
    }

    public function destroy(Inquiry $inquiry): RedirectResponse
    {
        $id = $inquiry->id;
        $inquiry->delete();

        AdminAuditLog::record('inquiry_deleted', null, Inquiry::class, $id);

        return back()->with('success', 'Inquiry delete ho gayi.');
    }

    public function exportCsv(): StreamedResponse
    {
        $filename = 'inquiries_' . now()->format('Y-m-d_His') . '.csv';

        return response()->streamDownload(function () {
            $out = fopen('php://output', 'w');
            fputcsv($out, ['ID', 'Name', 'Email', 'Phone', 'Subject', 'Message', 'Status', 'Created At']);

            Inquiry::orderByDesc('id')->chunk(200, function ($rows) use ($out) {
                foreach ($rows as $row) {
                    fputcsv($out, [
                        $row->id,
                        $row->name,
                        $row->email,
                        $row->phone,
                        $row->subject,
                        $row->message,
                        $row->status_label,
                        $row->created_at?->format('Y-m-d H:i:s'),
                    ]);
                }
            });

            fclose($out);
        }, $filename, ['Content-Type' => 'text/csv']);
    }
}
