<?php

namespace Tests\Feature;

use App\Mail\OrderCreditNote;
use App\Models\Admin;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class PaymentWebhookTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A basic feature test example.
     */
    public function test_example(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_signed_razorpay_refund_webhook_completes_refund_once_and_restock_once(): void
    {
        Mail::fake();
        $provider = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $provider->update(['webhook_secret' => 'refund_webhook_secret']);
        $admin = Admin::factory()->create();
        $user = User::factory()->create();
        $order = Order::query()->create([
            'user_id' => $user->id,
            'payment_provider_id' => $provider->id,
            'checkout_token' => (string) Str::uuid(),
            'status' => 'processing',
            'payment_status' => 'paid',
            'currency' => 'INR',
            'subtotal' => 100,
            'total' => 100,
            'gateway_order_id' => 'order_for_refund',
            'gateway_payment_id' => 'pay_for_refund',
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => '9876543210',
            'shipping_address' => ['line1' => 'Test address'],
            'paid_at' => now(),
            'stock_deducted_at' => now(),
        ]);
        $product = Product::factory()->create(['manage_stock' => true, 'stock_quantity' => 2]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 1,
            'unit_price' => 100,
            'line_total' => 100,
        ]);
        $refund = $order->refunds()->create([
            'uuid' => (string) Str::uuid(),
            'requested_by' => $admin->id,
            'method' => 'razorpay',
            'status' => 'pending',
            'amount' => 100,
            'currency' => 'INR',
            'gateway_payment_id' => 'pay_for_refund',
            'receipt' => (string) Str::uuid(),
            'reason' => 'Refund from Razorpay',
        ]);
        $payload = [
            'event' => 'refund.processed',
            'payload' => [
                'refund' => ['entity' => [
                    'id' => 'rfnd_webhook_1',
                    'amount' => 10000,
                    'currency' => 'INR',
                    'payment_id' => 'pay_for_refund',
                    'receipt' => $refund->receipt,
                    'status' => 'processed',
                ]],
                'payment' => ['entity' => ['id' => 'pay_for_refund']],
            ],
        ];
        $body = json_encode($payload, JSON_THROW_ON_ERROR);
        $headers = [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => hash_hmac('sha256', $body, 'refund_webhook_secret'),
        ];

        $this->call('POST', route('payment.webhook.razorpay'), [], [], [], $headers, $body)->assertOk();
        $this->call('POST', route('payment.webhook.razorpay'), [], [], [], $headers, $body)->assertOk();

        $this->assertSame('processed', $refund->fresh()->status);
        $this->assertSame('rfnd_webhook_1', $refund->fresh()->gateway_refund_id);
        $this->assertSame('100.00', $order->fresh()->refunded_total);
        $this->assertSame('refunded', $order->fresh()->refund_status);
        $this->assertSame(3, $product->fresh()->stock_quantity);
        $this->assertDatabaseCount('inventory_movements', 1);
        Mail::assertSentTimes(OrderCreditNote::class, 1);
    }

    public function test_razorpay_refund_webhook_rejects_an_invalid_signature(): void
    {
        $provider = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $provider->update(['webhook_secret' => 'refund_webhook_secret']);

        $this->call('POST', route('payment.webhook.razorpay'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => 'invalid',
        ], '{"event":"refund.processed"}')->assertBadRequest();
    }
}
