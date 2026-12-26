<?php

namespace Tests\Feature;

use App\Support\WebpImage;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WebpImageTest extends TestCase
{
    public function test_supported_admin_image_formats_are_saved_as_webp(): void
    {
        Storage::fake('public');

        foreach (['jpg', 'png', 'gif', 'webp', 'bmp'] as $format) {
            $path = WebpImage::store(UploadedFile::fake()->image('sample.'.$format), 'test-images');

            $this->assertStringEndsWith('.webp', $path);
            $this->assertSame('image/webp', getimagesizefromstring(Storage::disk('public')->get($path))['mime']);
        }

        $image = imagecreatetruecolor(2, 2);
        ob_start();
        imageavif($image);
        $avifBytes = ob_get_clean();
        imagedestroy($image);

        $path = WebpImage::store(UploadedFile::fake()->createWithContent('sample.avif', $avifBytes), 'test-images');
        $this->assertStringEndsWith('.webp', $path);
        $this->assertSame('image/webp', getimagesizefromstring(Storage::disk('public')->get($path))['mime']);
    }
}
