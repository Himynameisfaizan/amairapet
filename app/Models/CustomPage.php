<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CustomPage extends Model
{
    use SoftDeletes;

    protected $table = 'custom_pages';

    protected $fillable = [
        'page_title',
        'subtitle',
        'breadcrumb_title',
        'slug_url',
        'featured_image',
        'content',
        'meta_title',
        'meta_desc',
        'meta_key',
        'schema_markup',
        'status',
    ];

    protected $casts = [
        'status' => 'boolean',
    ];

    /**
     * Scope: only active published custom pages
     */
    public function scopeActive($query)
    {
        return $query->where('status', 1);
    }

    /**
     * Public SEO URL helper
     */
    public function getPublicUrlAttribute(): string
    {
        return url('/locations/' . $this->slug_url);
    }
}
