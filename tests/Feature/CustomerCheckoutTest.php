<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\Setting;
use App\Models\Shipment;
use App\Models\User;
use App\Payments\CourierGateway;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class CustomerCheckoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_incomplete_profile_cannot_open_checkout_or_place_an_order(): void
    {
        $user = User::factory()->create(['country' => null]);
        $product = Product::factory()->create();
        $this->addCartItem($user, $product, 1);
        $provider = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $token = (string) Str::uuid();

        $this->actingAs($user)->get(route('customer.checkout.show'))
            ->assertRedirect(route('customer.account', ['tab' => 'profile']));
        $this->withSession(['checkout_token' => $token])->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))
            ->assertRedirect(route('customer.account', ['tab' => 'profile']));
        $this->postJson(route('customer.checkout.place'), $this->checkoutInput($provider, $token))
            ->assertUnprocessable()
            ->assertJsonPath('profile_url', route('customer.account', ['tab' => 'profile']));
        $this->postJson(route('customer.checkout.token'))->assertUnprocessable();
        $this->assertDatabaseCount('orders', 0);
    }

    public function test_verified_email_customer_can_checkout_after_completing_profile(): void
    {
        $user = User::factory()->create(['phone' => null, 'country_code' => null, 'country' => 'India', 'registration_source' => 'email']);
        $product = Product::factory()->create();
        $this->addCartItem($user, $product, 1);

        $this->assertTrue($user->hasCompleteCustomerProfile());
        $this->actingAs($user)->get(route('customer.checkout.show'))->assertOk();
    }

    public function test_cod_checkout_clears_cart_and_deducts_stock_only_when_processing(): void
    {
        $user = User::factory()->completeCustomerProfile()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 250, 'stock_quantity' => 5, 'manage_stock' => true]);
        $provider = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $this->addCartItem($user, $product, 2);
        $token = (string) Str::uuid();

        $this->actingAs($user)->withSession(['checkout_token' => $token])
            ->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))->assertRedirect();

        $order = Order::query()->firstOrFail();
        $this->assertSame('pending', $order->payment_status);
        $this->assertSame('500.00', $order->total);
        $this->assertSame(5, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('orders', 1);
        $this->assertDatabaseCount('customer_cart_items', 0);

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->patch(route('admin.orders.status', $order), ['status' => 'processing'])
            ->assertRedirect(route('admin.orders.show', $order));
        $this->assertSame(3, $product->fresh()->stock_quantity);

        $this->post(route('admin.orders.shipments.store', $order), ['partner' => 'Manual Courier', 'tracking_number' => 'TRK123', 'status' => 'booked'])->assertRedirect();
        $this->assertSame('TRK123', $order->shipments()->firstOrFail()->tracking_number);

        $this->withSession(['checkout_token' => $token])
            ->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))->assertRedirect();
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(3, $product->fresh()->stock_quantity);
    }

    public function test_configured_courier_books_automatically_when_order_reaches_processing(): void
    {
        $this->app->bind(CourierGateway::class, fn (): CourierGateway => new class implements CourierGateway
        {
            public function isConfigured(): bool
            {
                return true;
            }

            public function book(Order $order): array
            {
                return ['partner' => 'API Courier', 'status' => 'booked', 'tracking_number' => 'AUTO123', 'provider_shipment_id' => 'shipment_123'];
            }

            public function cancel(Shipment $shipment): void {}

            public function sync(Shipment $shipment): array
            {
                return ['status' => 'in_transit', 'tracking_number' => 'AUTO123'];
            }
        });
        $user = User::factory()->completeCustomerProfile()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100, 'stock_quantity' => 5]);
        $this->addCartItem($user, $product, 1);
        $provider = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $token = (string) Str::uuid();
        $this->actingAs($user)->withSession(['checkout_token' => $token])->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))->assertRedirect();
        $order = Order::query()->firstOrFail();
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->patch(route('admin.orders.status', $order), ['status' => 'processing'])->assertRedirect();
        $this->assertSame('AUTO123', $order->shipments()->firstOrFail()->tracking_number);
        $this->post(route('admin.orders.shipments.sync', [$order, $order->shipments()->firstOrFail()]))->assertRedirect();
        $this->assertSame('in_transit', $order->shipments()->firstOrFail()->status);
        $this->assertDatabaseCount('shipments', 1);
    }

    public function test_admin_order_list_uses_real_orders_and_filters(): void
    {
        $admin = Admin::factory()->create();
        $cod = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $visible = Order::factory()->create(['payment_provider_id' => $cod->id, 'customer_name' => 'Visible Customer', 'status' => 'processing']);
        Order::factory()->create(['payment_provider_id' => $cod->id, 'customer_name' => 'Hidden Customer', 'status' => 'cancelled']);

        $this->actingAs($admin, 'admin')->get(route('admin.orders.index', ['status' => 'processing']))
            ->assertOk()->assertSeeText('Visible Customer')->assertDontSeeText('Hidden Customer')
            ->assertSee(route('admin.orders.show', $visible));
    }

    public function test_admin_cannot_mark_unverified_online_payment_paid_or_move_fulfillment_backward(): void
    {
        $admin = Admin::factory()->create();
        $stripe = PaymentProvider::query()->where('slug', 'stripe')->firstOrFail();
        $onlineOrder = Order::factory()->create(['payment_provider_id' => $stripe->id, 'payment_status' => 'initiated']);
        $this->actingAs($admin, 'admin')->patch(route('admin.orders.payment', $onlineOrder), ['payment_status' => 'paid'])->assertSessionHasErrors('payment_status');
        $this->assertSame('initiated', $onlineOrder->fresh()->payment_status);

        $cod = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $codOrder = Order::factory()->create(['payment_provider_id' => $cod->id, 'status' => 'processing']);
        $this->patch(route('admin.orders.status', $codOrder), ['status' => 'pending'])->assertSessionHasErrors('status');
        $this->assertSame('processing', $codOrder->fresh()->status);
    }

    public function test_only_ready_supported_providers_appear_at_checkout(): void
    {
        $user = User::factory()->completeCustomerProfile()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'stock_quantity' => 5]);
        $this->addCartItem($user, $product, 1);
        PaymentProvider::factory()->create(['name' => 'Unknown Pay', 'slug' => 'unknown-pay', 'is_active' => true]);
        PaymentProvider::query()->where('slug', 'stripe')->firstOrFail()->update(['is_active' => true]);

        $this->actingAs($user)->get(route('customer.checkout.show'))
            ->assertOk()->assertSeeText('Cash on Delivery')->assertDontSeeText('Unknown Pay')->assertDontSeeText('Stripe');
    }

    public function test_stripe_checkout_and_verified_return_mark_order_paid(): void
    {
        $user = User::factory()->completeCustomerProfile()->create();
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
        $user = User::factory()->completeCustomerProfile()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100, 'stock_quantity' => 5]);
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

    public function test_failed_razorpay_payment_can_retry_the_same_order(): void
    {
        $user = User::factory()->completeCustomerProfile()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100, 'stock_quantity' => 3]);
        $this->addCartItem($user, $product, 1);
        $provider = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $provider->update(['is_active' => true, 'public_key' => 'rzp_test_key', 'secret_key' => 'rzp_secret']);
        Http::fake(['api.razorpay.com/v1/orders' => Http::response(['id' => 'order_123']),
            'api.razorpay.com/v1/payments/pay_failed' => Http::response(['id' => 'pay_failed', 'order_id' => 'order_123', 'status' => 'failed', 'currency' => 'INR', 'amount' => 10000]),
            'api.razorpay.com/v1/payments/pay_ok' => Http::response(['id' => 'pay_ok', 'order_id' => 'order_123', 'status' => 'captured', 'currency' => 'INR', 'amount' => 10000])]);
        $token = (string) Str::uuid();
        $input = $this->checkoutInput($provider, $token);
        $this->actingAs($user)->withSession(['checkout_token' => $token])->post(route('customer.checkout.place'), $input)->assertOk();
        $order = Order::query()->firstOrFail();
        $this->postJson(route('customer.checkout.razorpay.confirm', $order), ['razorpay_order_id' => 'order_123', 'razorpay_payment_id' => 'pay_failed', 'razorpay_signature' => hash_hmac('sha256', 'order_123|pay_failed', 'rzp_secret')])->assertUnprocessable();
        $this->assertSame('failed', $order->fresh()->payment_status);
        $this->assertSame(3, $product->fresh()->stock_quantity);

        $this->withSession(['checkout_token' => $token])->post(route('customer.checkout.place'), $input)->assertOk();
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame('initiated', $order->fresh()->payment_status);
        $this->postJson(route('customer.checkout.razorpay.confirm', $order), ['razorpay_order_id' => 'order_123', 'razorpay_payment_id' => 'pay_ok', 'razorpay_signature' => hash_hmac('sha256', 'order_123|pay_ok', 'rzp_secret')])->assertOk();
        $this->assertSame('paid', $order->fresh()->payment_status);
        $this->assertSame(2, $product->fresh()->stock_quantity);
    }

    public function test_cashfree_return_verifies_order_status_with_gateway(): void
    {
        $user = User::factory()->completeCustomerProfile()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100, 'stock_quantity' => 5]);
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

    public function test_checkout_calculates_combo_coupon_shipping_and_coins_once(): void
    {
        $user = User::factory()->completeCustomerProfile()->create(['gehna_coins' => 100]);
        $first = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100, 'stock_quantity' => 10]);
        $second = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 50, 'stock_quantity' => 10]);
        $this->addCartItem($user, $first, 1);
        $this->addCartItem($user, $second, 1);
        $comboId = DB::table('combos')->insertGetId(['name' => 'Pair', 'slug' => 'pair', 'discount_type' => 'fixed', 'discount_value' => 10, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        DB::table('combo_product')->insert([['combo_id' => $comboId, 'product_id' => $first->id], ['combo_id' => $comboId, 'product_id' => $second->id]]);
        DB::table('coupons')->insert(['code' => 'SAVE5', 'type' => 'fixed', 'amount' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        Setting::query()->create(['scope' => 'shop', 'key' => 'shipping_charge', 'value' => '20']);
        $provider = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $token = (string) Str::uuid();
        $input = $this->checkoutInput($provider, $token) + ['coupon_code' => 'SAVE5', 'coins_to_redeem' => 50];

        $this->actingAs($user)->withSession(['checkout_token' => $token])->post(route('customer.checkout.place'), $input)->assertRedirect();
        $order = Order::query()->firstOrFail();
        $this->assertSame('150.00', $order->subtotal);
        $this->assertSame('10.00', $order->combo_discount);
        $this->assertSame('5.00', $order->coupon_discount);
        $this->assertSame('1.00', $order->coins_discount);
        $this->assertSame('20.00', $order->shipping_charge);
        $this->assertSame('154.00', $order->total);
        $this->assertSame(50, $user->fresh()->gehna_coins);
        $this->assertSame(1, DB::table('coupons')->where('code', 'SAVE5')->value('used_count'));

        $this->withSession(['checkout_token' => $token])->post(route('customer.checkout.place'), $input)->assertRedirect();
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(50, $user->fresh()->gehna_coins);
        $this->assertSame(1, DB::table('coupons')->where('code', 'SAVE5')->value('used_count'));

        $this->post(route('customer.checkout.cancel', $order), ['reason' => 'Changed my mind'])->assertRedirect();
        $this->assertSame(100, $user->fresh()->gehna_coins);
        $this->assertSame(0, DB::table('coupons')->where('code', 'SAVE5')->value('used_count'));
    }

    public function test_gehna_coin_coupon_rewards_once_after_delivery(): void
    {
        $user = User::factory()->completeCustomerProfile()->create(['gehna_coins' => 0]);
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100, 'stock_quantity' => 5]);
        $this->addCartItem($user, $product, 1);
        DB::table('coupons')->insert(['code' => 'COINS10', 'type' => 'gehna_coins', 'reward_coins' => 10, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()]);
        $provider = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $token = (string) Str::uuid();
        $this->actingAs($user)->withSession(['checkout_token' => $token])->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token) + ['coupon_code' => 'COINS10'])->assertRedirect();
        $order = Order::query()->firstOrFail();
        $this->assertSame(0, $user->fresh()->gehna_coins);
        $this->assertSame(10, $order->coupon_reward_coins);

        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->patch(route('admin.orders.status', $order), ['status' => 'delivered'])->assertRedirect();
        $this->assertSame(10, $user->fresh()->gehna_coins);
        $this->assertDatabaseCount('order_coin_rewards', 1);
        $this->patch(route('admin.orders.status', $order), ['status' => 'delivered'])->assertRedirect();
        $this->assertSame(10, $user->fresh()->gehna_coins);
    }

    public function test_delivered_customer_can_request_return_and_admin_can_review_it(): void
    {
        $user = User::factory()->completeCustomerProfile()->create();
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 100, 'stock_quantity' => 5, 'manage_stock' => true, 'return_days' => 7]);
        $this->addCartItem($user, $product, 2);
        $provider = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        $token = (string) Str::uuid();
        $this->actingAs($user)->withSession(['checkout_token' => $token])->post(route('customer.checkout.place'), $this->checkoutInput($provider, $token))->assertRedirect();
        $order = Order::query()->firstOrFail();
        $admin = Admin::factory()->create();
        $this->actingAs($admin, 'admin')->patch(route('admin.orders.status', $order), ['status' => 'delivered'])->assertRedirect();
        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->actingAs($user)->post(route('customer.checkout.returns.store', $order), [
            'items' => [['order_item_id' => $order->items()->firstOrFail()->id, 'quantity' => 1]],
            'reason' => 'Damaged', 'payout_method' => 'gehna_coins',
        ])->assertRedirect();
        $returnRequest = $order->returnRequests()->firstOrFail();
        $this->assertSame('requested', $returnRequest->status);
        $this->actingAs($admin, 'admin')->patch(route('admin.return-requests.update', $returnRequest), ['status' => 'approved'])->assertRedirect();
        $this->assertSame('approved', $returnRequest->fresh()->status);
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
