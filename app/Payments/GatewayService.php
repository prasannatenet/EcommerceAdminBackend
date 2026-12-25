<?php

namespace App\Payments;

use App\Models\Order;
use App\Models\Refund;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class GatewayService
{
    /** @return array<string, string> */
    public function begin(Order $order): array
    {
        return Cache::lock('payment-init:'.$order->id, 15)->block(5, function () use ($order): array {
            $order->refresh()->load('paymentProvider');

            $payment = match ($order->paymentProvider->slug) {
                'stripe' => $this->stripeCheckout($order),
                'razorpay' => $this->razorpayCheckout($order),
                'cashfree' => $this->cashfreeCheckout($order),
                default => throw new RuntimeException('Unsupported online payment provider.'),
            };
            if ($order->payment_status === 'failed') {
                $order->update(['payment_status' => 'initiated']);
                $order->transactions()->where('type', 'payment')->latest('id')->first()?->update(['status' => 'initiated']);
            }

            return $payment;
        });
    }

    /** @return array<string, string> */
    private function stripeCheckout(Order $order): array
    {
        $provider = $order->paymentProvider;
        if ($order->gateway_session_id) {
            $session = Http::withToken($provider->secret_key)->timeout(10)->get('https://api.stripe.com/v1/checkout/sessions/'.$order->gateway_session_id)->throw()->json();

            return ['type' => 'redirect', 'url' => $session['url']];
        }

        $response = Http::withToken($provider->secret_key)->asForm()->withHeaders(['Idempotency-Key' => 'store-order-'.$order->id])->timeout(10)
            ->post('https://api.stripe.com/v1/checkout/sessions', [
                'mode' => 'payment',
                'success_url' => route('customer.checkout.return', ['order' => $order]).'?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('customer.checkout.show'),
                'client_reference_id' => (string) $order->id,
                'customer_email' => $order->customer_email,
                'line_items' => [['price_data' => ['currency' => 'inr', 'unit_amount' => (int) round((float) $order->total * 100), 'product_data' => ['name' => 'Order #'.$order->id]], 'quantity' => 1]],
            ])->throw()->json();

        if (blank($response['id'] ?? null) || blank($response['url'] ?? null)) {
            throw new RuntimeException('Stripe did not return a checkout session.');
        }
        $order->update(['gateway_session_id' => $response['id'], 'gateway_order_id' => $response['id']]);

        return ['type' => 'redirect', 'url' => $response['url']];
    }

    /** @return array<string, string> */
    private function razorpayCheckout(Order $order): array
    {
        $provider = $order->paymentProvider;
        if (! $order->gateway_order_id) {
            $response = Http::withBasicAuth($provider->public_key, $provider->secret_key)->timeout(10)
                ->post('https://api.razorpay.com/v1/orders', ['amount' => (int) round((float) $order->total * 100), 'currency' => 'INR', 'receipt' => 'order-'.$order->id])->throw()->json();
            if (blank($response['id'] ?? null)) {
                throw new RuntimeException('Razorpay did not return an order ID.');
            }
            $order->update(['gateway_order_id' => $response['id']]);
        }

        return ['type' => 'razorpay', 'key' => $provider->public_key, 'gateway_order_id' => $order->gateway_order_id];
    }

    /** @return array<string, mixed> */
    public function createRazorpayRefund(Refund $refund): array
    {
        $refund->loadMissing(['order.paymentProvider']);
        $provider = $refund->order->paymentProvider;
        $amountPaise = (int) round((float) $refund->amount * 100);

        $response = Http::withBasicAuth($provider->public_key, $provider->secret_key)
            ->withHeaders(['X-Refund-Idempotency' => $refund->uuid])
            ->connectTimeout(3)
            ->timeout(20)
            ->post('https://api.razorpay.com/v1/payments/'.rawurlencode((string) $refund->gateway_payment_id).'/refund', [
                'amount' => $amountPaise,
                'speed' => 'normal',
                'receipt' => $refund->receipt,
                'notes' => [
                    'refund_uuid' => $refund->uuid,
                    'order_id' => (string) $refund->order_id,
                    'reason' => mb_substr($refund->reason, 0, 255),
                ],
            ])->throw();

        $payload = $response->json();
        if (! is_array($payload)) {
            throw new RuntimeException('Razorpay returned an invalid refund response.');
        }

        return $payload;
    }

    /** @return array<string, string> */
    private function cashfreeCheckout(Order $order): array
    {
        $provider = $order->paymentProvider;
        if (! $order->gateway_session_id) {
            $response = Http::withHeaders($this->cashfreeHeaders($order))->timeout(10)
                ->post($this->cashfreeBase($order).'/orders', [
                    'order_id' => 'store_'.$order->id,
                    'order_amount' => (float) $order->total,
                    'order_currency' => 'INR',
                    'customer_details' => ['customer_id' => (string) $order->user_id, 'customer_name' => $order->customer_name, 'customer_email' => $order->customer_email, 'customer_phone' => $order->customer_phone],
                    'order_meta' => ['return_url' => route('customer.checkout.return', ['order' => $order]), 'notify_url' => route('payment.webhook.cashfree')],
                ])->throw()->json();
            if (blank($response['payment_session_id'] ?? null)) {
                throw new RuntimeException('Cashfree did not return a payment session.');
            }
            $order->update(['gateway_order_id' => 'store_'.$order->id, 'gateway_session_id' => $response['payment_session_id']]);
        }

        return ['type' => 'cashfree', 'session_id' => $order->gateway_session_id, 'environment' => $provider->environment];
    }

    public function stripeIsPaid(Order $order, string $sessionId): bool
    {
        if (! hash_equals((string) $order->gateway_session_id, $sessionId)) {
            return false;
        }
        $session = Http::withToken($order->paymentProvider->secret_key)->timeout(10)->get('https://api.stripe.com/v1/checkout/sessions/'.$sessionId)->throw()->json();

        return ($session['id'] ?? null) === $sessionId && ($session['payment_status'] ?? null) === 'paid'
            && (string) ($session['client_reference_id'] ?? '') === (string) $order->id
            && (int) ($session['amount_total'] ?? -1) === (int) round((float) $order->total * 100)
            && strtolower($session['currency'] ?? '') === 'inr';
    }

    public function razorpayIsCaptured(Order $order, string $paymentId): bool
    {
        return $this->razorpayPaymentState($order, $paymentId) === 'captured';
    }

    public function razorpayPaymentState(Order $order, string $paymentId): string
    {
        $provider = $order->paymentProvider;
        $payment = Http::withBasicAuth($provider->public_key, $provider->secret_key)->timeout(10)
            ->get('https://api.razorpay.com/v1/payments/'.$paymentId)->throw()->json();

        if (($payment['id'] ?? null) !== $paymentId || ($payment['order_id'] ?? null) !== $order->gateway_order_id
            || ($payment['currency'] ?? null) !== 'INR'
            || (int) ($payment['amount'] ?? -1) !== (int) round((float) $order->total * 100)) {
            return 'mismatch';
        }

        return match ($payment['status'] ?? null) {
            'captured' => 'captured',
            'failed' => 'failed',
            default => 'pending',
        };
    }

    public function cashfreeIsPaid(Order $order): bool
    {
        $response = Http::withHeaders($this->cashfreeHeaders($order))->timeout(10)
            ->get($this->cashfreeBase($order).'/orders/'.$order->gateway_order_id)->throw()->json();

        return ($response['order_id'] ?? null) === $order->gateway_order_id && ($response['order_status'] ?? null) === 'PAID'
            && strtoupper($response['order_currency'] ?? '') === 'INR'
            && (int) round((float) ($response['order_amount'] ?? -1) * 100) === (int) round((float) $order->total * 100);
    }

    /** @return array<string, string> */
    private function cashfreeHeaders(Order $order): array
    {
        return ['x-api-version' => '2025-01-01', 'x-client-id' => $order->paymentProvider->public_key, 'x-client-secret' => $order->paymentProvider->secret_key];
    }

    private function cashfreeBase(Order $order): string
    {
        return $order->paymentProvider->environment === 'live' ? 'https://api.cashfree.com/pg' : 'https://sandbox.cashfree.com/pg';
    }
}
