<?php

namespace Tests\Feature;

use App\Models\CustomerEvent;
use App\Models\Product;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class CustomerAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_creates_customer_logs_in_and_merges_guest_shopping(): void
    {
        Mail::fake();
        Event::fake([Registered::class]);
        $product = Product::factory()->create();

        $this->withSession(['cart' => [$product->id => 2], 'wishlist' => [$product->id]])
            ->post(route('customer.register.store'), [
                'name' => 'Asha Customer',
                'email' => 'ASHA@example.com',
                'phone' => '+91 (98765) 43210',
                'password' => 'password-123',
                'password_confirmation' => 'password-123',
            ])->assertRedirect(route('customer.account'));

        $customer = User::query()->where('email', 'asha@example.com')->firstOrFail();
        $this->assertAuthenticatedAs($customer, 'web');
        $this->assertSame('+919876543210', $customer->phone);
        $this->assertSame('website', $customer->registration_source);
        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseHas('customer_wishlist_items', ['user_id' => $customer->id, 'product_id' => $product->id]);
        $this->assertDatabaseHas('customer_events', ['user_id' => $customer->id, 'event_type' => 'login']);
        $this->assertTrue(CustomerEvent::query()->where('user_id', $customer->id)->firstOrFail()->properties['registration']);
        Event::assertDispatched(Registered::class);
    }

    public function test_login_tracks_activity_and_rejects_inactive_customers(): void
    {
        $active = User::factory()->create(['password' => 'password-123', 'is_active' => true]);
        $inactive = User::factory()->create(['password' => 'password-123', 'is_active' => false]);

        $this->post(route('customer.login.store'), ['email' => $inactive->email, 'password' => 'password-123'])
            ->assertSessionHasErrors('email');
        $this->assertGuest('web');

        $this->post(route('customer.login.store'), ['email' => $active->email, 'password' => 'password-123'])
            ->assertRedirect(route('customer.account'));
        $this->assertAuthenticatedAs($active, 'web');
        $this->assertNotNull($active->fresh()->last_login_at);
        $this->assertDatabaseHas('customer_events', ['user_id' => $active->id, 'event_type' => 'login']);
    }

    public function test_duplicate_registration_email_or_phone_is_rejected(): void
    {
        User::factory()->create(['email' => 'asha@example.com', 'phone' => '+919876543210']);

        $this->post(route('customer.register.store'), [
            'name' => 'Other Customer',
            'email' => 'ASHA@example.com',
            'phone' => '+91 98765 43210',
            'password' => 'password-123',
            'password_confirmation' => 'password-123',
        ])->assertSessionHasErrors(['email', 'phone']);

        $this->assertDatabaseCount('users', 1);
    }

    public function test_registration_activity_keeps_campaign_attribution(): void
    {
        Mail::fake();
        $this->get(route('customer.register', ['utm_source' => 'newsletter', 'utm_campaign' => 'winter']))->assertOk();

        $this->post(route('customer.register.store'), [
            'name' => 'Campaign Customer',
            'email' => 'campaign@example.com',
            'phone' => '+919876543210',
            'password' => 'password-123',
            'password_confirmation' => 'password-123',
        ])->assertRedirect(route('customer.account'));

        $event = CustomerEvent::query()->firstOrFail();
        $this->assertSame('newsletter', $event->properties['attribution']['utm_source']);
        $this->assertSame('winter', $event->properties['attribution']['utm_campaign']);
    }
}
