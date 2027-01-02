<?php

namespace Tests\Feature;

use App\Models\CustomerEvent;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CustomerAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    private string $sentCode = '';

    private function prepareWhatsApp(): void
    {
        foreach (['enabled' => '1', 'phone_number_id' => '12345', 'template_name' => 'customer_otp', 'template_language' => 'en_US'] as $key => $value) {
            Setting::query()->create(['scope' => 'whatsapp', 'key' => $key, 'value' => $value]);
        }
        $token = new Setting(['scope' => 'whatsapp', 'key' => 'access_token']);
        $token->mergeCasts(['value' => 'encrypted']);
        $token->value = 'test-token';
        $token->save();
        Http::preventStrayRequests();
        Http::fake(['graph.facebook.com/*' => function (Request $request) {
            $this->sentCode = $request['template']['components'][0]['parameters'][0]['text'];

            return Http::response(['messages' => [['id' => 'wamid.test']]], 200);
        }]);
    }

    private function requestCode(string $phone, ?string $name = null): string
    {
        return $this->postJson('/api/customer/otp', ['country_code' => '+91', 'phone' => $phone, 'name' => $name])
            ->assertOk()->json('challenge_token');
    }

    public function test_registration_creates_customer_logs_in_and_merges_guest_shopping(): void
    {
        $this->prepareWhatsApp();
        Event::fake([Registered::class]);
        $product = Product::factory()->create();

        $token = $this->withSession(['cart' => [$product->id => 2], 'wishlist' => [$product->id]])->requestCode('9876543210', 'Asha Customer');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $this->sentCode])->assertOk();
        $customer = User::query()->where('phone', '+919876543210')->firstOrFail();
        $this->assertAuthenticatedAs($customer, 'web');
        $this->assertSame('whatsapp', $customer->registration_source);
        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseHas('customer_wishlist_items', ['user_id' => $customer->id, 'product_id' => $product->id]);
        $this->assertTrue(CustomerEvent::query()->where('user_id', $customer->id)->firstOrFail()->properties['registration']);
        Event::assertDispatched(Registered::class);
    }

    public function test_login_tracks_activity_and_rejects_inactive_customers(): void
    {
        $this->prepareWhatsApp();
        $active = User::factory()->create(['phone' => '+919876543210', 'is_active' => true]);
        $inactive = User::factory()->create(['phone' => '+919000000000', 'is_active' => false]);

        $token = $this->requestCode('9000000000');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $this->sentCode])->assertForbidden();
        $this->assertGuest('web');

        $token = $this->requestCode('9876543210');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $this->sentCode])->assertOk();
        $this->assertAuthenticatedAs($active, 'web');
        $this->assertNotNull($active->fresh()->last_login_at);
        $this->assertDatabaseHas('customer_events', ['user_id' => $active->id, 'event_type' => 'login']);
        $this->assertNull($inactive->fresh()->last_login_at);
    }

    public function test_otp_remember_option_sets_a_thirty_day_cookie_only_when_selected(): void
    {
        $this->prepareWhatsApp();
        User::factory()->create(['phone' => '+919876543210']);

        $token = $this->requestCode('9876543210');
        $response = $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $this->sentCode, 'remember' => true])->assertOk();
        $rememberCookie = collect($response->headers->getCookies())->first(fn ($cookie) => str_starts_with($cookie->getName(), 'remember_web_'));
        $this->assertNotNull($rememberCookie);
        $this->assertEqualsWithDelta(60 * 60 * 24 * 30, $rememberCookie->getExpiresTime() - time(), 5);

        $this->postJson('/api/customer/logout')->assertOk();
        $this->travel(61)->seconds();
        $token = $this->requestCode('9876543210');
        $response = $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $this->sentCode, 'remember' => false])->assertOk();
        $this->assertNull(collect($response->headers->getCookies())->first(fn ($cookie) => str_starts_with($cookie->getName(), 'remember_web_')));
    }

    public function test_existing_phone_signs_in_and_duplicate_profile_email_is_rejected(): void
    {
        $this->prepareWhatsApp();
        $existing = User::factory()->create(['phone' => '+919876543210']);
        User::factory()->create(['email' => 'asha@example.com']);

        $token = $this->requestCode('9876543210');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $this->sentCode])->assertOk()->assertJsonPath('customer.id', $existing->id);
        $this->patchJson('/api/customer/me', ['email' => 'asha@example.com'])->assertUnprocessable();
        $this->assertDatabaseCount('users', 2);
    }

    public function test_login_activity_keeps_campaign_attribution(): void
    {
        $this->prepareWhatsApp();
        $this->get(route('customer.login', ['utm_source' => 'newsletter', 'utm_campaign' => 'winter']))->assertOk();

        $token = $this->requestCode('9876543210', 'Campaign Customer');
        $this->postJson('/api/customer/otp/verify', ['challenge_token' => $token, 'code' => $this->sentCode])->assertOk();

        $event = CustomerEvent::query()->firstOrFail();
        $this->assertSame('newsletter', $event->properties['attribution']['utm_source']);
        $this->assertSame('winter', $event->properties['attribution']['utm_campaign']);
    }
}
