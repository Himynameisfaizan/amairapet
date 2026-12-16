<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class AboutSection extends Model
{
    use SoftDeletes;

    protected $table = 'about_sections';

    protected $fillable = [
        'title',
        'subtitle',
        'content',
        'image_url',
        'section_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'section_order' => 'integer',
        ];
    }

    public function getPreviewUrlAttribute(): ?string
    {
        return MediaHelper::url($this->image_url, 'uploads/about_us');
    }
}
