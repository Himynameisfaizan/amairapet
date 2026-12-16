<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;

class SeoMeta extends Model
{
    protected $table = 'meta';

    protected $fillable = [
        'page_name',
        'route_name',
        'page_url',
        'meta_title',
        'meta_key',
        'meta_desc',
        'og_image',
        'canonical_url',
        'robots',
        'schema_markup',
    ];

    public function getOgImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->og_image, 'uploads/seo');
    }
}
