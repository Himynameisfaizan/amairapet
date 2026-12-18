<?php

namespace App\Services;

class MediaService
{
    /**
     * Resolve ANY image path saved by the Laravel Admin Panel OR legacy PHP uploads
     * into a working public URL.
     *
     * Supports:
     *  - Full external URLs (https://...)
     *  - Public uploads:        public/uploads/{module}/{file}
     *  - Laravel storage disk:  storage/app/public/uploads/{module}/{file} (via public/storage/...)
     *  - Bare filenames:        e.g. "1792066512_6ad0c3d0abb48.jpeg" (auto-checks uploads/{module}/, uploads/, storage/)
     *  - Legacy logo paths:     e.g. "logo/logo_footer_xxx.webp"
     *
     * If the physical file does not exist on disk yet, returns $fallback (so zero 404 broken images).
     */
    public static function url(?string $rawPath, string $module = 'general', ?string $fallback = null): string
    {
        $rawPath = trim((string) $rawPath);

        if ($rawPath === '') {
            return $fallback ?: asset('assets/img/logo.png');
        }

        // 1. Already an absolute external URL
        if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
            return $rawPath;
        }

        // Normalize slashes and remove accidental duplicate prefixes like "uploads/uploads/" or "public/"
        $clean = ltrim(str_replace('\\', '/', $rawPath), '/');
        $clean = preg_replace('#^public/#', '', $clean);
        $clean = preg_replace('#^(uploads/)+#', 'uploads/', $clean);
        $clean = preg_replace('#^(storage/)+#', 'storage/', $clean);

        $filename = basename($clean);
        $folder   = trim($module, '/');

        // Build ordered candidate paths relative to public_path()
        $candidates = [];

        // A. Direct path in public/ (e.g. public/uploads/logos/uuid.png or public/uploads/banners/x.jpg)
        $candidates[] = $clean;

        // B. Laravel Storage public disk symlink (e.g. public/storage/uploads/logos/uuid.png)
        if (!str_starts_with($clean, 'storage/')) {
            $candidates[] = 'storage/' . $clean;
        } else {
            // Also try without storage/ prefix
            $candidates[] = substr($clean, 8);
        }

        // C. Module-specific folders inside public/uploads/ & public/storage/
        $moduleFolders = self::moduleFolders($folder);
        foreach ($moduleFolders as $sub) {
            $candidates[] = 'uploads/' . $sub . '/' . $filename;
            $candidates[] = 'storage/uploads/' . $sub . '/' . $filename;
            $candidates[] = 'storage/' . $sub . '/' . $filename;
            $candidates[] = 'admin/assets/img/uploads/' . $sub . '/' . $filename;
        }

        // D. Root uploads / legacy paths
        $candidates[] = 'uploads/' . $clean;
        $candidates[] = 'uploads/' . $filename;
        $candidates[] = 'storage/' . $filename;
        $candidates[] = 'admin/assets/img/uploads/' . $filename;

        $candidates = array_values(array_unique(array_filter($candidates)));

        // Check actual physical file existence in public/
        foreach ($candidates as $relPath) {
            $fullDiskPath = public_path($relPath);
            if (is_file($fullDiskPath)) {
                return asset($relPath);
            }
        }

        // File not present on server disk yet -> use clean fallback if provided
        if ($fallback !== null && $fallback !== '') {
            return $fallback;
        }

        // Last resort: return normalized clean URL
        if (str_starts_with($clean, 'uploads/') || str_starts_with($clean, 'storage/') || str_starts_with($clean, 'assets/')) {
            return asset($clean);
        }

        $primarySub = $moduleFolders[0] ?? 'general';
        return asset('uploads/' . $primarySub . '/' . $filename);
    }

    /**
     * Check whether a DB media path currently exists physically on disk.
     */
    public static function existsOnDisk(?string $rawPath, string $module = 'general'): bool
    {
        $rawPath = trim((string) $rawPath);
        if ($rawPath === '') {
            return false;
        }
        if (str_starts_with($rawPath, 'http://') || str_starts_with($rawPath, 'https://')) {
            return true;
        }

        $resolved = self::url($rawPath, $module, '__MISSING__');
        return $resolved !== '__MISSING__';
    }

    /**
     * Canonical folder names per module (matches both new Laravel Admin Panel & legacy DB paths).
     */
    protected static function moduleFolders(string $module): array
    {
        return match ($module) {
            'logos', 'logo'           => ['logos', 'logo'],
            'banners', 'banner'       => ['banners'],
            'hero'                    => ['hero', 'banners'],
            'products', 'breeds'      => ['products', 'breeds'],
            'categories', 'category'  => ['categories'],
            'blogs', 'blog'           => ['blogs'],
            'gallery'                 => ['gallery'],
            'happy_customers'         => ['happy_customers', 'gallery'],
            'about', 'about_us'       => ['about_us', 'about', 'pages'],
            'testimonials'            => ['testimonials'],
            default                   => [$module],
        };
    }
}
