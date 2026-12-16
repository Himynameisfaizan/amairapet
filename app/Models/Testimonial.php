<?php

namespace App\Models;

use App\Services\MediaHelper;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Testimonial extends Model
{
    use SoftDeletes;

    protected $table = 'testimonials';

    protected $fillable = [
        'client_name',
        'designation',
        'rating',
        'review',
        'avatar',
        'video_url',
        'source',
        'is_verified',
        'is_featured',
        'display_order',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_verified' => 'boolean',
            'is_featured' => 'boolean',
            'display_order' => 'integer',
            'status' => 'boolean',
        ];
    }

    public function getAvatarUrlAttribute(): ?string
    {
        return MediaHelper::url($this->avatar, 'uploads/testimonials');
    }
}
