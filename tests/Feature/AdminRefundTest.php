<?php

namespace Tests\Feature;

use App\Mail\OrderCreditNote;
use App\Models\Admin;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\Refund;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminRefundTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_paid_orders_and_refund_history(): void
    {
        $admin = Admin::factory()->create();
        $customer = User::factory()->create(['name' => 'Refund Customer', 'email' => 'refund@example.com']);
        $order = $this->createPaidOrder($customer);
        $order->refunds()->create([
            'uuid' => (string) Str::uuid(),
            'method' => 'bank_transfer',
            'status' => 'pending',
            'amount' => 25,
            'currency' => 'INR',
            'reason' => 'Item returned',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders.return-and-refund'))
            ->assertOk()
            ->assertSeeText('Returns & Refunds')
            ->assertSeeText('Refund Customer')
            ->assertSeeText('refund@example.com')
            ->assertSeeText('Create refund')
            ->assertSeeText('Mark transfer complete')
            ->assertSeeText('50 Gehna Coins = ₹1');
    }

    public function test_admin_can_send_a_razorpayx_payout_and_complete_it_from_a_signed_webhook(): void
    {
        Http::preventStrayRequests();
        Mail::fake();
        Http::fake(function (Request $request) {
            if (str_ends_with($request->url(), '/contacts')) {
                return Http::response(['id' => 'cont_123']);
            }
            if (str_ends_with($request->url(), '/fund_accounts')) {
                return Http::response(['id' => 'fa_123']);
            }
            if (str_ends_with($request->url(), '/payouts')) {
                return Http::response([
                    'id' => 'pout_123',
                    'status' => 'queued',
                    'amount' => $request->data()['amount'],
                    'currency' => 'INR',
                    'fund_account_id' => $request->data()['fund_account_id'],
                    'reference_id' => $request->data()['reference_id'],
                ]);
            }

            return Http::response([], 404);
        });

        $admin = Admin::factory()->create();
        $customer = User::factory()->create(['name' => 'Refund Customer']);
        $order = $this->createPaidOrder($customer);
        $provider = PaymentProvider::query()->where('slug', 'razorpay')->firstOrFail();
        $provider->update([
            'payouts_active' => true,
            'payout_public_key' => 'rzpx_test_public',
            'payout_secret_key' => 'rzpx_test_secret',
            'payout_webhook_secret' => 'rzpx_webhook_secret',
            'payout_account_number' => '1234567890123456',
        ]);

        $this->actingAs($admin, 'admin')
            ->get(route('admin.orders.return-and-refund'))
            ->assertOk()
            ->assertSeeText('Payout through provider (automatic)')
            ->assertSeeText('Payout provider');

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'provider_payout',
                'payout_provider_id' => $provider->id,
                'payout_destination_type' => 'bank_account',
                'beneficiary_name' => 'Refund Customer',
                'account_number' => '1234567890',
                'ifsc' => 'HDFC0001234',
                'amount' => '25.00',
                'reason' => 'Customer return',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHas('success');
        $refund = Refund::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $refund->status);
        $this->assertSame('pout_123', $refund->gateway_payout_id);
        $this->assertSame('fa_123', $refund->payout_fund_account_id);
        $this->assertSame('1234567890', $refund->payout_destination['account_number']);
        $this->assertNotSame('1234567890', DB::table('refunds')->where('id', $refund->id)->value('payout_destination'));
        Http::assertSent(function (Request $request): bool {
            return str_ends_with($request->url(), '/payouts')
                && $request->hasHeader('X-Payout-Idempotency')
                && $request->data()['amount'] === 2500
                && $request->data()['account_number'] === '1234567890123456';
        });

        $event = [
            'event' => 'payout.processed',
            'payload' => ['payout' => ['entity' => [
                'id' => 'pout_123',
                'status' => 'processed',
                'amount' => 2500,
                'currency' => 'INR',
                'fund_account_id' => 'fa_123',
                'reference_id' => $refund->payout_reference_id,
                'utr' => 'UTR123',
            ]]],
        ];
        $body = json_encode($event, JSON_THROW_ON_ERROR);
        $this->call('POST', route('payment.webhook.razorpay-payouts'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_RAZORPAY_SIGNATURE' => hash_hmac('sha256', $body, 'rzpx_webhook_secret'),
        ], $body)->assertOk();

        $this->assertSame('processed', $refund->fresh()->status);
        $this->assertNull($refund->fresh()->payout_destination);
        $this->assertSame('25.00', $order->fresh()->refunded_total);
        Mail::assertSent(OrderCreditNote::class, $customer->email);
    }

    public function test_cashfree_success_is_not_final_until_the_acknowledgement_webhook(): void
    {
        Http::preventStrayRequests();
        Mail::fake();
        $createdTransfer = null;
        $transferPostCount = 0;
        Http::fake(function (Request $request) use (&$createdTransfer, &$transferPostCount) {
            if ($request->method() === 'GET') {
                if ($createdTransfer === null) {
                    return Http::response(['message' => 'Transfer not found'], 404);
                }

                return Http::response([
                    'transfer_id' => $createdTransfer['transfer_id'],
                    'cf_transfer_id' => 'cf_123',
                    'transfer_amount' => $createdTransfer['transfer_amount'],
                    'status' => 'PENDING',
                ]);
            }

            $createdTransfer = $request->data();
            $transferPostCount++;

            return Http::response([
                'transfer_id' => $createdTransfer['transfer_id'],
                'cf_transfer_id' => 'cf_123',
                'transfer_amount' => $createdTransfer['transfer_amount'],
                'status' => 'PENDING',
            ]);
        });

        $admin = Admin::factory()->create();
        $customer = User::factory()->create();
        $order = $this->createPaidOrder($customer);
        $provider = PaymentProvider::query()->where('slug', 'cashfree')->firstOrFail();
        $provider->update([
            'payouts_active' => true,
            'environment' => 'live',
            'payout_environment' => 'test',
            'payout_public_key' => 'cashfree_payout_id',
            'payout_secret_key' => 'cashfree_payout_secret',
            'payout_webhook_secret' => null,
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'provider_payout',
                'payout_provider_id' => $provider->id,
                'payout_destination_type' => 'vpa',
                'beneficiary_name' => 'Refund Customer',
                'vpa' => 'refund.customer@example',
                'amount' => '25.00',
                'reason' => 'Customer return',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'));

        $refund = Refund::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $refund->status);
        $this->assertSame('cf_123', $refund->gateway_payout_id);
        $this->assertNotSame('refund.customer@example', DB::table('refunds')->where('id', $refund->id)->value('payout_destination'));
        $payoutReference = $refund->payout_reference_id;

        $this->actingAs($admin, 'admin')
            ->post(route('admin.refunds.retry', $refund))
            ->assertRedirect(route('admin.orders.return-and-refund'));
        $this->assertSame('pending', $refund->fresh()->status);
        $this->assertSame($payoutReference, $refund->fresh()->payout_reference_id);
        $this->assertSame(1, $refund->fresh()->payout_attempt);
        $this->assertSame(1, $transferPostCount);
        Http::assertSent(fn (Request $request): bool => str_starts_with($request->url(), 'https://sandbox.cashfree.com/payout/transfers')
            && $request->hasHeader('x-client-secret', 'cashfree_payout_secret'));

        $successBody = json_encode([
            'type' => 'TRANSFER_SUCCESS',
            'data' => [
                'transfer_id' => $refund->payout_reference_id,
                'cf_transfer_id' => 'cf_123',
                'status' => 'SUCCESS',
                'status_code' => 'SENT_TO_BENEFICIARY',
                'transfer_amount' => 25,
            ],
        ], JSON_THROW_ON_ERROR);
        $successTimestamp = (string) time();
        $this->call('POST', route('payment.webhook.cashfree-payouts'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_TIMESTAMP' => $successTimestamp,
            'HTTP_X_WEBHOOK_SIGNATURE' => base64_encode(hash_hmac('sha256', $successTimestamp.$successBody, 'cashfree_payout_secret', true)),
        ], $successBody)->assertOk();
        $this->assertSame('pending', $refund->fresh()->status);
        $this->assertSame('0.00', $order->fresh()->refunded_total);

        $acknowledgedBody = json_encode([
            'type' => 'TRANSFER_ACKNOWLEDGED',
            'data' => [
                'transfer_id' => $refund->payout_reference_id,
                'cf_transfer_id' => 'cf_123',
                'status' => 'SUCCESS',
                'status_code' => 'COMPLETED',
                'transfer_amount' => 25,
            ],
        ], JSON_THROW_ON_ERROR);
        $acknowledgedTimestamp = (string) time();
        $this->call('POST', route('payment.webhook.cashfree-payouts'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_X_WEBHOOK_TIMESTAMP' => $acknowledgedTimestamp,
            'HTTP_X_WEBHOOK_SIGNATURE' => base64_encode(hash_hmac('sha256', $acknowledgedTimestamp.$acknowledgedBody, 'cashfree_payout_secret', true)),
        ], $acknowledgedBody)->assertOk();

        $this->assertSame('processed', $refund->fresh()->status);
        $this->assertSame('25.00', $order->fresh()->refunded_total);
        Mail::assertSent(OrderCreditNote::class, $customer->email);
    }

    public function test_stripe_payout_uses_the_customers_linked_connect_account(): void
    {
        Http::preventStrayRequests();
        Mail::fake();
        Http::fake(function (Request $request) {
            if (str_ends_with($request->url(), '/accounts/acct_test123')) {
                return Http::response(['id' => 'acct_test123', 'payouts_enabled' => true]);
            }
            if (str_ends_with($request->url(), '/transfers')) {
                return Http::response([
                    'id' => 'tr_123',
                    'amount' => $request->data()['amount'],
                    'currency' => $request->data()['currency'],
                    'destination' => $request->data()['destination'],
                ]);
            }
            if (str_ends_with($request->url(), '/payouts')) {
                return Http::response([
                    'id' => 'po_123',
                    'amount' => $request->data()['amount'],
                    'currency' => $request->data()['currency'],
                    'status' => 'pending',
                ]);
            }

            return Http::response([], 404);
        });

        $admin = Admin::factory()->create();
        $customer = User::factory()->create(['stripe_connect_account_id' => 'acct_test123']);
        $order = $this->createPaidOrder($customer);
        $provider = PaymentProvider::query()->where('slug', 'stripe')->firstOrFail();
        $provider->update([
            'payouts_active' => true,
            'payout_secret_key' => 'sk_test_payout',
            'payout_webhook_secret' => 'stripe_payout_webhook',
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'provider_payout',
                'payout_provider_id' => $provider->id,
                'amount' => '25.00',
                'reason' => 'Customer return',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'));

        $refund = Refund::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $refund->status);
        $this->assertSame('tr_123', $refund->gateway_transfer_id);
        $this->assertSame('po_123', $refund->gateway_payout_id);
        $this->assertSame('acct_test123', $refund->payout_destination['stripe_connect_account_id']);
        Http::assertSent(function (Request $request): bool {
            return str_ends_with($request->url(), '/transfers')
                && $request->data()['destination'] === 'acct_test123'
                && $request->hasHeader('Idempotency-Key');
        });
        Http::assertSent(function (Request $request): bool {
            return str_ends_with($request->url(), '/payouts')
                && $request->hasHeader('Stripe-Account', 'acct_test123')
                && $request->hasHeader('Idempotency-Key');
        });

        $event = [
            'id' => 'evt_payout_123',
            'type' => 'payout.paid',
            'account' => 'acct_test123',
            'data' => ['object' => [
                'id' => 'po_123',
                'object' => 'payout',
                'status' => 'paid',
                'amount' => 2500,
                'currency' => 'inr',
                'metadata' => ['refund_uuid' => $refund->uuid],
            ]],
        ];
        $body = json_encode($event, JSON_THROW_ON_ERROR);
        $timestamp = (string) time();
        $signature = hash_hmac('sha256', $timestamp.'.'.$body, 'stripe_payout_webhook');
        $this->call('POST', route('payment.webhook.stripe-payouts'), [], [], [], [
            'CONTENT_TYPE' => 'application/json',
            'HTTP_STRIPE_SIGNATURE' => 't='.$timestamp.',v1='.$signature,
        ], $body)->assertOk();

        $this->assertSame('processed', $refund->fresh()->status);
        $this->assertSame('25.00', $order->fresh()->refunded_total);
        $this->assertSame('acct_test123', $refund->fresh()->payout_destination['stripe_connect_account_id']);
        Mail::assertSent(OrderCreditNote::class, $customer->email);
    }

    public function test_guest_is_redirected_from_refund_management(): void
    {
        $this->get(route('admin.orders.return-and-refund'))
            ->assertRedirect(route('admin.login'));
    }

    public function test_approved_return_limits_linked_refunds_and_updates_status(): void
    {
        Mail::fake();
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();
        $order = $this->createPaidOrder($customer);
        $product = Product::factory()->create();
        $item = $order->items()->create(['product_id' => $product->id, 'product_name' => $product->name, 'quantity' => 2, 'unit_price' => 50, 'line_total' => 100]);
        $returnRequest = $order->returnRequests()->create(['user_id' => $customer->id, 'status' => 'approved', 'payout_method' => 'gehna_coins', 'reason' => 'Damaged']);
        $returnRequest->items()->create(['order_item_id' => $item->id, 'quantity' => 1]);

        $this->actingAs($admin, 'admin')->post(route('admin.orders.refunds.store', $order), [
            'method' => 'bank_transfer', 'amount' => '10.00', 'reason' => 'Return approved', 'return_request_id' => $returnRequest->id,
        ])->assertSessionHasErrors('method');

        $this->actingAs($admin, 'admin')->post(route('admin.orders.refunds.store', $order), [
            'method' => 'gehna_coins', 'amount' => '60.00', 'reason' => 'Return approved', 'return_request_id' => $returnRequest->id,
        ])->assertSessionHasErrors('amount');
        $this->assertDatabaseCount('refunds', 0);

        $this->post(route('admin.orders.refunds.store', $order), [
            'method' => 'gehna_coins', 'amount' => '50.00', 'reason' => 'Return approved', 'return_request_id' => $returnRequest->id,
        ])->assertRedirect();
        $this->assertSame('refunded', $returnRequest->fresh()->status);
        $this->assertSame(2500, $customer->fresh()->gehna_coins);
        $this->assertSame($returnRequest->id, $order->refunds()->firstOrFail()->return_request_id);
    }

    public function test_admin_can_download_invoice_and_processed_credit_note_pdfs(): void
    {
        $admin = Admin::factory()->create();
        $order = $this->createPaidOrder(User::factory()->create());
        $order->items()->create(['product_name' => 'Sample product', 'quantity' => 1, 'unit_price' => 100, 'line_total' => 100]);
        $refund = $order->refunds()->create(['uuid' => (string) Str::uuid(), 'method' => 'bank_transfer', 'status' => 'processed', 'amount' => 10, 'currency' => 'INR', 'reason' => 'Return']);

        $invoice = $this->actingAs($admin, 'admin')->get(route('admin.orders.invoice.pdf', $order))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $creditNote = $this->get(route('admin.refunds.credit-note.pdf', $refund))->assertOk()->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringStartsWith('%PDF-1.4', $invoice->getContent());
        $this->assertStringContainsString('%%EOF', $creditNote->getContent());
    }

    public function test_razorpay_refund_uses_idempotent_request_and_stays_pending_until_processed(): void
    {
        Http::preventStrayRequests();
        Mail::fake();
        Http::fake([
            'api.razorpay.com/v1/payments/pay_123/refund' => Http::response([
                'id' => 'rfnd_123',
                'amount' => 2500,
                'currency' => 'INR',
                'payment_id' => 'pay_123',
                'status' => 'pending',
            ]),
        ]);
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();
        $order = $this->createPaidOrder($customer);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'razorpay',
                'amount' => '25.00',
                'reason' => 'Customer return',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHas('success');

        $refund = Refund::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $refund->status);
        $this->assertSame('rfnd_123', $refund->gateway_refund_id);
        $this->assertSame(2500, $refund->payload['razorpay_response']['amount']);
        $this->assertSame('0.00', $order->fresh()->refunded_total);
        $this->assertSame('pending', $order->fresh()->refund_status);
        Mail::assertNothingSent();

        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://api.razorpay.com/v1/payments/pay_123/refund'
                && $request->hasHeader('X-Refund-Idempotency')
                && $request->data()['amount'] === 2500
                && $request->data()['speed'] === 'normal';
        });
    }

    public function test_full_razorpay_refund_updates_order_restock_and_emails_credit_note(): void
    {
        Http::preventStrayRequests();
        Mail::fake();
        Http::fake([
            'api.razorpay.com/v1/payments/pay_123/refund' => Http::response([
                'id' => 'rfnd_full',
                'amount' => 10000,
                'currency' => 'INR',
                'payment_id' => 'pay_123',
                'status' => 'processed',
            ]),
        ]);
        $admin = Admin::factory()->create();
        $customer = User::factory()->create(['email' => 'paid-refund@example.com']);
        $order = $this->createPaidOrder($customer);
        $product = Product::factory()->create(['manage_stock' => true, 'stock_quantity' => 3]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'unit_price' => 50,
            'line_total' => 100,
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'razorpay',
                'amount' => '100.00',
                'reason' => 'Full order refund',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHas('success');

        $refund = Refund::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('processed', $refund->status);
        $this->assertSame('refunded', $order->fresh()->refund_status);
        $this->assertSame('100.00', $order->fresh()->refunded_total);
        $this->assertNotNull($order->fresh()->inventory_restocked_at);
        $this->assertSame(5, $product->fresh()->stock_quantity);
        $this->assertDatabaseHas('inventory_movements', [
            'product_id' => $product->id,
            'type' => 'refund',
            'quantity' => 2,
            'stock_before' => 3,
            'stock_after' => 5,
        ]);
        Mail::assertSent(OrderCreditNote::class, 'paid-refund@example.com');
    }

    public function test_gehna_coins_are_credited_at_fifty_coins_per_rupee(): void
    {
        Mail::fake();
        $admin = Admin::factory()->create();
        $customer = User::factory()->create(['gehna_coins' => 100]);
        $order = $this->createPaidOrder($customer, 'razorpay', '20.24');

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'gehna_coins',
                'amount' => '20.24',
                'reason' => 'Return credited as coins',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHas('success');

        $refund = Refund::query()->where('order_id', $order->id)->firstOrFail();
        $customer->refresh();
        $this->assertSame(1112, $customer->gehna_coins);
        $this->assertSame(1012, $refund->coins_credited);
        $this->assertSame('20.24', $order->fresh()->refunded_total);
        $this->assertDatabaseHas('gehna_coin_transactions', [
            'user_id' => $customer->id,
            'refund_id' => $refund->id,
            'coins' => 1012,
            'balance_after' => 1112,
        ]);
        Mail::assertSent(OrderCreditNote::class, $customer->email);
    }

    public function test_bank_transfer_refund_waits_for_admin_completion(): void
    {
        Mail::fake();
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();
        $order = $this->createPaidOrder($customer);
        $product = Product::factory()->create(['manage_stock' => true, 'stock_quantity' => 3]);
        $order->items()->create([
            'product_id' => $product->id,
            'product_name' => $product->name,
            'quantity' => 2,
            'unit_price' => 50,
            'line_total' => 100,
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'bank_transfer',
                'amount' => '100.00',
                'reason' => 'Bank transfer refund',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHas('success');

        $refund = Refund::query()->where('order_id', $order->id)->firstOrFail();
        $this->assertSame('pending', $refund->status);
        $this->assertSame('0.00', $order->fresh()->refunded_total);
        $this->assertSame(3, $product->fresh()->stock_quantity);
        Mail::assertNothingSent();

        $this->patch(route('admin.refunds.complete', $refund))
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHas('success');

        $this->assertSame('processed', $refund->fresh()->status);
        $this->assertSame($admin->id, $refund->fresh()->processed_by);
        $this->assertSame('100.00', $order->fresh()->refunded_total);
        $this->assertSame('refunded', $order->fresh()->refund_status);
        $this->assertSame(5, $product->fresh()->stock_quantity);
        Mail::assertSent(OrderCreditNote::class, $customer->email);
    }

    public function test_credit_note_retry_is_rejected_until_refund_is_processed(): void
    {
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();
        $order = $this->createPaidOrder($customer);
        $refund = $order->refunds()->create([
            'uuid' => (string) Str::uuid(),
            'requested_by' => $admin->id,
            'method' => 'bank_transfer',
            'status' => 'pending',
            'amount' => 25,
            'currency' => 'INR',
            'reason' => 'Transfer not sent yet',
        ]);

        $this->actingAs($admin, 'admin')
            ->post(route('admin.refunds.credit-note', $refund))
            ->assertUnprocessable();
    }

    public function test_refund_amount_cannot_exceed_paid_amount_after_pending_refunds(): void
    {
        Http::preventStrayRequests();
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();
        $order = $this->createPaidOrder($customer);
        $order->refunds()->create([
            'uuid' => (string) Str::uuid(),
            'method' => 'bank_transfer',
            'status' => 'pending',
            'amount' => 80,
            'currency' => 'INR',
            'reason' => 'Existing pending transfer',
        ]);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'razorpay',
                'amount' => '21.00',
                'reason' => 'Exceeds remaining balance',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHasErrors([
                'amount' => 'The refund amount exceeds the remaining refundable amount.',
            ]);

        $this->assertDatabaseCount('refunds', 1);
        $this->assertSame('0.00', $order->fresh()->refunded_total);
    }

    public function test_razorpay_refund_requires_a_captured_payment_transaction(): void
    {
        Http::preventStrayRequests();
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();
        $order = $this->createPaidOrder($customer, 'razorpay', '100.00', false);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'razorpay',
                'amount' => '20.00',
                'reason' => 'No capture record',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHasErrors([
                'method' => 'This order has no matching captured Razorpay payment.',
            ]);

        $this->assertDatabaseCount('refunds', 0);
    }

    public function test_coin_refunds_reject_values_that_cannot_be_credited_as_whole_coins(): void
    {
        $admin = Admin::factory()->create();
        $customer = User::factory()->create();
        $order = $this->createPaidOrder($customer);

        $this->actingAs($admin, 'admin')
            ->from(route('admin.orders.return-and-refund'))
            ->post(route('admin.orders.refunds.store', $order), [
                'method' => 'gehna_coins',
                'amount' => '0.01',
                'reason' => 'Odd paise amount',
            ])
            ->assertRedirect(route('admin.orders.return-and-refund'))
            ->assertSessionHasErrors([
                'amount' => 'Gehna Coin refunds must use ₹0.02 increments at 50 coins per rupee.',
            ]);

        $this->assertSame(0, $customer->fresh()->gehna_coins);
        $this->assertDatabaseCount('refunds', 0);
    }

    private function createPaidOrder(User $user, string $providerSlug = 'razorpay', string $total = '100.00', bool $withCapturedPayment = true): Order
    {
        $provider = PaymentProvider::query()->where('slug', $providerSlug)->firstOrFail();
        if ($providerSlug === 'razorpay') {
            $provider->update(['public_key' => 'rzp_test_public', 'secret_key' => 'rzp_test_secret']);
        }

        $gatewayPaymentId = $providerSlug === 'razorpay' ? 'pay_123' : null;
        $order = Order::query()->create([
            'user_id' => $user->id,
            'payment_provider_id' => $provider->id,
            'checkout_token' => (string) Str::uuid(),
            'status' => 'processing',
            'payment_status' => 'paid',
            'currency' => 'INR',
            'subtotal' => $total,
            'total' => $total,
            'gateway_order_id' => 'order_123',
            'gateway_payment_id' => $gatewayPaymentId,
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => '9876543210',
            'shipping_address' => ['line1' => 'Test address'],
            'paid_at' => now(),
            'stock_deducted_at' => now(),
        ]);

        if ($withCapturedPayment) {
            $order->transactions()->create([
                'payment_provider_id' => $provider->id,
                'type' => 'payment',
                'status' => 'captured',
                'amount' => $total,
                'currency' => 'INR',
                'gateway_order_id' => 'order_123',
                'gateway_payment_id' => $gatewayPaymentId ?? 'pay_other_123',
            ]);
        }

        return $order;
    }
}
