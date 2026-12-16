<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;

class AboutUs extends Model
{
    protected $table = 'about_us';

    protected $fillable = [
        'title',
        'subtitle',
        'short_description',
        'content',
        'image1',
        'image2',
        'image3',
        'cta_text',
        'cta_link',
        'highlights',
        'meta_title',
        'meta_key',
        'meta_desc',
        'schema_markup',
    ];

    protected function casts(): array
    {
        return [
            'highlights' => 'array',
        ];
    }

    public function imageUrl(string $field = 'image1'): ?string
    {
        return MediaHelper::url($this->{$field}, 'uploads/about_us');
    }
}
