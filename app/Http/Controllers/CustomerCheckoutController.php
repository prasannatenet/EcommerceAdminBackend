<?php

namespace App\Http\Controllers;

use App\Models\CustomerEvent;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Payments\CheckoutService;
use App\Payments\GatewayService;
use App\Payments\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Throwable;

class CustomerCheckoutController extends Controller
{
    public function show(Request $request): View
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);
        $items = DB::table('customer_cart_items')->where('user_id', $user->id)->get();
        $products = Product::query()->whereIn('id', $items->pluck('product_id'))->get()->keyBy('id');
        $providers = PaymentProvider::query()->where('is_active', true)->whereIn('slug', ['cod', 'razorpay', 'stripe', 'cashfree'])->get()->filter(fn (PaymentProvider $provider): bool => $provider->isReady());
        $checkoutToken = $request->session()->get('checkout_token');
        if (! $checkoutToken) {
            $checkoutToken = (string) Str::uuid();
            $request->session()->put('checkout_token', $checkoutToken);
        }

        return view('frontend.customer-checkout', compact('items', 'products', 'providers', 'checkoutToken', 'user'));
    }

    public function place(Request $request, CheckoutService $checkout, GatewayService $gateways): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);
        $data = $request->validate([
            'checkout_token' => ['required', 'uuid'],
            'payment_provider_id' => ['required', 'integer', Rule::exists('payment_providers', 'id')],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
            'billing_line1' => ['nullable', 'required_with:billing_line2,billing_city,billing_state,billing_postal_code', 'string', 'max:255'],
            'billing_line2' => ['nullable', 'string', 'max:255'],
            'billing_city' => ['nullable', 'required_with:billing_line1', 'string', 'max:120'],
            'billing_state' => ['nullable', 'required_with:billing_line1', 'string', 'max:120'],
            'billing_postal_code' => ['nullable', 'required_with:billing_line1', 'string', 'max:20'],
            'coupon_code' => ['nullable', 'string', 'max:255'],
            'coins_to_redeem' => ['nullable', 'integer', 'min:0'],
        ]);
        abort_unless(hash_equals((string) $request->session()->get('checkout_token'), $data['checkout_token']), 419);
        $provider = PaymentProvider::query()->findOrFail($data['payment_provider_id']);
        if (! $provider->isReady()) {
            return back()->withErrors(['payment_provider_id' => 'This payment method is unavailable.'])->withInput();
        }

        $address = array_intersect_key($data, array_flip(['phone', 'line1', 'line2', 'city', 'state', 'postal_code']));
        $billingAddress = filled($data['billing_line1'] ?? null)
            ? ['line1' => $data['billing_line1'], 'line2' => $data['billing_line2'] ?? '', 'city' => $data['billing_city'], 'state' => $data['billing_state'], 'postal_code' => $data['billing_postal_code']]
            : $address;
        $order = $checkout->createOrder($user, $provider, $address, $data['checkout_token'], [...array_intersect_key($data, array_flip(['coupon_code', 'coins_to_redeem'])), 'billing_address' => $billingAddress]);
        if ($order->payment_status === 'paid' || $order->status === 'cancelled') {
            return redirect()->route('customer.checkout.order', $order);
        }
        if ($provider->slug === 'cod') {
            $checkout->confirmCod($order);
            $request->session()->forget('checkout_token');

            return redirect()->route('customer.checkout.order', $order);
        }

        try {
            $payment = $gateways->begin($order);
        } catch (Throwable $exception) {
            Log::error('Payment initiation failed.', ['order_id' => $order->id, 'provider' => $provider->slug, 'error' => $exception->getMessage()]);

            return back()->withErrors(['payment_provider_id' => 'The payment provider is unavailable. Please try again.']);
        }
        CustomerEvent::record($request, $user, 'checkout_started', ['order_id' => $order->id], ['order_reference' => (string) $order->id, 'total' => $order->total]);
        if ($payment['type'] === 'redirect') {
            return redirect()->away($payment['url']);
        }

        return view('frontend.customer-payment', compact('order', 'payment', 'provider'));
    }

    public function order(Request $request, Order $order): View
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load(['items', 'paymentProvider', 'returnRequests.items.orderItem', 'shipments']);

        return view('frontend.customer-order', compact('order'));
    }

    public function cancel(Request $request, Order $order, OrderService $orders): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $data = $request->validate(['reason' => ['required', 'string', 'max:1000']]);
        if (! in_array($order->status, ['pending', 'processing'], true)) {
            return back()->withErrors(['order' => 'Only pending or processing orders can be cancelled.']);
        }
        $orders->changeStatus($order, 'cancelled', $data['reason'], true);

        return redirect()->route('customer.checkout.order', $order)->with('success', 'Order cancelled. Paid orders still require an admin refund.');
    }

    public function returned(Request $request, Order $order, GatewayService $gateways, CheckoutService $checkout): RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load('paymentProvider');
        try {
            if ($order->paymentProvider->slug === 'stripe' && $request->filled('session_id') && $gateways->stripeIsPaid($order, (string) $request->query('session_id'))) {
                $checkout->complete($order, $order->gateway_session_id);
            } elseif ($order->paymentProvider->slug === 'cashfree' && $gateways->cashfreeIsPaid($order)) {
                $checkout->complete($order, $order->gateway_order_id);
            }
        } catch (Throwable $exception) {
            Log::warning('Payment return verification pending.', ['order_id' => $order->id, 'error' => $exception->getMessage()]);
        }

        if ($order->fresh()->payment_status === 'paid') {
            $request->session()->forget('checkout_token');
        }

        return redirect()->route('customer.checkout.order', $order);
    }

    public function confirmRazorpay(Request $request, Order $order, GatewayService $gateways, CheckoutService $checkout, OrderService $orders): JsonResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        abort_unless($order->paymentProvider->slug === 'razorpay', 404);
        $data = $request->validate([
            'razorpay_order_id' => ['required', 'string'],
            'razorpay_payment_id' => ['required', 'string'],
            'razorpay_signature' => ['required', 'string'],
        ]);
        if (! hash_equals((string) $order->gateway_order_id, $data['razorpay_order_id'])) {
            return response()->json(['message' => 'Payment order mismatch.'], 422);
        }
        $expected = hash_hmac('sha256', $order->gateway_order_id.'|'.$data['razorpay_payment_id'], $order->paymentProvider->secret_key);
        if (! hash_equals($expected, $data['razorpay_signature'])) {
            return response()->json(['message' => 'Payment signature mismatch.'], 422);
        }
        try {
            $paymentState = $gateways->razorpayPaymentState($order, $data['razorpay_payment_id']);
            if ($paymentState === 'failed') {
                $orders->changePaymentStatus($order, 'failed');

                return response()->json(['message' => 'Payment failed. You can retry checkout.'], 422);
            }
            if ($paymentState !== 'captured') {
                return response()->json(['message' => 'Payment has not been captured.'], 422);
            }
        } catch (Throwable $exception) {
            Log::warning('Razorpay payment verification failed.', ['order_id' => $order->id, 'error' => $exception->getMessage()]);

            return response()->json(['message' => 'Payment verification is pending.'], 503);
        }
        $checkout->complete($order, $data['razorpay_payment_id']);
        $request->session()->forget('checkout_token');

        return response()->json(['redirect_url' => route('customer.checkout.order', $order)]);
    }
}
