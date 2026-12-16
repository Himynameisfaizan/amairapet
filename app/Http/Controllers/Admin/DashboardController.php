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
        $galleryCount = $this->safeCount('gallery');
        if ($galleryCount === 0 && Schema::hasTable('gallery_items')) {
            $galleryCount = $this->safeCount('gallery_items');
        }

        $stats = [
            'products' => $this->safeCount('products'),
            'products_active' => $this->safeCount('products', ['status' => 1]),
            'categories' => $this->safeCount('categories'),
            'blogs' => $this->safeCount('blogs'),
            'gallery' => $galleryCount,
            'banners' => $this->safeCount('banners'),
            'testimonials' => $this->safeCount('testimonials'),
            'faqs' => $this->safeCount('faqs'),
            'inquiries_total' => $this->safeCount('inquiries'),
            'inquiries_unread' => $this->safeUnreadInquiries(),
        ];

        $recentInquiries = Schema::hasTable('inquiries')
            ? DB::table('inquiries')
                ->when(Schema::hasColumn('inquiries', 'deleted_at'), fn ($q) => $q->whereNull('deleted_at'))
                ->orderByDesc('id')
                ->limit(6)
                ->get()
            : collect();

        $recentLogs = Schema::hasTable('admin_audit_logs')
            ? AdminAuditLog::with('admin:id,name,email')->orderByDesc('id')->limit(7)->get()
            : collect();

        $topCategories = Schema::hasTable('categories') && Schema::hasTable('products')
            ? DB::table('categories')
                ->leftJoin('products', 'products.category_id', '=', 'categories.id')
                ->select('categories.categories as name', DB::raw('COUNT(products.id) as total'))
                ->when(Schema::hasColumn('categories', 'deleted_at'), fn ($q) => $q->whereNull('categories.deleted_at'))
                ->groupBy('categories.id', 'categories.categories')
                ->orderByDesc('total')
                ->limit(6)
                ->get()
            : collect();

        return view('admin.dashboard', compact('stats', 'recentInquiries', 'recentLogs', 'topCategories'));
    }

    private function safeCount(string $table, array $where = []): int
    {
        if (! Schema::hasTable($table)) {
            return 0;
        }

        $query = DB::table($table);
        if (Schema::hasColumn($table, 'deleted_at')) {
            $query->whereNull('deleted_at');
        }

        foreach ($where as $col => $val) {
            if (Schema::hasColumn($table, $col)) {
                $query->where($col, $val);
            }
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

        return $query->where(function ($q) {
            $q->where('status', 0)
                ->orWhere('status', 'new')
                ->orWhereNull('status');
        })->count();
    }
}
