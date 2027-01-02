<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Slider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSliderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_manage_sliders_and_only_active_sliders_appear_on_the_home_page(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();

        $this->get(route('admin.sliders.index'))->assertRedirect(route('admin.login'));
        $this->actingAs($admin, 'admin')->get(route('admin.sliders.create'))
            ->assertOk()->assertSee('Desktop image')->assertSee('Button 2 link');

        $this->actingAs($admin, 'admin')->post(route('admin.sliders.store'), [
            'slider_name' => 'Summer promotion',
            'desktop_image' => UploadedFile::fake()->image('desktop.jpg'),
            'mobile_image' => UploadedFile::fake()->image('mobile.jpg'),
            'image_link' => '/shop',
            'title' => 'Summer collection',
            'subtitle' => 'Featured',
            'description' => 'Discover new arrivals',
            'button_1' => 'Shop now',
            'button_1_link' => '/shop',
            'sort_order' => 2,
            'status' => 'active',
        ])->assertRedirect(route('admin.sliders.index'));

        $slider = Slider::query()->firstOrFail();
        Storage::disk('public')->assertExists([$slider->desktop_image, $slider->mobile_image]);
        $this->assertStringEndsWith('.webp', $slider->desktop_image);
        $this->assertStringEndsWith('.webp', $slider->mobile_image);
        $this->assertSame('image/webp', getimagesizefromstring(Storage::disk('public')->get($slider->desktop_image))['mime']);
        $this->get(route('home'))->assertOk()->assertSee('Summer collection')->assertSee('hero.js')->assertSee('slide_video_01.mp4');

        $this->actingAs($admin, 'admin')->put(route('admin.sliders.update', $slider), [
            'slider_name' => 'Summer promotion',
            'title' => 'Updated promotion',
            'sort_order' => 2,
            'status' => 'inactive',
        ])->assertRedirect(route('admin.sliders.index'));
        $this->get(route('home'))->assertOk()->assertDontSee('Updated promotion');

        $this->actingAs($admin, 'admin')->delete(route('admin.sliders.destroy', $slider))
            ->assertRedirect(route('admin.sliders.index'));
        Storage::disk('public')->assertMissing([$slider->desktop_image, $slider->mobile_image]);
        $this->assertDatabaseCount('sliders', 0);
    }

    public function test_slider_requires_two_images_and_rejects_unsafe_links(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->post(route('admin.sliders.store'), [
            'slider_name' => 'Invalid slider',
            'image_link' => 'javascript:alert(1)',
            'sort_order' => 0,
            'status' => 'active',
        ])->assertSessionHasErrors(['desktop_image', 'mobile_image', 'image_link']);
        $this->assertDatabaseCount('sliders', 0);
    }
}
