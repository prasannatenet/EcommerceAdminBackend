<?php

namespace Tests\Feature;

use App\Models\CartSession;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerShoppingTest extends TestCase
{
    use RefreshDatabase;

    public function test_product_view_is_recorded_once_per_half_hour(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create();

        $this->actingAs($customer)->get(route('customer.product', $product))->assertOk();
        $this->get(route('customer.product', $product))->assertOk();

        $this->assertDatabaseCount('customer_events', 1);
        $this->assertDatabaseHas('customer_events', ['user_id' => $customer->id, 'product_id' => $product->id, 'event_type' => 'product_view']);
    }

    public function test_cart_actions_create_snapshots_and_activity(): void
    {
        $customer = User::factory()->create();
        $product = Product::factory()->create(['sale_price' => 75]);

        $this->actingAs($customer)->post(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 2])->assertRedirect();
        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 2]);
        $this->assertDatabaseHas('cart_session_items', ['product_id' => $product->id, 'product_name' => $product->name, 'quantity' => 2, 'line_total' => 150]);
        $this->assertDatabaseHas('customer_events', ['user_id' => $customer->id, 'event_type' => 'add_to_cart']);

        $originalName = $product->name;
        $product->update(['name' => 'Renamed Product', 'sale_price' => 99]);
        $this->put(route('customer.cart.update', $product), ['quantity' => 3])->assertRedirect(route('customer.cart'));
        $this->assertDatabaseHas('cart_session_items', ['product_id' => $product->id, 'product_name' => $originalName, 'quantity' => 3, 'unit_price' => 75, 'line_total' => 225]);

        $this->put(route('customer.cart.update', $product), ['quantity' => 0])->assertRedirect(route('customer.cart'));
        $this->assertDatabaseMissing('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id]);
        $this->assertDatabaseHas('customer_events', ['user_id' => $customer->id, 'event_type' => 'remove_from_cart']);
        $this->assertDatabaseHas('cart_session_items', ['product_id' => $product->id, 'product_name' => $originalName]);
    }

    public function test_guest_cart_is_saved_in_session_and_merged_at_login(): void
    {
        $customer = User::factory()->create(['password' => 'password-123']);
        $product = Product::factory()->create();

        $this->post(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 3])->assertRedirect();
        $this->post(route('customer.login.store'), ['email' => $customer->email, 'password' => 'password-123'])
            ->assertRedirect(route('customer.account'));

        $this->assertDatabaseHas('customer_cart_items', ['user_id' => $customer->id, 'product_id' => $product->id, 'quantity' => 3]);
    }

    public function test_deactivated_customer_cannot_keep_using_an_existing_session(): void
    {
        $customer = User::factory()->create(['is_active' => false]);
        $product = Product::factory()->create();

        $this->actingAs($customer)->post(route('customer.cart.add'), ['product_id' => $product->id, 'quantity' => 1])
            ->assertForbidden();

        $this->assertDatabaseMissing('customer_cart_items', ['user_id' => $customer->id]);
    }

    public function test_inactive_cart_is_marked_abandoned_once(): void
    {
        $cartSession = CartSession::factory()->create(['last_activity_at' => now()->subMinutes(31)]);

        $this->assertSame(1, CartSession::markAbandoned());
        $this->assertSame(0, CartSession::markAbandoned());
        $this->assertSame('abandoned', $cartSession->fresh()->status);
        $this->assertDatabaseHas('customer_events', ['cart_session_id' => $cartSession->id, 'event_type' => 'cart_abandoned']);
        $this->assertDatabaseCount('customer_events', 1);
    }
}
