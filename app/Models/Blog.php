<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Blog extends Model
{
    use SoftDeletes;

    protected $table = 'blogs';

    protected $primaryKey = 'blog_id';

    protected $fillable = [
        'title',
        'slug',
        'author',
        'image',
        'excerpt',
        'description',
        'meta_title',
        'meta_desc',
        'meta_key',
        'schema_markup',
        'status',
        'published_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'published_at' => 'datetime',
        ];
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->image, 'admin/assets/img/uploads/blogs');
    }
}
