<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CustomerOtpTest extends TestCase
{
    use RefreshDatabase;

    private function configureWhatsApp(): void
    {
        foreach (['enabled' => '1', 'phone_number_id' => '12345', 'template_name' => 'customer_otp', 'template_language' => 'en_US'] as $key => $value) {
            Setting::query()->create(['scope' => 'whatsapp', 'key' => $key, 'value' => $value]);
        }
        $token = new Setting(['scope' => 'whatsapp', 'key' => 'access_token']);
        $token->mergeCasts(['value' => 'encrypted']);
        $token->value = 'test-token';
        $token->save();
    }

    public function test_new_customer_can_verify_once_and_use_the_session(): void
    {
        $this->configureWhatsApp();
        $code = '';
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => function (Request $request) use (&$code) {
            $code = $request['template']['components'][0]['parameters'][0]['text'];

            return Http::response(['messages' => [['id' => 'wamid.test']]], 200);
        }]);

        $this->getJson('/api/customer/csrf-token')->assertOk()->assertJsonStructure(['csrf_token']);
        $response = $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '98765 43210', 'name' => 'Asha']);
        $response->assertOk()->assertJsonPath('masked_destination', '+91******3210');
        $challenge = $response->json('challenge_token');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $challenge, 'code' => $code])->assertOk()->assertJsonPath('customer.name', 'Asha')->assertJsonPath('customer.country_code', '+91')->assertJsonPath('customer.profile_complete', false);
        $this->getJson('/api/customer/me')->assertOk()->assertJsonPath('customer.phone', '+919876543210');
        $this->patchJson('/api/customer/me', ['email' => 'asha@example.com', 'country' => 'India'])->assertOk()->assertJsonPath('customer.profile_complete', true);
        $this->patchJson('/api/customer/me', ['phone' => '+919000000000'])->assertUnprocessable();
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $challenge, 'code' => $code])->assertStatus(422);
        $this->assertDatabaseHas('users', ['phone' => '+919876543210', 'customer_role' => 'Customer']);
        $this->postJson('/api/customer/logout')->assertOk();
        $this->getJson('/api/customer/me')->assertUnauthorized();
    }

    public function test_provider_failure_does_not_create_a_challenge(): void
    {
        $this->configureWhatsApp();
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => Http::response(['error' => ['message' => 'Rejected']], 400)]);

        $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertStatus(502);
        $this->assertSame(0, DB::table('customer_otp_challenges')->count());
    }

    public function test_resend_cooldown_and_five_wrong_codes_end_a_challenge(): void
    {
        $this->configureWhatsApp();
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200)]);

        $response = $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertOk();
        $token = $response->json('challenge_token');
        $this->postJson('/api/customer/otp/resend', ['challenge_token' => $token])->assertStatus(429);
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => '000000'])->assertStatus(422);
        }
        $this->assertDatabaseHas('customer_otp_challenges', ['attempts' => 5]);
        $this->travel(61)->seconds();
        $this->postJson('/api/customer/otp/resend', ['challenge_token' => $token])->assertStatus(422);
    }

    public function test_resend_replaces_the_challenge_and_number_request_limit_applies(): void
    {
        $this->configureWhatsApp();
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200)]);

        $first = $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertOk()->json('challenge_token');
        $this->travel(61)->seconds();
        $second = $this->postJson('/api/customer/otp/resend', ['challenge_token' => $first])->assertOk()->json('challenge_token');
        $this->assertNotSame($first, $second);
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $first, 'code' => '000000'])->assertUnprocessable();
        $this->travel(61)->seconds();
        $third = $this->postJson('/api/customer/otp/resend', ['challenge_token' => $second])->assertOk()->json('challenge_token');
        $this->travel(61)->seconds();
        $this->postJson('/api/customer/otp/resend', ['challenge_token' => $third])->assertTooManyRequests();
        $this->assertSame(3, DB::table('customer_otp_challenges')->count());
    }

    public function test_disabled_configuration_cannot_create_a_challenge(): void
    {
        $this->configureWhatsApp();
        Setting::query()->where('scope', 'whatsapp')->where('key', 'enabled')->update(['value' => '0']);
        Http::preventStrayRequests();

        $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertStatus(502);
        $this->assertSame(0, DB::table('customer_otp_challenges')->count());
        Http::assertNothingSent();
    }

    public function test_invalid_phone_input_returns_validation_errors(): void
    {
        $this->postJson('/api/customer/otp', ['country_code' => ['+91'], 'phone' => ['9876543210']])
            ->assertUnprocessable()->assertJsonValidationErrors(['country_code', 'phone']);
    }

    public function test_otp_and_resend_share_the_five_per_minute_route_limit(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->postJson('/api/customer/otp', [])->assertUnprocessable();
        }

        $this->postJson('/api/customer/otp/resend', [])->assertTooManyRequests();
    }

    public function test_code_expires_after_five_minutes(): void
    {
        $this->configureWhatsApp();
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200)]);

        $token = $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertOk()->json('challenge_token');
        $this->travel(301)->seconds();
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => '123456'])->assertUnprocessable();
        $this->assertDatabaseCount('users', 0);
    }

    public function test_permissioned_user_cannot_sign_in_with_customer_otp(): void
    {
        $this->configureWhatsApp();
        User::factory()->create(['phone' => '+919876543210', 'customer_role' => 'Staff']);
        $code = '';
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => function (Request $request) use (&$code) {
            $code = $request['template']['components'][0]['parameters'][0]['text'];

            return Http::response(['messages' => [['id' => 'wamid.test']]], 200);
        }]);

        $token = $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertOk()->json('challenge_token');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $code])->assertForbidden();
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $code])->assertUnprocessable();
        $this->getJson('/api/customer/me')->assertUnauthorized();
    }

    public function test_existing_number_without_plus_prefix_uses_its_existing_account(): void
    {
        $this->configureWhatsApp();
        $customer = User::factory()->create(['phone' => '919876543210']);
        $code = '';
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => function (Request $request) use (&$code) {
            $code = $request['template']['components'][0]['parameters'][0]['text'];

            return Http::response(['messages' => [['id' => 'wamid.test']]], 200);
        }]);

        $token = $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertOk()->json('challenge_token');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $code])->assertOk()->assertJsonPath('customer.id', $customer->id);
        $this->assertDatabaseCount('users', 1);
    }

    public function test_otp_login_merges_guest_cart_and_wishlist(): void
    {
        $this->configureWhatsApp();
        $product = Product::factory()->create();
        $code = '';
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => function (Request $request) use (&$code) {
            $code = $request['template']['components'][0]['parameters'][0]['text'];

            return Http::response(['messages' => [['id' => 'wamid.test']]], 200);
        }]);

        $token = $this->withSession(['cart' => [$product->id => 2], 'wishlist' => [$product->id]])
            ->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => '9876543210'])->assertOk()->json('challenge_token');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $code])->assertOk();
        $customer = User::query()->where('phone', '+919876543210')->firstOrFail();
        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseHas('customer_wishlist_items', ['user_id' => $customer->id, 'product_id' => $product->id]);
    }

    public function test_admin_can_save_whatsapp_settings_without_exposing_the_token(): void
    {
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '1', 'provider_name' => 'Meta WhatsApp Cloud API', 'provider_api_base_url' => 'https://graph.facebook.com',
            'business_account_id' => '98765', 'phone_number_id' => '12345', 'template_name' => 'customer_otp',
            'order_confirmation_template_name' => 'order_confirmation_list',
            'template_language' => 'en_US', 'access_token' => 'secret-token',
        ])->assertRedirect(route('admin.whatsapp.index'));

        $this->assertSame('secret-token', Setting::whatsAppSettings()['access_token']);
        $this->assertSame('Meta WhatsApp Cloud API', Setting::whatsAppSettings()['provider_name']);
        $this->assertSame('98765', Setting::whatsAppSettings()['business_account_id']);
        $this->assertSame('order_confirmation_list', Setting::whatsAppSettings()['order_confirmation_template_name']);
        $this->actingAs($admin, 'admin')->get(route('admin.whatsapp.index'))->assertOk()->assertSee('WhatsApp')->assertDontSee('secret-token');
    }

    public function test_save_and_send_test_uses_saved_base_url_and_keeps_existing_token(): void
    {
        $this->configureWhatsApp();
        $admin = Admin::factory()->create();
        Http::preventStrayRequests();
        Http::fake(['https://example.com/*' => Http::response(['messages' => [['id' => 'wamid.test']]], 200)]);

        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '0', 'provider_name' => 'meta_cloud', 'provider_api_base_url' => 'https://example.com/',
            'business_account_id' => '98765', 'phone_number_id' => '12345', 'template_name' => 'customer_otp',
            'template_language' => 'en_US', 'test_number' => '+919876543210', 'send_test' => '1',
        ])->assertRedirect(route('admin.whatsapp.index'))->assertSessionHas('success', 'WhatsApp settings saved and test message sent.');

        $this->assertSame('test-token', Setting::whatsAppSettings()['access_token']);
        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://example.com/v21.0/12345/messages'
            && $request['to'] === '919876543210'
            && strlen($request['template']['components'][0]['parameters'][0]['text']) === 6
            && $request['template']['components'][1]['sub_type'] === 'url'
            && $request['template']['components'][1]['parameters'][0]['text'] === $request['template']['components'][0]['parameters'][0]['text']);
    }

    public function test_admin_can_send_order_confirmation_template_test(): void
    {
        $this->configureWhatsApp();
        $admin = Admin::factory()->create();
        Http::preventStrayRequests();
        Http::fake(['https://example.com/*' => Http::response(['messages' => [['id' => 'wamid.order-test']]], 200)]);

        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '1', 'provider_name' => 'meta_cloud', 'provider_api_base_url' => 'https://example.com',
            'business_account_id' => '98765', 'phone_number_id' => '12345', 'template_name' => 'customer_otp',
            'order_confirmation_template_name' => 'order_confirmation_list', 'template_language' => 'en',
            'test_number' => '+919876543210', 'order_test_image' => 'https://example.com/order.jpg',
            'order_test_body_values' => "Jane\nORD-123\n2 items\nINR 1200",
            'send_order_test' => '1',
        ])->assertRedirect(route('admin.whatsapp.index'))
            ->assertSessionHas('success', 'WhatsApp settings saved and order confirmation test accepted by the provider. Delivery is not yet confirmed.');

        Http::assertSent(fn (Request $request): bool => $request['to'] === '919876543210'
            && $request['template']['name'] === 'order_confirmation_list'
            && $request['template']['components'] === [
                ['type' => 'header', 'parameters' => [['type' => 'image', 'image' => ['link' => 'https://example.com/order.jpg']]]],
                ['type' => 'body', 'parameters' => [
                    ['type' => 'text', 'text' => 'Jane'],
                    ['type' => 'text', 'text' => 'ORD-123'],
                    ['type' => 'text', 'text' => '2 items'],
                    ['type' => 'text', 'text' => 'INR 1200'],
                ]],
            ]);
    }

    public function test_order_confirmation_test_rejects_a_local_image_url(): void
    {
        $this->configureWhatsApp();
        $admin = Admin::factory()->create();
        Http::fake();

        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '1', 'provider_name' => 'Alots', 'provider_api_base_url' => 'https://alots.io',
            'phone_number_id' => '12345', 'template_name' => 'customer_otp',
            'order_confirmation_template_name' => 'order_confirmation_list', 'template_language' => 'en',
            'test_number' => '+919876543210', 'order_test_image' => 'http://localhost:8000/order.jpg',
            'order_test_body_values' => "Jane\nORD-123\n2 items\nINR 1200", 'send_order_test' => '1',
        ])->assertSessionHasErrors('order_test_image');

        Http::assertNothingSent();
    }

    public function test_order_confirmation_test_can_fill_a_dynamic_website_button(): void
    {
        $this->configureWhatsApp();
        $admin = Admin::factory()->create();
        Http::preventStrayRequests();
        Http::fake(['https://example.com/*' => Http::response(['messages' => [['id' => 'wamid.button-test']]], 200)]);

        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '1', 'provider_name' => 'meta_cloud', 'provider_api_base_url' => 'https://example.com',
            'phone_number_id' => '12345', 'template_name' => 'customer_otp',
            'order_confirmation_template_name' => 'order_confirmation_list', 'template_language' => 'en',
            'test_number' => '+919876543210', 'order_test_image' => '123456789',
            'order_test_body_values' => "Jane\nORD-123\n2 items\nINR 1200",
            'order_test_button_url_value' => 'orders/ORD-123', 'send_order_test' => '1',
        ])->assertSessionHas('success');

        Http::assertSent(fn (Request $request): bool => $request['template']['components'][2] === [
            'type' => 'button', 'sub_type' => 'url', 'index' => '0',
            'parameters' => [['type' => 'text', 'text' => 'orders/ORD-123']],
        ]);
    }

    public function test_order_confirmation_test_does_not_claim_success_without_a_message_id(): void
    {
        $this->configureWhatsApp();
        $admin = Admin::factory()->create();
        Http::preventStrayRequests();
        Http::fake(['https://alots.io/*' => Http::response(['status' => 'success'], 200)]);

        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '1', 'provider_name' => 'Alots', 'provider_api_base_url' => 'https://alots.io',
            'phone_number_id' => '12345', 'template_name' => 'customer_otp',
            'order_confirmation_template_name' => 'order_confirmation_list', 'template_language' => 'en',
            'test_number' => '+919876543210', 'order_test_image' => '123456789',
            'order_test_body_values' => "Jane\nORD-123\n2 items\nINR 1200", 'send_order_test' => '1',
        ])->assertSessionHas('error', 'WhatsApp settings saved, but the order confirmation test failed: WhatsApp provider returned HTTP 200 without a message ID. The test was not confirmed by the provider. Check the API URL, image, and approved template.');
    }

    public function test_sending_test_requires_a_recipient(): void
    {
        $this->configureWhatsApp();
        $admin = Admin::factory()->create();

        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '0', 'provider_name' => 'meta_cloud', 'provider_api_base_url' => 'https://graph.facebook.com',
            'phone_number_id' => '12345', 'template_name' => 'customer_otp', 'template_language' => 'en_US', 'send_test' => '1',
        ])->assertSessionHasErrors('test_number');
    }

    public function test_test_send_accepts_digits_only_and_shows_provider_error(): void
    {
        $this->configureWhatsApp();
        $admin = Admin::factory()->create();
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => Http::response(['error' => ['message' => 'Template language is invalid']], 400)]);

        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '1', 'provider_name' => 'meta_cloud', 'provider_api_base_url' => 'https://graph.facebook.com',
            'phone_number_id' => '12345', 'template_name' => 'customer_otp', 'template_language' => 'en',
            'test_number' => '919876543210', 'send_test' => '1',
        ])->assertRedirect(route('admin.whatsapp.index'))
            ->assertSessionHas('error', 'WhatsApp settings saved, but the test message failed: WhatsApp provider returned HTTP 400: Template language is invalid');

        Http::assertSent(fn (Request $request): bool => $request['to'] === '919876543210');
    }

    public function test_alots_uses_its_versioned_send_route_and_template_payload(): void
    {
        $this->configureWhatsApp();
        $admin = Admin::factory()->create();
        Http::preventStrayRequests();
        Http::fake(['https://alots.io/*' => Http::response([
            'messaging_product' => 'whatsapp',
            'recipient_type' => 'individual',
            'to' => '919876543210',
            'type' => 'template',
        ], 200)]);

        $this->actingAs($admin, 'admin')->patch(route('admin.whatsapp.update'), [
            'enabled' => '1', 'provider_name' => 'Alots', 'provider_api_base_url' => 'https://alots.io',
            'phone_number_id' => '12345', 'template_name' => 'customer_otp', 'template_language' => 'en',
            'test_number' => '+919876543210', 'send_test' => '1',
        ])->assertSessionHas('success', 'WhatsApp settings saved and test message sent.');

        Http::assertSent(fn (Request $request): bool => $request->url() === 'https://alots.io/v21.0/12345/messages'
            && $request->hasHeader('Authorization', 'Bearer test-token')
            && $request['messaging_product'] === 'whatsapp'
            && $request['to'] === '919876543210'
            && $request['template']['name'] === 'customer_otp'
            && $request['template']['language']['code'] === 'en'
            && strlen($request['template']['components'][0]['parameters'][0]['text']) === 6
            && $request['template']['components'][1]['parameters'][0]['text'] === $request['template']['components'][0]['parameters'][0]['text']
            && filled($request['biz_opaque_callback_data']));
    }
}
