<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_save_one_general_field_without_replacing_other_values(): void
    {
        $admin = Admin::factory()->create();
        Setting::factory()->create(['scope' => 'admin:'.$admin->id, 'key' => 'city', 'value' => 'Mumbai']);

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.general.update'), ['phone' => '1234567890'])
            ->assertRedirect(route('admin.settings.general'));

        $this->assertDatabaseHas('settings', ['scope' => 'admin:'.$admin->id, 'key' => 'phone', 'value' => '1234567890']);
        $this->assertDatabaseHas('settings', ['scope' => 'admin:'.$admin->id, 'key' => 'city', 'value' => 'Mumbai']);
        $this->actingAs($admin, 'admin')->get(route('admin.settings.general'))
            ->assertOk()->assertSee('1234567890')->assertSee('Mumbai');
    }

    public function test_admin_can_save_one_shop_field_and_switch_value(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.shop.update'), [
            'shop_name' => 'My Shop',
            'order_cash_on_delivery' => '0',
        ])->assertRedirect(route('admin.settings.shop'));

        $this->assertDatabaseHas('settings', ['scope' => 'shop', 'key' => 'shop_name', 'value' => 'My Shop']);
        $this->assertDatabaseHas('settings', ['scope' => 'shop', 'key' => 'order_cash_on_delivery', 'value' => '0']);
        $this->actingAs($admin, 'admin')->get(route('admin.settings.shop'))->assertOk()->assertSee('My Shop');
    }

    public function test_admin_titles_use_the_saved_shop_name(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->get(route('admin.settings.shop'))
            ->assertOk()
            ->assertSee('<title>Shop Settings | Sellzy</title>', false);

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.shop.update'), [
            'shop_name' => 'Aurora & Co',
        ])->assertRedirect(route('admin.settings.shop'));

        $this->actingAs($admin, 'admin')->get(route('admin.settings.shop'))
            ->assertOk()
            ->assertSee('<title>Shop Settings | Aurora &amp; Co</title>', false);

        $this->actingAs($admin, 'admin')->get(route('admin.orders.return-and-refund'))
            ->assertOk()
            ->assertSee('<title>Return &amp; Refund | Aurora &amp; Co</title>', false);
    }

    public function test_empty_update_does_not_clear_saved_values(): void
    {
        $admin = Admin::factory()->create();
        Setting::factory()->create(['scope' => 'shop', 'key' => 'shop_name', 'value' => 'Existing Shop']);

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.shop.update'), [])
            ->assertRedirect(route('admin.settings.shop'));

        $this->assertDatabaseHas('settings', ['scope' => 'shop', 'key' => 'shop_name', 'value' => 'Existing Shop']);
    }

    public function test_password_change_requires_the_correct_old_password_only_when_requested(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.general.update'), [
            'new_password' => 'new-password-123',
            'new_password_confirmation' => 'new-password-123',
            'old_password' => 'wrong-password',
        ])->assertSessionHasErrors('old_password');

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.general.update'), [
            'new_password' => 'new-password-123',
            'new_password_confirmation' => 'new-password-123',
            'old_password' => 'password',
        ])->assertRedirect(route('admin.settings.general'));

        $this->assertTrue(Hash::check('new-password-123', $admin->fresh()->password));
    }

    public function test_shop_logo_and_favicon_uploads_are_saved_and_displayed(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.shop.update'), [
            'logo' => UploadedFile::fake()->image('logo.webp'),
            'favicon' => UploadedFile::fake()->image('favicon.png'),
        ])->assertRedirect(route('admin.settings.shop'));

        $logoPath = Setting::query()->where('scope', 'shop')->where('key', 'logo_path')->value('value');
        $faviconPath = Setting::query()->where('scope', 'shop')->where('key', 'favicon_path')->value('value');
        $this->assertNotNull($logoPath);
        $this->assertNotNull($faviconPath);
        Storage::disk('public')->assertExists($logoPath);
        Storage::disk('public')->assertExists($faviconPath);

        $response = $this->actingAs($admin, 'admin')->get(route('admin.settings.shop'));
        $response
            ->assertOk()
            ->assertSee('src="'.asset('storage/'.$logoPath).'"', false)
            ->assertSee('<link rel="icon" href="'.asset('storage/'.$faviconPath).'"', false)
            ->assertSee('data-shop-favicon-url="'.asset('storage/'.$faviconPath).'"', false);
        $this->assertMatchesRegularExpression(
            '/data-admin-compact-logo[^>]*src="'.preg_quote(asset('storage/'.$faviconPath), '/').'"/s',
            $response->getContent(),
        );
    }

    public function test_shop_favicon_rejects_non_image_file(): void
    {
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.shop.update'), [
            'favicon' => UploadedFile::fake()->createWithContent('favicon.ico', '<script>alert(1)</script>'),
        ])->assertSessionHasErrors('favicon');

        $this->assertDatabaseMissing('settings', ['scope' => 'shop', 'key' => 'favicon_path']);
    }

    public function test_shop_favicon_accepts_ico_file(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();
        $png = UploadedFile::fake()->image('pixel.png', 1, 1);
        $pngBytes = file_get_contents($png->getRealPath());
        $icoBytes = pack('vvv', 0, 1, 1)
            .pack('CCCCvvVV', 1, 1, 0, 0, 1, 32, strlen($pngBytes), 22)
            .$pngBytes;

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.shop.update'), [
            'favicon' => UploadedFile::fake()->createWithContent('favicon.ico', $icoBytes),
        ])->assertRedirect(route('admin.settings.shop'));

        $path = Setting::query()->where('scope', 'shop')->where('key', 'favicon_path')->value('value');
        $this->assertNotNull($path);
        Storage::disk('public')->assertExists($path);
    }

    public function test_uploaded_admin_photo_appears_in_header_only_for_its_owner(): void
    {
        Storage::fake('public');
        $admin = Admin::factory()->create();
        $otherAdmin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->patch(route('admin.settings.general.update'), [
            'photo' => UploadedFile::fake()->image('avatar.png'),
        ])->assertRedirect(route('admin.settings.general'));

        $path = Setting::query()->where('scope', 'admin:'.$admin->id)->where('key', 'photo_path')->value('value');
        $this->assertNotNull($path);
        $this->actingAs($admin, 'admin')->get(route('admin.settings.general'))
            ->assertOk()
            ->assertSee('<img data-admin-profile-avatar src="'.asset('storage/'.$path).'"', false);

        $this->actingAs($otherAdmin, 'admin')->get(route('admin.settings.general'))
            ->assertOk()
            ->assertDontSee('data-admin-profile-avatar', false);
    }
}
