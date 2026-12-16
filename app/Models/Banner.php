<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Banner extends Model
{
    use SoftDeletes;

    protected $table = 'banners';

    protected $fillable = [
        'placement',
        'banner_path',
        'mobile_banner_path',
        'title',
        'subtitle',
        'description',
        'button_text',
        'link_url',
        'status',
        'display_order',
        'start_date',
        'end_date',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'display_order' => 'integer',
            'start_date' => 'datetime',
            'end_date' => 'datetime',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->banner_path, 'uploads/banners');
    }

    public function getMobileImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->mobile_banner_path, 'uploads/banners');
    }
}
