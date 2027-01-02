<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Orders | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="orders" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col  ">
      <x-admin.header />
      <main class="flex-1 space-y-5 px-4 py-4 lg:p-6 xl:px-10">
        <div class="flex flex-wrap items-center justify-between gap-3 rounded-2xl bg-white p-4 sm:p-6">
          <div><h1 class="text-xl font-bold text-light-primary-text">Orders</h1><p class="mt-1 text-sm text-light-secondary-text">Live orders from customer checkout.</p></div>
          <a href="{{ route('admin.orders.return-and-refund') }}" class="rounded-full border border-gray-300 px-4 py-2 text-sm font-semibold text-light-primary-text">Returns &amp; Refunds</a>
        </div>

        <form method="GET" action="{{ route('admin.orders.index') }}" class="grid gap-3 rounded-2xl bg-white p-4 sm:grid-cols-2 lg:grid-cols-4 sm:p-6">
          <label class="text-sm font-medium text-light-secondary-text">Order ID, customer or email<input name="q" value="{{ $filters['q'] ?? '' }}" class="mt-1 block h-10 w-full rounded-lg border border-gray-300 px-3 text-light-primary-text"></label>
          <label class="text-sm font-medium text-light-secondary-text">Fulfillment status<select name="status" class="mt-1 block h-10 w-full rounded-lg border border-gray-300 px-3 text-light-primary-text"><option value="">All</option>@foreach (['pending', 'processing', 'shipped', 'delivered', 'cancelled', 'requires_attention'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select></label>
          <label class="text-sm font-medium text-light-secondary-text">Payment method<select name="payment_method" class="mt-1 block h-10 w-full rounded-lg border border-gray-300 px-3 text-light-primary-text"><option value="">All</option>@foreach (['cod' => 'Cash on Delivery', 'razorpay' => 'Razorpay', 'stripe' => 'Stripe', 'cashfree' => 'Cashfree'] as $slug => $label)<option value="{{ $slug }}" @selected(($filters['payment_method'] ?? '') === $slug)>{{ $label }}</option>@endforeach</select></label>
          <label class="text-sm font-medium text-light-secondary-text">Payment status<select name="payment_status" class="mt-1 block h-10 w-full rounded-lg border border-gray-300 px-3 text-light-primary-text"><option value="">All</option>@foreach (['pending', 'paid'] as $status)<option value="{{ $status }}" @selected(($filters['payment_status'] ?? '') === $status)>{{ ucfirst($status) }}</option>@endforeach</select></label>
          <label class="text-sm font-medium text-light-secondary-text">Refund status<select name="refund_status" class="mt-1 block h-10 w-full rounded-lg border border-gray-300 px-3 text-light-primary-text"><option value="">All</option>@foreach (['none', 'pending', 'partially_refunded', 'refunded'] as $status)<option value="{{ $status }}" @selected(($filters['refund_status'] ?? '') === $status)>{{ ucfirst(str_replace('_', ' ', $status)) }}</option>@endforeach</select></label>
          <label class="text-sm font-medium text-light-secondary-text">From<input name="from" type="date" value="{{ $filters['from'] ?? '' }}" class="mt-1 block h-10 w-full rounded-lg border border-gray-300 px-3 text-light-primary-text"></label>
          <label class="text-sm font-medium text-light-secondary-text">To<input name="to" type="date" value="{{ $filters['to'] ?? '' }}" class="mt-1 block h-10 w-full rounded-lg border border-gray-300 px-3 text-light-primary-text"></label>
          <div class="flex items-end gap-3"><button class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white">Filter</button><a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-light-secondary-text">Clear</a></div>
        </form>

        <div class="overflow-hidden rounded-2xl bg-white">
          <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">
              <thead class="border-b border-gray-200 bg-gray-100 text-light-secondary-text"><tr><th class="px-5 py-4">Order</th><th class="px-5 py-4">Customer</th><th class="px-5 py-4">Fulfillment</th><th class="px-5 py-4">Payment</th><th class="px-5 py-4">Total</th><th class="px-5 py-4">Shipments</th><th class="px-5 py-4">Refund</th><th class="px-5 py-4">Date</th><th class="px-5 py-4">Action</th></tr></thead>
              <tbody class="divide-y divide-gray-100">
                @forelse ($orders as $order)
                  <tr class="hover:bg-gray-50">
                    <td class="px-5 py-4"><a href="{{ route('admin.orders.show', $order) }}" class="font-semibold text-primary">#{{ $order->id }}</a></td>
                    <td class="px-5 py-4"><div class="font-semibold text-light-primary-text">{{ $order->customer_name ?: $order->user?->name ?: 'Customer name unavailable' }}</div><div class="text-xs text-light-secondary-text">{{ $order->customer_phone ?: $order->user?->phone ?: 'No mobile number' }}</div><div class="text-xs text-light-secondary-text">{{ $order->customer_email }}</div></td>
                    <td class="px-5 py-4">{{ ucfirst(str_replace('_', ' ', $order->status)) }}</td>
                    <td class="px-5 py-4"><div>{{ $order->paymentProvider?->name ?? 'Unknown' }}</div><div class="text-xs text-light-secondary-text">{{ ucfirst($order->payment_status) }}</div></td>
                    <td class="px-5 py-4 font-semibold">₹{{ number_format((float) $order->total, 2) }}</td>
                    <td class="px-5 py-4">{{ $order->shipments_count }}</td>
                    <td class="px-5 py-4">{{ ucfirst(str_replace('_', ' ', $order->refund_status)) }}</td>
                    <td class="px-5 py-4">{{ $order->created_at?->format('d M Y, H:i') }}</td>
                    <td class="px-5 py-4"><a href="{{ route('admin.orders.show', $order) }}" class="inline-flex whitespace-nowrap rounded-full bg-primary px-4 py-2 text-xs font-semibold text-white" aria-label="View details for order #{{ $order->id }}">View details</a></td>
                  </tr>
                @empty
                  <tr><td colspan="9" class="px-5 py-12 text-center text-light-secondary-text">No orders match these filters.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="border-t border-gray-100 p-5">{{ $orders->links('admin.pagination') }}</div>
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
