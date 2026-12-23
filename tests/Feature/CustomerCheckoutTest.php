<?php

namespace Tests\Feature;

use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_cod_checkout_creates_one_order_and_deducts_stock_once(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 250, 'stock_quantity' => 5, 'manage_stock' => true]);
        $provider = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $this->addCartItem($user, $product, 2);
        $token = (string) Str::uuid();

        $this->actingAs($user)->withSession(['checkout_token' => $token])
            ->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('500.00', $order->total);
        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('customer_cart_items', 0);

        $this->withSession(['checkout_token' => $token])
            ->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))->assertRedirect();
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(3, $product->fresh()->stock_quantity);
    }

    public function test_only_ready_supported_providers_appear_at_checkout(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published']);
        $this->addCartItem($user, $product, 1);
        PaymentProvider::factory()->create(['name' => 'Unknown Pay', 'slug' => 'unknown-pay', 'is_active' => true]);
        PaymentProvider::query()->where('slug', 'stripe')->firstOrFail()->update(['is_active' => true]);

        $this->actingAs($user)->get(route('customer.checkout.show'))
            ->assertOk()->assertSeeText('Cash on Delivery')->assertDontSeeText('Unknown Pay')->assertDontSeeText('Stripe');
    }

    public function test_stripe_checkout_and_verified_return_mark_order_paid(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100, 'stock_quantity' => 4, 'manage_stock' => true]);
        $this->addCartItem($user, $product, 1);
        $provider = PaymentProvider::query()->where('slug', 'stripe')->firstOrFail();
        $provider->update(['is_active' => true, 'secret_key' => 'sk_test_secret', 'webhook_secret' => 'whsec_test']);
        Http::fake(['api.stripe.com/v1/checkout/sessions' => Http::response(['id' => 'cs_test_123', 'url' => 'https://checkout.stripe.com/test'], 200), 'api.stripe.com/v1/checkout/sessions/cs_test_123' => Http::response(['id' => 'cs_test_123', 'payment_status' => 'paid', 'client_reference_id' => '1', 'amount_total' => 10000, 'currency' => 'inr'], 200)]);
        $token = (string) Str::uuid();

        $this->actingAs($user)->withSession(['checkout_token' => $token])
            ->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))
            ->assertRedirect('https://checkout.stripe.com/test');
        $order = Order::query()->firstOrFail();
        $this->assertSame('initiated', $order->payment_status);

        $this->get(route('customer.checkout.return', $order).'?session_id=cs_test_123')->assertRedirect(route('customer.checkout.order', $order));
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame(3, $product->fresh()->stock_quantity);
    }

    public function test_razorpay_confirmation_requires_signature_and_captured_payment(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100]);
        $this->addCartItem($user, $product, 1);
        $provider = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $provider->update(['is_active' => true, 'public_key' => 'rzp_test_key', 'secret_key' => 'rzp_secret']);
        Http::fake(['api.razorpay.com/v1/orders' => Http::response(['id' => 'order_123'], 200), 'api.razorpay.com/v1/payments/pay_123' => Http::response(['id' => 'pay_123', 'order_id' => 'order_123', 'status' => 'captured', 'currency' => 'INR', 'amount' => 10000], 200)]);
        $token = (string) Str::uuid();

        $this->actingAs($user)->withSession(['checkout_token' => $token])
            ->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))->assertOk();
        $order = Order::query()->firstOrFail();
        $payload = ['razorpay_order_id' => 'order_123', 'razorpay_payment_id' => 'pay_123', 'razorpay_signature' => 'wrong'];
        $this->postJson(route('customer.checkout.razorpay.confirm', $order), $payload)->assertUnprocessable();
        $this->assertSame('initiated', $order->fresh()->payment_status);

        $payload['razorpay_signature'] = hash_hmac('sha256', 'order_123|pay_123', 'rzp_secret');
        $this->postJson(route('customer.checkout.razorpay.confirm', $order), $payload)->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    public function test_cashfree_return_verifies_order_status_with_gateway(): void
    {
        $user = User::factory()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100]);
        $this->addCartItem($user, $product, 1);
        $provider = PaymentProvider::query()->where('slug', 'cashfree')->firstOrFail();
        $provider->update(['is_active' => true, 'public_key' => 'cf_app_id', 'secret_key' => 'cf_secret']);
        Http::fake(['sandbox.cashfree.com/pg/orders' => Http::response(['payment_session_id' => 'session_123'], 200), 'sandbox.cashfree.com/pg/orders/store_1' => Http::response(['order_id' => 'store_1', 'order_status' => 'PAID', 'order_currency' => 'INR', 'order_amount' => 100], 200)]);
        $token = (string) Str::uuid();

        $this->actingAs($user)->withSession(['checkout_token' => $token])
            ->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))->assertOk()->assertSee('session_123');
        $order = Order::query()->firstOrFail();
        $this->get(route('customer.checkout.return', $order))->assertRedirect(route('customer.checkout.order', $order));
        $this->assertSame('paid', $order->fresh()->payment_status);
    }

    private function addCartItem(User $user, Product $product, int $quantity): void
    {
        DB::table('customer_cart_items')->insert(['user_id' => $user->id, 'product_id' => $product->id, 'variation_key' => '', 'quantity' => $quantity, 'created_at' => now(), 'updated_at' => now()]);
    }

    /** @return array<string, string|int> */
    private function checkoutInput(PaymentProvider $provider, string $token): array
    {
        return ['checkout_token' => $token, 'payment_provider_id' => $provider->id, 'phone' => '9876543210', 'line1' => '1 Market Road', 'city' => 'Delhi', 'state' => 'Delhi', 'postal_code' => '110001'];
    }
}
