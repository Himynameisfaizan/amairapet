<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class SiteSetting extends Model
{
    protected $table = 'site_settings';

    protected $fillable = [
        'setting_key',
        'setting_value',
        'setting_group',
        'field_type',
        'is_public',
    ];

    protected function casts(): array
    {
        return [
            'is_public' => 'boolean',
        ];
    }

    public static function getValue(string $key, mixed $default = null): mixed
    {
        $all = static::allCached();

        return $all[$key] ?? $default;
    }

    public static function setValue(string $key, mixed $value, string $group = 'general', string $fieldType = 'text', bool $isPublic = true): self
    {
        $record = static::updateOrCreate(
            ['setting_key' => $key],
            [
                'setting_value' => $value,
                'setting_group' => $group,
                'field_type' => $fieldType,
                'is_public' => $isPublic,
            ]
        );

        Cache::forget('cms_site_settings_all');

        return $record;
    }

    public static function allCached(): array
    {
        return Cache::remember('cms_site_settings_all', 3600, function () {
            return static::query()->pluck('setting_value', 'setting_key')->toArray();
        });
    }
}
