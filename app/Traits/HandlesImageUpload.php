<?php

namespace App\Traits;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Laravel\Facades\Image;

trait HandlesImageUpload
{
    /**
     * Process and store an uploaded image with optimization.
     *
     * @param UploadedFile $file The uploaded file
     * @param string $folder The storage folder (e.g., 'avatars', 'rooms', 'buildings')
     * @param array $options Optional settings:
     *                       - width: Max width (default: 800)
     *                       - height: Max height (default: 600)
     *                       - quality: WebP quality 1-100 (default: 85)
     *                       - mode: 'scale' (preserve ratio) or 'cover' (crop to fill)
     * @return string The stored file path
     */
    protected function processAndStoreImage(
        UploadedFile $file,
        string $folder,
        array $options = []
    ): string {
        $width = $options['width'] ?? 800;
        $height = $options['height'] ?? 600;
        $quality = $options['quality'] ?? 85;
        $mode = $options['mode'] ?? 'scale';

        $filename = $folder . '/' . uniqid() . '.webp';

        $image = Image::read($file->getRealPath());

        if ($mode === 'cover') {
            // Crop to exact dimensions (good for avatars)
            $image->coverDown($width, $height);
        } else {
            // Scale down while preserving aspect ratio
            $image->scaleDown($width, $height);
        }

        $processedImage = $image->toWebp($quality);

        Storage::disk('public')->put($filename, (string) $processedImage);

        return $filename;
    }

    /**
     * Process and store an avatar image (square, smaller size).
     *
     * @param UploadedFile $file The uploaded file
     * @param int $size The avatar size in pixels (default: 200)
     * @return string The stored file path
     */
    protected function processAndStoreAvatar(UploadedFile $file, int $size = 200): string
    {
        return $this->processAndStoreImage($file, 'avatars', [
            'width' => $size,
            'height' => $size,
            'mode' => 'cover',
        ]);
    }

    /**
     * Delete an old image from storage if it exists.
     *
     * @param string|null $path The image path to delete
     * @return void
     */
    protected function deleteOldImage(?string $path): void
    {
        if ($path) {
            Storage::disk('public')->delete($path);
        }
    }

    /**
     * Replace an existing image with a new one.
     *
     * @param UploadedFile $file The new uploaded file
     * @param string|null $oldPath The old image path to delete
     * @param string $folder The storage folder
     * @param array $options Processing options
     * @return string The new stored file path
     */
    protected function replaceImage(
        UploadedFile $file,
        ?string $oldPath,
        string $folder,
        array $options = []
    ): string {
        $this->deleteOldImage($oldPath);
        return $this->processAndStoreImage($file, $folder, $options);
    }
}
