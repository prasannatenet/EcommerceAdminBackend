<?php

namespace App\Http\Controllers;

use App\Models\CustomerEvent;
use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\Product;
use App\Models\Setting;
use App\Payments\CheckoutService;
use App\Payments\GatewayService;
use App\Payments\OrderService;
use App\Support\GehnaCoinConversion;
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
    public function show(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);
        if (! $user->hasCompleteCustomerProfile()) {
            return redirect()->route('customer.account', ['tab' => 'profile'])
                ->with('profile_notice', 'Complete your profile before placing an order.');
        }
        $items = DB::table('customer_cart_items')->where('user_id', $user->id)->get();
        $products = Product::query()->whereIn('id', $items->pluck('product_id'))->get()->keyBy('id');
        $savedAddresses = DB::table('customer_addresses')->where('user_id', $user->id)
            ->orderByDesc('is_primary')->orderBy('id')->get()->map(fn (object $address): array => (array) $address);
        $primaryAddress = $savedAddresses->first(fn (array $address): bool => (bool) $address['is_primary']);
        $shopSettings = Setting::query()->where('scope', 'shop')->whereIn('key', ['shipping_charge', 'free_shipping_threshold', 'shop_name'])->pluck('value', 'key');
        $subtotalPaise = $items->sum(fn ($item): int => (int) round((float) ($products->get($item->product_id)?->sale_price ?? 0) * 100) * (int) $item->quantity);
        $freeDeliveryThresholdPaise = max(0, (int) round((float) ($shopSettings['free_shipping_threshold'] ?? 0) * 100));
        $configuredShippingChargePaise = max(0, (int) round((float) ($shopSettings['shipping_charge'] ?? 0) * 100));
        $freeDeliveryThreshold = $freeDeliveryThresholdPaise / 100;
        $shippingCharge = ($freeDeliveryThresholdPaise > 0 && $subtotalPaise >= $freeDeliveryThresholdPaise)
            ? 0
            : $configuredShippingChargePaise / 100;
        $shopName = filled($shopSettings['shop_name'] ?? null) ? trim((string) $shopSettings['shop_name']) : 'Sellzy';
        $coupons = DB::table('coupons')
            ->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->where(fn ($query) => $query->whereNull('max_uses')->orWhereColumn('used_count', '<', 'max_uses'))
            ->orderByDesc('id')
            ->get();
        $appliedCouponCode = $request->session()->get('checkout_coupon_code');
        if (filled($appliedCouponCode)) {
            $appliedCoupon = $coupons->first(fn (object $coupon): bool => strcasecmp((string) $coupon->code, (string) $appliedCouponCode) === 0);
            if (! $appliedCoupon || ($appliedCoupon->min_order_amount !== null && $subtotalPaise < (int) round((float) $appliedCoupon->min_order_amount * 100))) {
                $request->session()->forget('checkout_coupon_code');
                $appliedCouponCode = null;
            } else {
                $appliedCouponCode = (string) $appliedCoupon->code;
            }
        }
        $coinsPerRupee = GehnaCoinConversion::coinsPerRupee();
        $providers = PaymentProvider::query()->where('is_active', true)->whereIn('slug', ['cod', 'razorpay', 'stripe', 'cashfree'])->get()->filter(fn (PaymentProvider $provider): bool => $provider->isReady());
        $checkoutToken = (string) Str::uuid();
        $request->session()->put('checkout_token', $checkoutToken);

        $subtotal = $subtotalPaise / 100;

        return view('frontend.checkout', compact('items', 'products', 'providers', 'checkoutToken', 'user', 'shippingCharge', 'freeDeliveryThreshold', 'coinsPerRupee', 'shopName', 'coupons', 'subtotal', 'savedAddresses', 'primaryAddress', 'appliedCouponCode'));
    }

    public function refreshToken(Request $request): JsonResponse
    {
        abort_unless($request->user()->is_active, 403);
        if (! $request->user()->hasCompleteCustomerProfile()) {
            return response()->json(['message' => 'Complete your profile before placing an order.', 'profile_url' => route('customer.account', ['tab' => 'profile'])], 422);
        }
        $checkoutToken = (string) Str::uuid();
        $request->session()->put('checkout_token', $checkoutToken);

        return response()->json(['checkout_token' => $checkoutToken]);
    }

    public function applyCoupon(Request $request): JsonResponse
    {
        abort_unless($request->user()->is_active, 403);
        if (! $request->user()->hasCompleteCustomerProfile()) {
            return response()->json(['message' => 'Complete your profile before placing an order.', 'profile_url' => route('customer.account', ['tab' => 'profile'])], 422);
        }
        $data = $request->validate(['coupon_code' => ['nullable', 'string', 'max:255']]);
        $couponCode = trim((string) ($data['coupon_code'] ?? ''));
        if ($couponCode === '') {
            $request->session()->forget('checkout_coupon_code');

            return response()->json(['coupon_code' => null]);
        }

        $coupon = DB::table('coupons')->where('code', $couponCode)->where('is_active', true)
            ->where(fn ($query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn ($query) => $query->whereNull('expires_at')->orWhere('expires_at', '>=', now()))
            ->where(fn ($query) => $query->whereNull('max_uses')->orWhereColumn('used_count', '<', 'max_uses'))
            ->first();
        if (! $coupon) {
            return response()->json(['message' => 'This coupon is unavailable.'], 422);
        }

        $items = DB::table('customer_cart_items')->where('user_id', $request->user()->id)->get();
        $products = Product::query()->whereIn('id', $items->pluck('product_id'))->get()->keyBy('id');
        $subtotalPaise = $items->sum(fn (object $item): int => (int) round((float) ($products->get($item->product_id)?->sale_price ?? 0) * 100) * (int) $item->quantity);
        if ($coupon->min_order_amount !== null && $subtotalPaise < (int) round((float) $coupon->min_order_amount * 100)) {
            return response()->json(['message' => 'Your cart does not meet this coupon’s minimum order amount.'], 422);
        }

        $request->session()->put('checkout_coupon_code', (string) $coupon->code);

        return response()->json(['coupon_code' => (string) $coupon->code]);
    }

    public function place(Request $request, CheckoutService $checkout, GatewayService $gateways): View|RedirectResponse|JsonResponse
    {
        $user = $request->user();
        abort_unless($user->is_active, 403);
        if (! $user->hasCompleteCustomerProfile()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Complete your profile before placing an order.', 'profile_url' => route('customer.account', ['tab' => 'profile'])], 422);
            }

            return redirect()->route('customer.account', ['tab' => 'profile'])
                ->with('profile_notice', 'Complete your profile before placing an order.');
        }
        $data = $request->validate([
            'checkout_token' => ['required', 'uuid'],
            'payment_provider_id' => ['required', 'integer', Rule::exists('payment_providers', 'id')],
            'phone' => ['required', 'string', 'min:7', 'max:32'],
            'line1' => ['required', 'string', 'max:255'],
            'line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:120'],
            'state' => ['required', 'string', 'max:120'],
            'postal_code' => ['required', 'string', 'max:20'],
            'billing_same_as_shipping' => ['nullable', 'boolean'],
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
            if ($request->expectsJson()) {
                return response()->json(['message' => 'This payment method is unavailable.'], 422);
            }

            return back()->withErrors(['payment_provider_id' => 'This payment method is unavailable.'])->withInput();
        }

        $address = array_intersect_key($data, array_flip(['phone', 'line1', 'line2', 'city', 'state', 'postal_code']));
        $billingAddress = ! $request->boolean('billing_same_as_shipping') && filled($data['billing_line1'] ?? null)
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

            if ($request->expectsJson()) {
                return response()->json(['message' => 'The payment provider is unavailable. Please try again.'], 503);
            }

            return back()->withErrors(['payment_provider_id' => 'The payment provider is unavailable. Please try again.']);
        }
        CustomerEvent::record($request, $user, 'checkout_started', ['order_id' => $order->id], ['order_reference' => (string) $order->id, 'total' => $order->total]);
        if ($provider->slug === 'razorpay' && $request->expectsJson()) {
            $shopName = Setting::query()->where('scope', 'shop')->where('key', 'shop_name')->value('value');

            return response()->json([
                'type' => 'razorpay',
                'key' => $payment['key'],
                'gateway_order_id' => $payment['gateway_order_id'],
                'amount' => (int) round((float) $order->total * 100),
                'currency' => $order->currency ?: 'INR',
                'shop_name' => filled($shopName) ? trim((string) $shopName) : 'Vasuh Jewels & Crafts',
                'description' => 'Order #'.$order->id,
                'prefill' => ['name' => $order->customer_name, 'email' => $order->customer_email, 'contact' => $order->customer_phone],
                'confirm_url' => route('customer.checkout.razorpay.confirm', $order),
            ]);
        }
        if ($payment['type'] === 'redirect') {
            return redirect()->away($payment['url']);
        }

        $shopName = Setting::query()->where('scope', 'shop')->where('key', 'shop_name')->value('value');
        $shopName = filled($shopName) ? trim((string) $shopName) : 'Vasuh Jewels & Crafts';

        return view('frontend.payment', compact('order', 'payment', 'provider', 'shopName'));
    }

    public function order(Request $request, Order $order): View|RedirectResponse
    {
        abort_unless($order->user_id === $request->user()->id, 404);
        $order->load(['items', 'paymentProvider', 'returnRequests.items.orderItem', 'shipments']);

        if ($order->payment_status !== 'paid' && $order->paymentProvider?->slug !== 'cod') {
            return redirect()->route('customer.checkout.show')->withErrors(['payment' => 'Your payment was not completed, so this order has not been placed. You can try again from checkout.']);
        }

        return view('frontend.order_detail', compact('order'));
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
