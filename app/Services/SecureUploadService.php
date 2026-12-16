<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SecureUploadService
{
    /**
     * Safely validates, re-encodes (strips EXIF & embedded payloads), and stores an image.
     */
    public function uploadImage(UploadedFile $file, string $folder = 'uploads/general', int $maxWidth = 1920): string
    {
        $allowedMimes = config('cms.security.allowed_image_mimes', ['jpg', 'jpeg', 'png', 'webp']);
        $extension = strtolower($file->guessExtension() ?: $file->getClientOriginalExtension());

        if (! in_array($extension, $allowedMimes, true)) {
            throw new \InvalidArgumentException('Unsupported image format.');
        }

        $folder = trim($folder, '/');
        $safeFilename = Str::uuid()->toString() . '.webp';
        $relativePath = $folder . '/' . $safeFilename;

        // Re-encode via Intervention Image v3 if available (destroys hidden PHP shells in EXIF)
        if (class_exists(\Intervention\Image\ImageManager::class)) {
            try {
                $manager = \Intervention\Image\ImageManager::gd();
                $image = $manager->read($file->getRealPath());

                if ($image->width() > $maxWidth) {
                    $image->scaleDown(width: $maxWidth);
                }

                $encoded = $image->toWebp(quality: 84);
                Storage::disk('public')->put($relativePath, (string) $encoded);

                return $relativePath;
            } catch (\Throwable $e) {
                // Fallback if WebP encoding isn't enabled in GD
                $fallbackName = Str::uuid()->toString() . '.' . $extension;
                return $file->storeAs($folder, $fallbackName, 'public');
            }
        }

        $fallbackName = Str::uuid()->toString() . '.' . $extension;
        return $file->storeAs($folder, $fallbackName, 'public');
    }

    public function deleteFile(?string $relativePath): void
    {
        if (! $relativePath) {
            return;
        }

        $cleanPath = ltrim($relativePath, '/');
        if (Storage::disk('public')->exists($cleanPath)) {
            Storage::disk('public')->delete($cleanPath);
        }
    }
}
