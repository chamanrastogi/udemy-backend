<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\Format;
use Intervention\Image\ImageManager;

trait OptimizedImageTrait
{
    /**
     * Resize, convert to WebP and store an uploaded image on the public disk.
     */
    protected function storeOptimizedImage(
        UploadedFile $image,
        string $directory,
        int $maxWidth = 1920,
        int $quality = 80,
        string $disk = 'public',
    ): string {
        $manager = new ImageManager(Driver::class);

        $encoded = $manager
            ->decodePath($image->getRealPath())
            ->scaleDown(width: $maxWidth)
            ->encodeUsingFormat(Format::WEBP, quality: $quality);

        $path = trim($directory, '/').'/'.Str::uuid()->toString().'.webp';

        Storage::disk($disk)->put($path, (string) $encoded);

        return $path;
    }

    /**
     * Remove a stored image from the given disk.
     */
    protected function deleteStoredImage(?string $path, string $disk = 'public'): void
    {
        if (! empty($path) && Storage::disk($disk)->exists($path)) {
            Storage::disk($disk)->delete($path);
        }
    }
}
