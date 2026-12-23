<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>Order #{{ $order->id }} | Sellzy</title></head>
<body class="min-h-screen bg-gray-50 p-4 antialiased"><main class="mx-auto mt-8 max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
    <a href="{{ route('customer.shop') }}" class="text-sm font-semibold text-primary">Continue shopping</a>
    <h1 class="mt-4 text-2xl font-bold text-light-primary-text">Order #{{ $order->id }}</h1>
    <p class="mt-2 text-sm">Order status: <strong>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</strong></p>
    <p class="mt-1 text-sm">Payment: <strong>{{ ucfirst($order->payment_status) }}</strong> via {{ $order->paymentProvider->name }}</p>
    @if($order->status === 'requires_attention')<p class="mt-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-900">Payment was recorded, but stock needs review. Please contact support before expecting dispatch.</p>@endif
    <div class="mt-5 divide-y divide-gray-100">@foreach($order->items as $item)<div class="flex justify-between py-3 text-sm"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><span>₹{{ number_format((float) $item->line_total, 2) }}</span></div>@endforeach</div>
    <p class="mt-4 text-right text-lg font-bold">Total ₹{{ number_format((float) $order->total, 2) }}</p>
</main></body></html>
