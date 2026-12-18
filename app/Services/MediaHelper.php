<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class MediaHelper
{
    /**
     * Resolves both Laravel storage uploads and legacy PHP image folders.
     */
    public static function url(?string $path, string|array $legacyPrefixes = []): ?string
    {
        if (! $path || trim($path) === '') {
            return null;
        }

        $path = str_replace('\\', '/', trim($path));

        if (Str::startsWith($path, ['http://', 'https://', '//', 'data:'])) {
            return $path;
        }

        $normalized = ltrim($path, '/');
        $basename = basename($normalized);

        // 1. Direct match in storage/app/public
        if (Storage::disk('public')->exists($normalized)) {
            return asset('storage/' . $normalized);
        }

        // 2. Direct match in public/
        if (file_exists(public_path($normalized))) {
            return asset($normalized);
        }

        // 3. Search given + common legacy upload folders in both public/ and storage/app/public/
        $prefixes = array_unique(array_filter(array_merge(
            is_array($legacyPrefixes) ? $legacyPrefixes : [$legacyPrefixes],
            [
                'uploads/products',
                'uploads/gallery',
                'uploads',
                'admin/assets/img/uploads',
                'admin/assets/img/uploads/products',
                'admin/assets/img/uploads/gallery',
                'assets/img/uploads',
                'assets/uploads',
                'images/products',
                'images',
            ]
        )));

        foreach ($prefixes as $prefix) {
            $candidate = trim($prefix, '/') . '/' . $basename;

            if (file_exists(public_path($candidate))) {
                return asset($candidate);
            }

            if (Storage::disk('public')->exists($candidate)) {
                return asset('storage/' . $candidate);
            }
        }

        return null;
    }
}