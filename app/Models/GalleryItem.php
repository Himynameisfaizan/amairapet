<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class GalleryItem extends Model
{
    use SoftDeletes;

    protected $table = 'gallery';

    protected $primaryKey = 'ID';

    protected $fillable = [
        'image_name',
        'title',
        'alt_text',
        'image_path',
        'album',
        'display_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->image_path, 'uploads/gallery');
    }
}
