<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WebpImage
{
    public static function store(UploadedFile $file, string $directory): string
    {
        $source = $file->getRealPath();
        $mimeType = $source === false ? false : (@getimagesize($source)['mime'] ?? false);
        $image = match ($mimeType) {
            'image/jpeg' => @imagecreatefromjpeg($source),
            'image/png' => @imagecreatefrompng($source),
            'image/gif' => @imagecreatefromgif($source),
            'image/webp' => @imagecreatefromwebp($source),
            'image/bmp', 'image/x-ms-bmp' => @imagecreatefrombmp($source),
            'image/avif' => function_exists('imagecreatefromavif') ? @imagecreatefromavif($source) : false,
            'image/vnd.microsoft.icon', 'image/x-icon', 'image/x-ico' => self::decodeIcon($source),
            default => false,
        };

        if (! $image instanceof GdImage) {
            throw ValidationException::withMessages(['image' => 'This image format cannot be converted to WebP on this server. Use JPEG, PNG, GIF, WebP, BMP, AVIF, or a PNG-based ICO.']);
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);

        ob_start();
        $encoded = imagewebp($image, null, 82);
        $bytes = ob_get_clean();
        imagedestroy($image);

        if (! $encoded || ! is_string($bytes) || $bytes === '') {
            throw ValidationException::withMessages(['image' => 'The image could not be converted to WebP.']);
        }

        $path = trim($directory, '/').'/'.Str::uuid().'.webp';
        if (! Storage::disk('public')->put($path, $bytes, ['visibility' => 'public'])) {
            throw ValidationException::withMessages(['image' => 'The converted image could not be stored.']);
        }

        return $path;
    }

    private static function decodeIcon(string $path): GdImage|false
    {
        $bytes = file_get_contents($path);
        if (! is_string($bytes) || strlen($bytes) < 6 || substr($bytes, 0, 4) !== "\0\0\1\0") {
            return false;
        }

        $count = unpack('v', substr($bytes, 4, 2))[1];
        if ($count < 1 || $count > 256) {
            return false;
        }
        for ($index = 0; $index < $count; $index++) {
            $entry = substr($bytes, 6 + $index * 16, 16);
            if (strlen($entry) !== 16) {
                break;
            }

            ['size' => $size, 'offset' => $offset] = unpack('Vsize/Voffset', substr($entry, 8, 8));
            $embeddedImage = substr($bytes, $offset, $size);
            if (str_starts_with($embeddedImage, "\x89PNG\r\n\x1a\n")) {
                $image = @imagecreatefromstring($embeddedImage);
                if ($image instanceof GdImage) {
                    return $image;
                }
            }
        }

        return false;
    }
}
