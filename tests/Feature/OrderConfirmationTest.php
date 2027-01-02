<?php

namespace Tests\Feature;

use App\Jobs\SendOrderWhatsAppConfirmation;
use App\Mail\OrderInvoice;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\Setting;
use App\Models\User;
use App\Payments\CheckoutService;
use App\Services\WhatsAppOtpSender;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Str;
use Tests\TestCase;

class OrderConfirmationTest extends TestCase
{
    use RefreshDatabase;

    public function test_cod_order_queues_customer_email_and_whatsapp_once(): void
    {
        Mail::fake();
        Queue::fake([SendOrderWhatsAppConfirmation::class]);
        $user = User::factory()->completeCustomerProfile()->create(['email' => 'buyer@example.com']);
        $product = Product::factory()->create(['product_type' => 'simple', 'status' => 'published', 'sale_price' => 250]);
        $provider = PaymentProvider::query()->where('slug', 'cod')->firstOrFail();
        DB::table('customer_cart_items')->insert(['user_id' => $user->id, 'product_id' => $product->id, 'variation_key' => '', 'quantity' => 2, 'created_at' => now(), 'updated_at' => now()]);
        $token = (string) Str::uuid();

        $checkout = app(CheckoutService::class);
        $order = $checkout->createOrder($user, $provider, [
            'phone' => '9876543210', 'line1' => '1 Market Road', 'city' => 'Delhi',
            'state' => 'Delhi', 'postal_code' => '110001',
        ], $token);
        $checkout->confirmCod($order);
        $checkout->confirmCod($order);

        $this->assertModelExists($order);
        Mail::assertQueued(OrderInvoice::class, fn (OrderInvoice $mail): bool => $mail->hasTo('buyer@example.com') && $mail->order->id === $order->id);
        Queue::assertPushed(SendOrderWhatsAppConfirmation::class, fn (SendOrderWhatsAppConfirmation $job): bool => $job->orderId === $order->id);
        Queue::assertPushedTimes(SendOrderWhatsAppConfirmation::class, 1);
    }

    public function test_whatsapp_confirmation_sends_order_items_and_total_to_customer(): void
    {
        foreach (['enabled' => '1', 'phone_number_id' => '12345', 'template_language' => 'en', 'order_confirmation_template_name' => 'order_confirmation_list', 'order_confirmation_image' => 'https://example.com/order.jpg'] as $key => $value) {
            Setting::query()->create(['scope' => 'whatsapp', 'key' => $key, 'value' => $value]);
        }
        $token = new Setting(['scope' => 'whatsapp', 'key' => 'access_token']);
        $token->mergeCasts(['value' => 'encrypted']);
        $token->value = 'test-token';
        $token->save();
        $order = Order::factory()->create(['customer_name' => 'Jane Buyer', 'customer_phone' => '9876543210', 'total' => 500]);
        $order->items()->create(['product_name' => 'Gold Ring', 'sku' => 'RING', 'quantity' => 2, 'unit_price' => 250, 'line_total' => 500]);
        Http::preventStrayRequests();
        Http::fake(['https://graph.facebook.com/*' => Http::response(['messages' => [['id' => 'wamid.order']]], 200)]);

        (new SendOrderWhatsAppConfirmation($order->id))->handle(app(WhatsAppOtpSender::class));

        Http::assertSent(fn (Request $request): bool => $request['to'] === '919876543210'
            && $request['template']['name'] === 'order_confirmation_list'
            && $request['template']['components'] === [
                ['type' => 'header', 'parameters' => [['type' => 'image', 'image' => ['link' => 'https://example.com/order.jpg']]]],
                ['type' => 'body', 'parameters' => [
                    ['type' => 'text', 'text' => 'Jane Buyer'],
                    ['type' => 'text', 'text' => (string) $order->id],
                    ['type' => 'text', 'text' => '2 x Gold Ring'],
                    ['type' => 'text', 'text' => 'INR 500.00'],
                ]],
            ]);
    }
}
