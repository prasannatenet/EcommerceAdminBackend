<?php

namespace App\Support;

use GdImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class WebpImage
{
    private const MAX_DIMENSION = 2048;

    public static function store(UploadedFile $file, string $directory): string
    {
        ini_set('memory_limit', '512M');

        $source = $file->getRealPath();
        $mimeType = $source === false ? false : (@getimagesize($source)['mime'] ?? false);
        $image = match ($mimeType) {
            'image/jpeg' => @imagecreatefromjpeg($source),
            'image/png' => @imagecreatefrompng($source),
            'image/gif' => @imagecreatefromgif($source),
            'image/webp' => @imagecreatefromwebp($source),
            'image/bmp', 'image/x-ms-bmp' => @imagecreatefrombmp($source),
            'image/avif' => function_exists('imagecreatefromavif') ? @imagecreatefromavif($source) : false,
            'image/vnd.wap.wbmp' => function_exists('imagecreatefromwbmp') ? @imagecreatefromwbmp($source) : false,
            'image/x-xbitmap' => function_exists('imagecreatefromxbm') ? @imagecreatefromxbm($source) : false,
            'image/vnd.microsoft.icon', 'image/x-icon', 'image/x-ico' => self::decodeIcon($source),
            default => false,
        };

        if (! $image instanceof GdImage) {
            throw ValidationException::withMessages(['image' => 'The uploaded file is not an image format supported by this server. Try JPEG, PNG, GIF, WebP, BMP, AVIF, WBMP, XBM, or a PNG-based ICO.']);
        }

        imagepalettetotruecolor($image);
        imagealphablending($image, false);
        imagesavealpha($image, true);
        $image = self::resizeForWebp($image);

        $temporaryPath = tempnam(sys_get_temp_dir(), 'webp_');
        if ($temporaryPath === false) {
            imagedestroy($image);
            throw ValidationException::withMessages(['image' => 'Temporary storage is unavailable for image conversion.']);
        }
        $path = trim($directory, '/').'/'.Str::uuid().'.webp';

        try {
            if (! imagewebp($image, $temporaryPath, 82)) {
                throw ValidationException::withMessages(['image' => 'The image could not be converted to WebP.']);
            }

            $stream = fopen($temporaryPath, 'rb');
            if ($stream === false) {
                throw ValidationException::withMessages(['image' => 'The converted image could not be read.']);
            }

            try {
                if (! Storage::disk('public')->put($path, $stream, ['visibility' => 'public'])) {
                    throw ValidationException::withMessages(['image' => 'The converted image could not be stored.']);
                }
            } finally {
                fclose($stream);
            }
        } finally {
            imagedestroy($image);
            if (is_file($temporaryPath)) {
                unlink($temporaryPath);
            }
        }

        return $path;
    }

    private static function resizeForWebp(GdImage $image): GdImage
    {
        $width = imagesx($image);
        $height = imagesy($image);
        $scale = min(self::MAX_DIMENSION / $width, self::MAX_DIMENSION / $height, 1);
        if ($scale === 1) {
            return $image;
        }

        $resizedWidth = max(1, (int) floor($width * $scale));
        $resizedHeight = max(1, (int) floor($height * $scale));
        $resizedImage = imagecreatetruecolor($resizedWidth, $resizedHeight);
        if (! $resizedImage instanceof GdImage) {
            imagedestroy($image);
            throw ValidationException::withMessages(['image' => 'There was not enough memory to resize this image.']);
        }

        imagealphablending($resizedImage, false);
        imagesavealpha($resizedImage, true);
        $transparent = imagecolorallocatealpha($resizedImage, 0, 0, 0, 127);
        imagefill($resizedImage, 0, 0, $transparent);

        if (! imagecopyresampled($resizedImage, $image, 0, 0, 0, 0, $resizedWidth, $resizedHeight, $width, $height)) {
            imagedestroy($image);
            imagedestroy($resizedImage);
            throw ValidationException::withMessages(['image' => 'The image could not be resized for WebP conversion.']);
        }

        imagedestroy($image);

        return $resizedImage;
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
