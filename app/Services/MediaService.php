<?php

namespace App\Services;

class MediaService
{
    /**
     * Resolve ANY image path saved by the Laravel Admin Panel OR legacy PHP uploads
     * into a working public URL.
     */
    public static function url(?string $rawPath, string $module = 'general', ?string $fallback = null): string
    {
        $rawPath = trim((string) $rawPath);

        if ($rawPath === '') {
            return $fallback ?: asset('assets/img/logo.png');
        }

        if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
            return $rawPath;
        }

        $clean = ltrim(str_replace('\\', '/', $rawPath), '/');
        $clean = preg_replace('#^public/#', '', $clean);
        $clean = preg_replace('#^(uploads/)+#', 'uploads/', $clean);
        $clean = preg_replace('#^(storage/)+#', 'storage/', $clean);

        $filename = basename($clean);
        $folder   = trim($module, '/');

        $candidates = [];
        $candidates[] = $clean;

        if (!str_starts_with($clean, 'storage/')) {
            $candidates[] = 'storage/' . $clean;
        } else {
            $candidates[] = substr($clean, 8);
        }

        $moduleFolders = self::moduleFolders($folder);
        foreach ($moduleFolders as $sub) {
            $candidates[] = 'uploads/' . $sub . '/' . $filename;
            $candidates[] = 'storage/uploads/' . $sub . '/' . $filename;
            $candidates[] = 'storage/' . $sub . '/' . $filename;
            $candidates[] = 'admin/assets/img/uploads/' . $sub . '/' . $filename;
        }

        $candidates[] = 'uploads/' . $clean;
        $candidates[] = 'uploads/' . $filename;
        $candidates[] = 'storage/' . $filename;
        $candidates[] = 'admin/assets/img/uploads/' . $filename;

        $candidates = array_values(array_unique(array_filter($candidates)));

        foreach ($candidates as $relPath) {
            if (is_file(public_path($relPath))) {
                return asset($relPath);
            }
        }

        if ($fallback !== null && $fallback !== '') {
            return $fallback;
        }

        if (str_starts_with($clean, 'uploads/') || str_starts_with($clean, 'storage/') || str_starts_with($clean, 'assets/')) {
            return asset($clean);
        }

        $primarySub = $moduleFolders[0] ?? 'general';
        return asset('uploads/' . $primarySub . '/' . $filename);
    }

    public static function existsOnDisk(?string $rawPath, string $module = 'general'): bool
    {
        $rawPath = trim((string) $rawPath);
        if ($rawPath === '') {
            return false;
        }
        if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
            return true;
        }

        return self::url($rawPath, $module, '__MISSING__') !== '__MISSING__';
    }

    protected static function moduleFolders(string $module): array
    {
        return match ($module) {
            'logos', 'logo'             => ['logos', 'logo'],
            'banners', 'banner'         => ['banners'],
            'hero'                      => ['hero', 'banners'],
            'products', 'breeds'        => ['products', 'breeds'],
            'categories', 'category'    => ['categories'],
            'blogs', 'blog'             => ['blogs'],
            'gallery'                   => ['gallery'],
            'happy_customers'           => ['happy_customers', 'gallery'],
            'about', 'about_us', 'pages'=> ['about_us', 'about', 'pages'],
            'testimonials'              => ['testimonials'],
            'certificates'              => ['certificates', 'gallery'],
            default                     => [$module],
        };
    }
}
