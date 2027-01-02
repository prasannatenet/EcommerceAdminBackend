<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Order #{{ $order->id }} | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="orders" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col  ">
      <x-admin.header />
      <main class="flex-1 space-y-5 px-4 py-4 lg:p-6 xl:px-10">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 sm:p-6">
          <div><a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-primary">← All orders</a><h1 class="mt-2 text-xl font-bold text-light-primary-text">Order #{{ $order->id }}</h1><p class="mt-1 text-sm text-light-secondary-text">{{ $order->created_at?->format('d M Y, H:i') }} · {{ $order->customer_name }}</p></div>
          <div class="flex gap-2"><a href="{{ route('admin.orders.invoice.pdf', $order) }}" class="rounded-full border border-gray-300 px-4 py-2 text-sm font-semibold text-light-primary-text">Download invoice PDF</a><a href="{{ route('admin.orders.return-and-refund', ['q' => $order->id]) }}" class="rounded-full border border-gray-300 px-4 py-2 text-sm font-semibold text-light-primary-text">Returns &amp; refunds</a></div>
        </div>
        @if (session('success'))<div role="status" class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800">{{ session('success') }}</div>@endif
        @if ($errors->any())<div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

        <div class="grid gap-5 lg:grid-cols-2">
          <section class="rounded-2xl bg-white p-4 sm:p-6">
            <h2 class="mb-4 text-lg font-bold text-light-primary-text">Fulfillment</h2>
            <p class="mb-4 text-sm">Current status: <strong>{{ ucfirst(str_replace('_', ' ', $order->status)) }}</strong> @if($order->stock_deducted_at) · Stock deducted @endif</p>
            @if ($order->status !== 'cancelled' && $order->status !== 'delivered')
              <form method="POST" action="{{ route('admin.orders.status', $order) }}" class="space-y-3">@csrf @method('PATCH')
                <label for="order-status" class="block text-sm font-medium">Change status</label>
                @php($statusProgress = ['requires_attention' => 0, 'pending' => 0, 'processing' => 1, 'shipped' => 2, 'delivered' => 3])
                <select id="order-status" name="status" class="h-10 w-full rounded-lg border border-gray-300 px-3">@foreach (['processing', 'shipped', 'delivered', 'cancelled'] as $status)@if ($status === 'cancelled' || $statusProgress[$status] > $statusProgress[$order->status])<option value="{{ $status }}">{{ ucfirst($status) }}</option>@endif @endforeach</select>
                <label for="cancel-reason" class="block text-sm font-medium">Cancellation reason (required for cancellation)</label>
                <input id="cancel-reason" name="reason" value="{{ old('reason') }}" maxlength="1000" class="h-10 w-full rounded-lg border border-gray-300 px-3">
                <button class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white">Update order</button>
              </form>
            @endif
            @if ($order->cancellation_reason)<p class="mt-4 text-sm text-light-secondary-text">Cancellation reason: {{ $order->cancellation_reason }}</p>@endif
          </section>
          <section class="rounded-2xl bg-white p-4 sm:p-6">
            <h2 class="mb-4 text-lg font-bold text-light-primary-text">Payment</h2>
            <p class="text-sm">{{ $order->paymentProvider?->name }} · <strong>{{ ucfirst($order->payment_status) }}</strong></p>
            @if ($order->paid_at)<p class="mt-2 text-sm text-light-secondary-text">Paid {{ $order->paid_at->format('d M Y, H:i') }}</p>@endif
            @if ($order->gateway_payment_id)<p class="mt-2 break-all text-xs text-light-secondary-text">Gateway payment: {{ $order->gateway_payment_id }}</p>@endif
            @if ($order->payment_status !== 'paid' && $order->status !== 'cancelled')
              <form method="POST" action="{{ route('admin.orders.payment', $order) }}" class="mt-4 flex flex-wrap items-end gap-3">@csrf @method('PATCH')
                <label class="text-sm font-medium">Payment status<select name="payment_status" class="mt-1 block h-10 rounded-lg border border-gray-300 px-3">@foreach ($order->paymentProvider?->slug === 'cod' ? ['pending', 'paid', 'failed'] : ['pending', 'initiated', 'failed'] as $status)<option value="{{ $status }}" @selected($order->payment_status === $status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
                <button class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white">Update payment</button>
              </form>
            @endif
            <div class="mt-4 space-y-2 text-xs text-light-secondary-text">@foreach ($order->transactions as $transaction)<p>{{ ucfirst($transaction->type) }} · {{ ucfirst($transaction->status) }} · ₹{{ number_format((float) $transaction->amount, 2) }} @if($transaction->gateway_order_id) · {{ $transaction->gateway_order_id }} @endif</p>@endforeach</div>
          </section>
        </div>

        <section class="rounded-2xl bg-white p-4 sm:p-6">
          <h2 class="mb-4 text-lg font-bold text-light-primary-text">Products</h2>
          <div class="overflow-x-auto"><table class="w-full min-w-[560px] text-left text-sm"><thead class="border-b border-gray-200 text-light-secondary-text"><tr><th class="py-3">Product</th><th class="py-3">SKU</th><th class="py-3 text-right">Quantity</th><th class="py-3 text-right">Unit price</th><th class="py-3 text-right">Line total</th></tr></thead><tbody class="divide-y divide-gray-100">@foreach ($order->items as $item)<tr><td class="py-3">{{ $item->product_name }}</td><td class="py-3">{{ $item->sku ?: '—' }}</td><td class="py-3 text-right">{{ $item->quantity }}</td><td class="py-3 text-right">₹{{ number_format((float) $item->unit_price, 2) }}</td><td class="py-3 text-right">₹{{ number_format((float) $item->line_total, 2) }}</td></tr>@endforeach</tbody></table></div>
          <div class="mt-5 space-y-1 text-right text-sm"><p>Subtotal ₹{{ number_format((float) $order->subtotal, 2) }}</p>@if ((float) $order->combo_discount > 0)<p>Combo discount −₹{{ number_format((float) $order->combo_discount, 2) }}</p>@endif @if ((float) $order->coupon_discount > 0)<p>Coupon {{ $order->coupon_code }} −₹{{ number_format((float) $order->coupon_discount, 2) }}</p>@endif @if ((float) $order->coins_discount > 0)<p>Gehna Coins −₹{{ number_format((float) $order->coins_discount, 2) }}</p>@endif <p>Shipping ₹{{ number_format((float) $order->shipping_charge, 2) }}</p><p class="text-lg font-bold">Total ₹{{ number_format((float) $order->total, 2) }}</p>@if ($order->coupon_reward_coins > 0)<p>Coupon reward: {{ $order->coupon_reward_coins }} Gehna Coins {{ $order->coupon_reward_credited_at ? 'credited' : 'on delivery' }}</p>@endif</div>
        </section>

        <div class="grid gap-5 lg:grid-cols-2">
          <section class="rounded-2xl bg-white p-4 sm:p-6">
            <h2 class="mb-3 text-lg font-bold">Customer &amp; addresses</h2>
            <dl class="grid gap-3 text-sm sm:grid-cols-2">
              <div><dt class="text-light-secondary-text">Name</dt><dd class="font-semibold">{{ $order->customer_name ?: $order->user?->name ?: 'Not provided' }}</dd></div>
              <div><dt class="text-light-secondary-text">Customer account</dt><dd>{{ $order->user ? '#'.$order->user->id : 'Guest order' }}</dd></div>
              <div><dt class="text-light-secondary-text">Email</dt><dd class="break-all">{{ $order->customer_email ?: $order->user?->email ?: 'Not provided' }}</dd></div>
              <div><dt class="text-light-secondary-text">Phone</dt><dd>{{ $order->customer_phone ?: $order->user?->phone ?: 'Not provided' }}</dd></div>
            </dl>
            <h3 class="mt-4 font-semibold">Shipping address</h3><p class="text-sm text-light-secondary-text">{{ implode(', ', array_filter($order->shipping_address ?? [])) ?: 'Not provided' }}</p>
            <h3 class="mt-4 font-semibold">Billing address</h3><p class="text-sm text-light-secondary-text">{{ implode(', ', array_filter($order->billing_address ?? $order->shipping_address ?? [])) ?: 'Not provided' }}</p>
          </section>
          <section class="rounded-2xl bg-white p-4 sm:p-6"><h2 class="mb-3 text-lg font-bold">Refunds</h2><p class="text-sm">{{ ucfirst(str_replace('_', ' ', $order->refund_status)) }} · Refunded ₹{{ number_format((float) $order->refunded_total, 2) }}</p>@foreach($order->refunds as $refund)<p class="mt-2 text-sm text-light-secondary-text">#{{ $refund->id }} · {{ ucfirst(str_replace('_', ' ', $refund->method)) }} · {{ ucfirst($refund->status) }} · ₹{{ number_format((float) $refund->amount, 2) }}</p>@endforeach @if ($order->payment_status === 'paid')<a href="{{ route('admin.orders.return-and-refund', ['q' => $order->id]) }}" class="mt-4 inline-block text-sm font-semibold text-primary">Create or review refund →</a>@endif</section>
        </div>

        <section class="rounded-2xl bg-white p-4 sm:p-6"><h2 class="mb-4 text-lg font-bold">Shipments ({{ $order->shipments->count() }})</h2>
          @foreach ($order->shipments as $shipment)<div class="mb-4 rounded-xl border border-gray-200 p-4 text-sm"><p class="font-semibold">{{ $shipment->partner }} · {{ ucfirst($shipment->status) }}</p><p class="mt-1">Tracking: {{ $shipment->tracking_number ?: 'Not assigned' }} @if($shipment->tracking_url)<a href="{{ $shipment->tracking_url }}" class="text-primary" target="_blank" rel="noopener noreferrer">Track</a>@endif</p><p class="mt-1 text-light-secondary-text">AWB: {{ $shipment->awb ?: '—' }} · Provider ID: {{ $shipment->provider_shipment_id ?: '—' }}</p>@foreach($shipment->events as $event)<p class="mt-1 text-xs text-light-secondary-text">{{ $event->occurred_at?->format('d M Y H:i') }} · {{ ucfirst($event->status) }} {{ $event->description }}</p>@endforeach</div>@endforeach
          @foreach ($order->shipments as $shipment)
            @if ($order->status !== 'cancelled')
              <form method="POST" action="{{ route('admin.orders.shipments.update', [$order, $shipment]) }}" class="mb-5 grid gap-2 rounded-xl border border-gray-200 p-3 sm:grid-cols-3">@csrf @method('PATCH')
                <span class="sm:col-span-3 text-sm font-semibold">Update {{ $shipment->partner }} tracking</span>
                <input name="tracking_number" value="{{ $shipment->tracking_number }}" placeholder="Tracking number" class="h-10 rounded-lg border border-gray-300 px-3">
                <input name="tracking_url" type="url" value="{{ $shipment->tracking_url }}" placeholder="Tracking URL" class="h-10 rounded-lg border border-gray-300 px-3">
                <input name="awb" value="{{ $shipment->awb }}" placeholder="AWB" class="h-10 rounded-lg border border-gray-300 px-3">
                <select name="status" class="h-10 rounded-lg border border-gray-300 px-3">@foreach (['pending', 'booked', 'in_transit', 'delivered', 'cancelled'] as $status)<option value="{{ $status }}" @selected($shipment->status === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select>
                <button class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white">Save tracking</button>
              </form>
              @if ($shipment->provider_shipment_id && app()->bound(\App\Payments\CourierGateway::class))
                <form method="POST" action="{{ route('admin.orders.shipments.sync', [$order, $shipment]) }}" class="mb-4">@csrf<button class="text-sm font-semibold text-primary">Sync courier tracking</button></form>
              @endif
            @endif
          @endforeach
          @if (in_array($order->status, ['processing', 'shipped'], true))<form method="POST" action="{{ route('admin.orders.shipments.store', $order) }}" class="grid gap-3 sm:grid-cols-2">@csrf<input name="partner" list="delivery-partner-names" placeholder="Delivery partner (manual booking)" maxlength="255" class="h-10 rounded-lg border border-gray-300 px-3"><datalist id="delivery-partner-names">@foreach ($deliveryPartners as $deliveryPartner)<option value="{{ $deliveryPartner->name }}">@endforeach</datalist><input name="tracking_number" placeholder="Tracking number" maxlength="255" class="h-10 rounded-lg border border-gray-300 px-3"><input name="tracking_url" type="url" placeholder="Tracking URL" class="h-10 rounded-lg border border-gray-300 px-3"><select name="status" class="h-10 rounded-lg border border-gray-300 px-3"><option value="pending">Pending</option><option value="booked">Booked</option><option value="in_transit">In transit</option><option value="delivered">Delivered</option></select><input name="awb" placeholder="AWB" class="h-10 rounded-lg border border-gray-300 px-3"><button class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white">Book shipment</button></form>@endif
        </section>

        <section class="rounded-2xl bg-white p-4 sm:p-6"><h2 class="mb-4 text-lg font-bold">Return requests</h2>@forelse($order->returnRequests as $returnRequest)<div class="mb-3 rounded-xl border border-gray-200 p-4 text-sm"><p class="font-semibold">#{{ $returnRequest->id }} · {{ ucfirst($returnRequest->status) }} · {{ ucfirst(str_replace('_', ' ', $returnRequest->payout_method)) }}</p><p class="mt-1">{{ $returnRequest->reason }}</p><p class="mt-1 text-light-secondary-text">@foreach($returnRequest->items as $item){{ $item->orderItem?->product_name }} × {{ $item->quantity }}@if(! $loop->last), @endif @endforeach</p>@if($returnRequest->status === 'requested')<form method="POST" action="{{ route('admin.return-requests.update', $returnRequest) }}" class="mt-3 flex gap-2">@csrf @method('PATCH')<button name="status" value="approved" class="rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white">Approve</button><button name="status" value="rejected" class="rounded-full border border-gray-300 px-4 py-2 text-xs font-semibold">Reject</button></form>@endif</div>@empty<p class="text-sm text-light-secondary-text">No return requests yet.</p>@endforelse</section>
        <section class="rounded-2xl bg-white p-4 sm:p-6">
          <h2 class="mb-3 text-lg font-bold">Refund documents and return payout details</h2>
          @foreach ($order->refunds->where('status', 'processed') as $refund)
            <a class="mr-3 text-sm font-semibold text-primary" href="{{ route('admin.refunds.credit-note.pdf', $refund) }}">Credit note PDF #{{ $refund->id }}</a>
          @endforeach
          @foreach ($order->returnRequests as $returnRequest)
            @if ($returnRequest->payout_details)
              <p class="mt-3 text-sm">Return #{{ $returnRequest->id }} payout: {{ implode(' · ', $returnRequest->payout_details) }}</p>
            @endif
          @endforeach
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
