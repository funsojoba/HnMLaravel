<?php

namespace App\Services;

use App\Models\Media;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Str;
use RuntimeException;

/**
 * Stores uploaded images in the database (the `media` table) instead of a
 * third-party host. Every image is decoded and re-encoded through GD before
 * storage, which both strips anything in the file that isn't pixel data
 * (EXIF/XMP metadata, polyglot payloads hidden past the image data, etc.)
 * and compresses it — GD refusing to decode is itself the sanitization
 * check: it means the upload isn't a genuine image no matter what its
 * extension or declared content-type claims.
 */
class MediaUploader
{
    private const MAX_DIMENSION = 1920;

    private const QUALITY = 80;

    private const ALLOWED_MIME_TYPES = ['image/jpeg', 'image/png', 'image/webp'];

    public function store(UploadedFile $file): Media
    {
        if (! in_array($file->getMimeType(), self::ALLOWED_MIME_TYPES, true)) {
            throw new RuntimeException('Only JPG, PNG and WEBP images are supported.');
        }

        $image = @imagecreatefromstring(file_get_contents($file->getRealPath()));

        if ($image === false) {
            throw new RuntimeException('The uploaded file is not a valid image.');
        }

        $image = $this->resizeIfNeeded($image);
        $width = imagesx($image);
        $height = imagesy($image);
        [$binary, $mimeType] = $this->encode($image);

        return Media::create([
            'filename' => $this->sanitizeFilename($file->getClientOriginalName()),
            'mime_type' => $mimeType,
            'size' => strlen($binary),
            'width' => $width,
            'height' => $height,
            'data' => base64_encode($binary),
        ]);
    }

    public function urlFor(Media $media): string
    {
        return route('media.show', $media);
    }

    /**
     * Best-effort delete given a previously issued /media/{id} URL.
     */
    public function deleteByUrl(?string $url): void
    {
        if ($url && preg_match('#/media/(\d+)(?:[/?].*)?$#', $url, $m)) {
            Media::destroy((int) $m[1]);
        }
    }

    private function resizeIfNeeded($image)
    {
        $width = imagesx($image);
        $height = imagesy($image);

        if ($width <= self::MAX_DIMENSION && $height <= self::MAX_DIMENSION) {
            return $image;
        }

        $ratio = min(self::MAX_DIMENSION / $width, self::MAX_DIMENSION / $height);
        $newWidth = max(1, (int) round($width * $ratio));
        $newHeight = max(1, (int) round($height * $ratio));

        $resized = imagecreatetruecolor($newWidth, $newHeight);
        imagealphablending($resized, false);
        imagesavealpha($resized, true);
        imagecopyresampled($resized, $image, 0, 0, 0, 0, $newWidth, $newHeight, $width, $height);

        return $resized;
    }

    private function encode($image): array
    {
        ob_start();

        if (function_exists('imagewebp')) {
            imagepalettetotruecolor($image);
            imagealphablending($image, true);
            imagesavealpha($image, true);
            imagewebp($image, null, self::QUALITY);

            return [ob_get_clean(), 'image/webp'];
        }

        imagejpeg($image, null, self::QUALITY);

        return [ob_get_clean(), 'image/jpeg'];
    }

    private function sanitizeFilename(string $name): string
    {
        $slug = Str::slug(pathinfo($name, PATHINFO_FILENAME));

        return Str::limit($slug ?: 'image', 80, '');
    }
}
