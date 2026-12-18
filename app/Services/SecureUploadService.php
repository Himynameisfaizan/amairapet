<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SecureUploadService
{
    public function uploadImage(UploadedFile $file, string $folder = 'uploads/general', int $maxWidth = 1920): string
    {
        $allowedMimes = ['jpg', 'jpeg', 'png', 'webp', 'avif', 'jfif', 'gif', 'ico'];
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension() ?: 'jpg');

        if (! in_array($extension, $allowedMimes, true)) {
            throw new \InvalidArgumentException('Unsupported image format: ' . $extension);
        }

        $folder = trim($folder, '/');

        // Re-encode via Intervention Image v3 if available (strips EXIF / hidden payloads)
        if ($extension !== 'ico' && class_exists(\Intervention\Image\ImageManager::class)) {
            try {
                $manager = \Intervention\Image\ImageManager::gd();
                $image = $manager->read($file->getRealPath());

                if ($image->width() > $maxWidth) {
                    $image->scaleDown(width: $maxWidth);
                }

                $relativePath = $folder . '/' . Str::uuid()->toString() . '.webp';
                Storage::disk('public')->put($relativePath, (string) $image->toWebp(quality: 84));

                return $relativePath;
            } catch (\Throwable $e) {
                // Fallback to direct safe storage if GD doesn't support WebP/AVIF
            }
        }

        $safeExt = $extension === 'jfif' ? 'jpg' : $extension;
        $fallbackName = Str::uuid()->toString() . '.' . $safeExt;

        return $file->storeAs($folder, $fallbackName, 'public');
    }

    public function deleteFile(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $cleanPath = ltrim(str_replace('\\', '/', $relativePath), '/');
        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }
}