<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Category extends Model
{
    use SoftDeletes;

    protected $table = 'categories';

    protected $fillable = [
        'parent_id',
        'cate_id',
        'categories',
        'description',
        'slug_url',
        'image',
        'display_order',
        'status',
        'meta_title',
        'meta_desc',
        'meta_key',
        'schema_markup',
        'added_on',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'display_order' => 'integer',
        ];
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(self::class, 'parent_id');
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class, 'category_id');
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->image, 'admin/assets/img/uploads/categories');
    }
}
