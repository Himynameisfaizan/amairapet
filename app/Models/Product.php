<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes;

    protected $table = 'products';

    protected $fillable = [
        'pro_id',
        'pro_name',
        'brand_name',
        'pro_cate',
        'category_id',
        'pro_sub_cate',
        'short_desc',
        'description',
        'new_arrival',
        'trending',
        'mrp',
        'selling_price',
        'stock',
        'pro_img',
        'status',
        'display_order',
        'slug_url',
        'meta_title',
        'meta_desc',
        'meta_key',
        'schema_markup',
        'added_on',
        'gender',
        'age',
        'size',
        'temper',
        'attributes',
    ];

    protected function casts(): array
    {
        return [
            'status' => 'boolean',
            'new_arrival' => 'boolean',
            'trending' => 'boolean',
            'display_order' => 'integer',
            'stock' => 'integer',
            'attributes' => 'array',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class, 'product_id')->orderBy('display_order');
    }

    public function getImageUrlAttribute(): ?string
    {
        return MediaHelper::url($this->pro_img, 'admin/assets/img/uploads');
    }

    public function getAttributeSpec(string $key, mixed $default = null): mixed
    {
        $attrs = is_array($this->attributes) ? $this->attributes : [];
        if (array_key_exists($key, $attrs) && $attrs[$key] !== null && $attrs[$key] !== '') {
            return $attrs[$key];
        }

        // Fall back to legacy column if present (gender, age, size, temper)
        if (array_key_exists($key, $this->getAttributes())) {
            return $this->getAttributes()[$key];
        }

        return $default;
    }
}
