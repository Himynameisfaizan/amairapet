<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminAuditLog;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'products' => $this->safeCount('products'),
            'categories' => $this->safeCount('categories'),
            'blogs' => $this->safeCount('blogs'),
            'gallery' => Schema::hasTable('gallery_items')
                ? $this->safeCount('gallery_items')
                : $this->safeCount('gallery'),
            'testimonials' => $this->safeCount('testimonials'),
            'faqs' => $this->safeCount('faqs'),
            'inquiries_total' => $this->safeCount('inquiries'),
            'inquiries_unread' => $this->safeUnreadInquiries(),
        ];

        $recentInquiries = Schema::hasTable('inquiries')
            ? DB::table('inquiries')->orderByDesc('id')->limit(6)->get()
            : collect();

        $recentLogs = Schema::hasTable('admin_audit_logs')
            ? AdminAuditLog::with('admin:id,name,email')->orderByDesc('id')->limit(8)->get()
            : collect();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentLogs'));
    }

    private function safeCount(string $table): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);
        if (Schema::hasColumn($table, 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        return $query->count();
    }

    private function safeUnreadInquiries(): int
    {
        if (! Schema::hasTable('inquiries')) {
            return 0;
        }

        $query = DB::table('inquiries');
        if (Schema::hasColumn('inquiries', 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        // Works for both numeric (0 = New) and enum ('new') inquiry status schemas
        return $query->where(function ($q) {
            $q->where('status', 0)
                ->orWhere('status', 'new')
                ->orWhereNull('status');
        })->count();
    }
}
