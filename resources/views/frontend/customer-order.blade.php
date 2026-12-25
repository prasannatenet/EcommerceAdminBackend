<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>Order #{{ $order->id }} | <x-admin.shop-name /></title></head>
<body class="min-h-screen bg-gray-50 p-4 antialiased">
  <main class="mx-auto mt-8 max-w-3xl space-y-5">
    <div class="rounded-2xl bg-white p-6 shadow-sm">
      <a href="{{ route('customer.shop') }}" class="text-sm font-semibold text-primary">Continue shopping</a>
      <h1 class="mt-4 text-2xl font-bold text-light-primary-text">Order #{{ $order->id }}</h1>
      <p class="mt-2 text-sm">Order status: <strong>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</strong></p>
      <p class="mt-1 text-sm">Payment: <strong>{{ ucfirst($order->payment_status) }}</strong> via {{ $order->paymentProvider->name }}</p>
      @if ($order->status === 'requires_attention')<p class="mt-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-900">Payment was recorded, but stock needs review. Please contact support before dispatch.</p>@endif
      @if ($order->status === 'cancelled' && $order->payment_status === 'paid')<p class="mt-3 rounded-xl bg-amber-50 p-3 text-sm text-amber-900">Your order is cancelled. The paid amount still needs an admin refund.</p>@endif
    </div>
    @if (session('success'))<div role="status" class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>@endif
    @if ($errors->any())<div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"><ul class="list-disc pl-5">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    <section class="rounded-2xl bg-white p-6 shadow-sm">
      <h2 class="text-lg font-bold">Items</h2>
      <div class="mt-3 divide-y divide-gray-100">@foreach($order->items as $item)<div class="flex justify-between gap-3 py-3 text-sm"><span>{{ $item->product_name }} × {{ $item->quantity }}</span><span>₹{{ number_format((float) $item->line_total, 2) }}</span></div>@endforeach</div>
      <p class="mt-4 text-right text-lg font-bold">Total ₹{{ number_format((float) $order->total, 2) }}</p>
      @if ($order->coupon_reward_coins > 0)<p class="mt-1 text-right text-sm">Coupon reward: {{ $order->coupon_reward_coins }} Gehna Coins {{ $order->coupon_reward_credited_at ? 'credited' : 'on delivery' }}</p>@endif
      <p class="mt-2 text-right text-sm">Refunded ₹{{ number_format((float) $order->refunded_total, 2) }} · {{ ucfirst(str_replace('_', ' ', $order->refund_status)) }}</p>
    </section>
    @if (in_array($order->status, ['pending', 'processing'], true))
      <form method="POST" action="{{ route('customer.checkout.cancel', $order) }}" class="space-y-3 rounded-2xl bg-white p-6 shadow-sm">@csrf
        <h2 class="text-lg font-bold">Cancel order</h2>
        <label for="cancellation-reason" class="block text-sm font-medium">Reason</label>
        <textarea id="cancellation-reason" name="reason" required maxlength="1000" class="w-full rounded-xl border border-gray-300 p-3">{{ old('reason') }}</textarea>
        <button class="rounded-full bg-red-600 px-5 py-2 text-sm font-semibold text-white">Cancel order</button>
      </form>
    @endif
    @if ($order->status === 'delivered')
      <section class="rounded-2xl bg-white p-6 shadow-sm">
        <h2 class="text-lg font-bold">Request a return</h2>
        <p class="mt-1 text-sm text-light-secondary-text">Enter the quantity to return for each item. Leave 0 for items you are keeping.</p>
        <form method="POST" action="{{ route('customer.checkout.returns.store', $order) }}" class="mt-4 space-y-4">@csrf
          @foreach ($order->items as $item)
            <div class="flex items-center justify-between gap-3 border-b border-gray-100 pb-3 text-sm">
              <label for="return-qty-{{ $item->id }}">{{ $item->product_name }} (ordered {{ $item->quantity }})</label>
              <input type="hidden" name="items[{{ $loop->index }}][order_item_id]" value="{{ $item->id }}">
              <input id="return-qty-{{ $item->id }}" type="number" name="items[{{ $loop->index }}][quantity]" value="0" min="0" max="{{ $item->quantity }}" class="h-10 w-20 rounded-lg border border-gray-300 px-3">
            </div>
          @endforeach
          <label class="block text-sm font-medium">Reason<textarea name="reason" required maxlength="1000" class="mt-1 block w-full rounded-xl border border-gray-300 p-3">{{ old('reason') }}</textarea></label>
          <label class="block text-sm font-medium">Payout method<select name="payout_method" required class="mt-1 block h-10 w-full rounded-lg border border-gray-300 px-3"><option value="bank">Bank transfer</option><option value="upi">UPI</option><option value="gehna_coins">Gehna Coins</option></select></label>
          <div class="grid gap-3 sm:grid-cols-2"><input name="beneficiary_name" placeholder="Bank beneficiary name" class="h-10 rounded-lg border border-gray-300 px-3"><input name="account_number" placeholder="Bank account number" class="h-10 rounded-lg border border-gray-300 px-3"><input name="ifsc" placeholder="IFSC" class="h-10 rounded-lg border border-gray-300 px-3"><input name="vpa" placeholder="UPI ID" class="h-10 rounded-lg border border-gray-300 px-3"></div>
          <p class="text-xs text-light-secondary-text">Fill bank details for bank transfer or a UPI ID for UPI. These details are encrypted.</p>
          <button class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white">Submit return request</button>
        </form>
      </section>
    @endif
    @if ($order->returnRequests->isNotEmpty())<section class="rounded-2xl bg-white p-6 shadow-sm"><h2 class="text-lg font-bold">Return requests</h2>@foreach($order->returnRequests as $returnRequest)<p class="mt-3 text-sm">#{{ $returnRequest->id }} · {{ ucfirst(str_replace('_', ' ', $returnRequest->status)) }} · {{ $returnRequest->reason }}</p>@endforeach</section>@endif
    @if ($order->shipments->isNotEmpty())<section class="rounded-2xl bg-white p-6 shadow-sm"><h2 class="text-lg font-bold">Tracking</h2>@foreach($order->shipments as $shipment)<p class="mt-3 text-sm">{{ $shipment->partner }} · {{ ucfirst(str_replace('_', ' ', $shipment->status)) }} · {{ $shipment->tracking_number ?: 'Tracking pending' }} @if($shipment->tracking_url)<a href="{{ $shipment->tracking_url }}" target="_blank" rel="noopener noreferrer" class="text-primary">Track</a>@endif</p>@endforeach</section>@endif
  </main>
</body>
</html>
