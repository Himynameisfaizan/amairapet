<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Inquiry extends Model
{
    use SoftDeletes;

    protected $table = 'inquiries';

    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'product_id',
        'message',
        'source_page',
        'ip_address',
        'status',
        'read_at',
        'read_by',
        'admin_notes',
    ];

    protected function casts(): array
    {
        return [
            'read_at' => 'datetime',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return match ((string) $this->status) {
            '0', 'new', '' => 'New',
            '1', 'read' => 'Read',
            '2', 'contacted' => 'Contacted',
            '3', 'converted' => 'Converted',
            '4', 'spam' => 'Spam',
            default => ucfirst((string) $this->status),
        };
    }

    public function getStatusColorAttribute(): string
    {
        return match ((string) $this->status) {
            '0', 'new', '' => 'bg-indigo-50 text-indigo-700 ring-indigo-600/20',
            '1', 'read' => 'bg-sky-50 text-sky-700 ring-sky-600/20',
            '2', 'contacted' => 'bg-amber-50 text-amber-700 ring-amber-600/20',
            '3', 'converted' => 'bg-emerald-50 text-emerald-700 ring-emerald-600/20',
            '4', 'spam' => 'bg-rose-50 text-rose-700 ring-rose-600/20',
            default => 'bg-slate-50 text-slate-700 ring-slate-600/20',
        };
    }
}
