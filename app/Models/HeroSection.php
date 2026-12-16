<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;

class HeroSection extends Model
{
    protected $table = 'hero_section';

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'button_text',
        'button_link',
        'image_url',
        'mobile_image_url',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
        ];
    }

    public function getDesktopPreviewUrlAttribute(): ?string
    {
        return MediaHelper::url($this->image_url, 'uploads');
    }

    public function getMobilePreviewUrlAttribute(): ?string
    {
        return MediaHelper::url($this->mobile_image_url, 'uploads');
    }
}
