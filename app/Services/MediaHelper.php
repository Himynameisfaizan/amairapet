<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaHelper
{
    /**
     * Resolves both newly uploaded Laravel storage images and legacy PHP upload paths.
     */
    public static function url(?string $path, string $legacyPrefix = ''): ?string
    {
        if (! $path || trim($path) === '') {
            return null;
        }

        $path = trim($path);

        if (Str::startsWith($path, ['http://', 'https://', '//'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');

        // 1. Check Laravel public storage disk (storage/app/public/...)
        if (Storage::disk('public')->exists($normalized)) {
            return asset('storage/' . $normalized);
        }

        // 2. Check direct public path (e.g. public/uploads/...)
        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        // 3. Check optional legacy prefix inside public/
        if ($legacyPrefix !== '') {
            $legacyPath = trim($legacyPrefix, '/') . '/' . basename($normalized);
            if (file_exists(public_path($legacyPath))) {
                return asset($legacyPath);
            }
            if (Storage::disk('public')->exists($legacyPath)) {
                return asset('storage/' . $legacyPath);
            }
        }

        // Default fallback to storage URL
        return asset('storage/' . $normalized);
    }
}
