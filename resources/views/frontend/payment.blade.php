<!doctype html>
<html lang="en"><head>@include('components.frontend.favicon')<meta charset="utf-8"><meta name="csrf-token" content="{{ csrf_token() }}"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>Complete payment | {{ $shopName }}</title></head>
<body class="min-h-screen bg-gray-50 p-4 antialiased"><main class="mx-auto mt-20 max-w-xl rounded-2xl bg-white p-6 text-center shadow-sm">
    <h1 class="text-2xl font-bold text-light-primary-text">Complete your payment</h1><p class="mt-2 text-sm text-light-secondary-text">Order #{{ $order->id }} · ₹{{ number_format((float) $order->total, 2) }} via {{ $provider->name }}</p>
    <p id="payment-message" class="mt-4 text-sm text-light-secondary-text">Use the button below to open secure checkout.</p>
    <button id="open-payment" type="button" class="mt-5 rounded-full bg-primary px-6 py-2 text-sm font-bold text-white">Pay now</button>
    <p class="mt-5"><a href="{{ route('customer.checkout.order', $order) }}" class="text-sm font-semibold text-primary">View order status</a></p>
</main>
@if($payment['type'] === 'razorpay')
<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.getElementById('open-payment').addEventListener('click', function () {
    const checkout = new Razorpay({key: @json($payment['key']), amount: {{ (int) round((float) $order->total * 100) }}, currency: 'INR', order_id: @json($payment['gateway_order_id']), name: @json($shopName), prefill: {name: @json($order->customer_name), email: @json($order->customer_email), contact: @json($order->customer_phone)}, handler: async function (result) {
        const response = await fetch(@json(route('customer.checkout.razorpay.confirm', $order)), {method: 'POST', headers: {'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json'}, body: JSON.stringify(result)});
        const data = await response.json();
        if (response.ok && data.redirect_url) { window.location.assign(data.redirect_url); } else { document.getElementById('payment-message').textContent = data.message || 'Payment verification is pending. Check your order status.'; }
    }});
    checkout.open();
});
</script>
@elseif($payment['type'] === 'cashfree')
<script src="https://sdk.cashfree.com/js/v3/cashfree.js"></script>
<script>
document.getElementById('open-payment').addEventListener('click', function () {
    Cashfree({mode: @json($payment['environment'] === 'live' ? 'production' : 'sandbox')}).checkout({paymentSessionId: @json($payment['session_id']), redirectTarget: '_self'});
});
</script>
@endif
</body></html>
