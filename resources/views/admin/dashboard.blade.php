<!doctype html>
<html lang="en">
<meta http-equiv="content-type" content="text/html;charset=utf-8" />

<head>
  <meta charset="utf-8" />
  <meta name="csrf-token" content="{{ csrf_token() }}" />
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}" />

  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />

  <title>Dashboard | <x-admin.shop-name /> - Admin Dashboard</title>
  <meta name="description" content="Store admin dashboard overview." />
  <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="38x38" type="image/x-icon" />
</head>

<body
  class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="dashboard" />

    <div
      class="flex-1 min-w-0 flex flex-col   transition-[margin] duration-300 admin-content-shell">
      <x-admin.header />
      <span hidden="" style="
            position: fixed;
            top: 1px;
            left: 1px;
            width: 1px;
            height: 0;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
            display: none;
          "></span>
      <main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
        <div class="space-y-6">
  <section class="flex items-center justify-between gap-4 rounded-2xl border border-primary/15 bg-gradient-to-r from-primary-lighter/70 via-white to-white px-5 py-5 sm:px-7 sm:py-6" aria-labelledby="dashboard-greeting">
    <div class="min-w-0">
      <p class="mb-1 text-sm font-semibold uppercase tracking-wide text-primary">Admin Dashboard</p>
      <h1 id="dashboard-greeting" class="text-2xl font-bold text-light-primary-text sm:text-3xl">Welcome back, {{ auth('admin')->user()?->name ?? 'Admin' }}!</h1>
      <p class="mt-2 text-sm text-light-secondary-text sm:text-base">Here’s a quick overview of how your store is doing today.</p>
    </div>
    <span class="flex size-14 shrink-0 items-center justify-center overflow-hidden rounded-full bg-primary/10 text-primary sm:size-16" aria-hidden="true">
      @if ($adminPhotoUrl)
        <img src="{{ $adminPhotoUrl }}" alt="" class="h-full w-full object-cover">
      @else
        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" class="size-8" fill="none">
          <circle cx="16" cy="10" r="5" stroke="currentColor" stroke-width="1.8" />
          <path d="M6 27v-2a10 10 0 0 1 20 0v2H6Z" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
        </svg>
      @endif
    </span>
  </section>
  <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
    @foreach ([
      ['Total Sales', '₹'.number_format(max(0, $totalSales), 2), 'admin.orders.index'],
      ['Total Orders', number_format($totalOrders), 'admin.orders.index'],
      ['Total Customers', number_format($totalCustomers), 'admin.customers.index'],
      ['Total Products', number_format($totalProducts), 'admin.products.index'],
      ['Paid Orders', number_format($paidOrders), 'admin.orders.index'],
      ['Pending Orders', number_format($pendingOrders), 'admin.orders.index'],
      ['Low Stock Products', number_format($lowStockCount), 'admin.products.stocks'],
      ['Out of Stock Products', number_format($outOfStockCount), 'admin.products.stocks'],
    ] as [$label, $value, $routeName])
      <a href="{{ route($routeName) }}" class="dashboard-stat-card" style="background-color: {{ match ($label) {
        'Total Sales' => '#c8eeee',
        'Total Orders' => '#dce8ff',
        'Total Customers' => '#f2e2ff',
        'Total Products' => '#ffebd6',
        'Paid Orders' => '#dcf5df',
        'Pending Orders' => '#fff1c9',
        'Low Stock Products' => '#ffe0e0',
        default => '#e5e7eb',
      } }}">

<span class="dashboard-stat-card__icon" aria-hidden="true">
    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 32 32" fill="none">
        @if ($label === 'Total Sales')
            {{-- Indian Rupee --}}
            <path
                d="M8 6H24M8 11H24M11 6H15
                   C18.3 6 21 8.7 21 12
                   C21 15.3 18.3 18 15 18H8
                   L22 28"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round"
            />
        @elseif ($label === 'Total Orders')
            <path d="M10 5.5h12a2 2 0 0 1 2 2v19H8v-19a2 2 0 0 1 2-2Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
            <path d="M12 5.5V4h8v1.5M12 12h8M12 17h8M12 22h5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" />
        @elseif ($label === 'Total Customers')
            <path d="M20.5 14a5 5 0 1 0 0-10 5 5 0 0 0 0 10ZM11 15a4 4 0 1 0 0-8 4 4 0 0 0 0 8Z" stroke="currentColor" stroke-width="1.8" />
            <path d="M2.5 27v-2a6.5 6.5 0 0 1 13 0v2M16 18a7 7 0 0 1 13 3.5V27h-9" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
        @elseif ($label === 'Paid Orders')
            <circle cx="16" cy="16" r="12" stroke="currentColor" stroke-width="1.8" />
            <path d="m10 16 4 4 8-9" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
        @elseif ($label === 'Pending Orders')
            <circle cx="16" cy="16" r="12" stroke="currentColor" stroke-width="1.8" />
            <path d="M16 9v7l5 3" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
        @elseif ($label === 'Low Stock Products')
            <path d="m16 3 12 6v14l-12 6-12-6V9l12-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
            <path d="m4.5 9.25 11.5 6 11.5-6M16 15.25v5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
            <circle cx="16" cy="24" r="1" fill="currentColor" />
        @elseif ($label === 'Out of Stock Products')
            <path d="m16 3 12 6v14l-12 6-12-6V9l12-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
            <path d="m4.5 9.25 11.5 6 11.5-6M16 15.25V28M11 12l10 8" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
        @else
            <path d="m16 3 12 6v14l-12 6-12-6V9l12-6Z" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
            <path d="m4.5 9.25 11.5 6 11.5-6M16 15.25V28M10 6l12 6" stroke="currentColor" stroke-width="1.8" stroke-linejoin="round" />
        @endif
    </svg>
</span>
        <span class="min-w-0">
          <span class="mb-1 block text-sm font-medium text-gray-700">{{ $label }}</span>
          <span class="block break-words text-2xl font-dm-sans font-bold leading-tight text-gray-900">{{ $value }}</span>
        </span>
      </a>
    @endforeach
  </div>
  <div class="grid grid-cols-1 gap-4 sm:gap-6">
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
      <section class="sm:col-span-2 order-1 bg-white border border-gray-300 rounded-2xl">
        <div class="px-4 sm:px-6 py-4"><h3 class="text-lg font-bold leading-7 text-light-primary-text">Products by Category</h3></div>
        <div class="px-4 sm:px-6 pb-4 sm:pb-6 flex flex-col md:flex-row gap-8">
          <div class="w-full md:w-1/2 space-y-3 max-h-48 overflow-y-auto">
            @forelse ($categoryCards as $category)
              <div class="flex items-center justify-between text-sm">
                <span class="flex items-center gap-3 text-light-primary-text"><span class="w-3 h-3 rounded-full shrink-0" style="background-color: {{ $category['color'] }}"></span>{{ $category['label'] }}</span>
                <span class="text-light-primary-text">{{ number_format($category['count']) }}</span>
              </div>
            @empty
              <p class="text-sm text-light-secondary-text">No categories yet.</p>
            @endforelse
          </div>
          <div class="w-full md:w-1/2 flex items-center justify-center">
            <div class="rounded-full flex items-center justify-center" style="width: 12rem; height: 12rem; flex: none; background: #e5e7eb; background: conic-gradient(
              @php $angle = 0; @endphp
              @foreach ($categoryCards as $category)
                @php $nextAngle = $angle + ($totalProducts ? $category['count'] / $totalProducts * 360 : 0); @endphp
                {{ $category['color'] }} {{ $angle }}deg {{ $nextAngle }}deg{{ $loop->last ? '' : ',' }}
                @php $angle = $nextAngle; @endphp
              @endforeach
            )">
              <div class="w-32 h-32 rounded-full bg-white flex flex-col items-center justify-center"><strong class="text-2xl text-light-primary-text">{{ number_format($totalProducts) }}</strong><span class="text-xs text-light-secondary-text">Total products</span></div>
            </div>
          </div>
        </div>
      </section>
      <section class="lg:col-span-1 order-4 lg:order-2 bg-white border border-gray-300 rounded-2xl">
        <div class="px-4 sm:px-6 py-4"><h3 class="text-lg font-bold leading-7 text-light-primary-text">Top Products By Sales</h3><p class="text-sm text-light-secondary-text mt-1">Sales from paid orders</p></div>
        <div class="px-4 sm:px-6 pb-4 sm:pb-6 space-y-6">
          @forelse ($topProducts as $product)
            <div class="flex items-center justify-between gap-4 text-sm"><span class="font-semibold text-light-primary-text min-w-0 break-words">{{ $product->product_name }}</span><div class="flex-1 h-2 bg-gray-100 rounded-full" style="min-width: 3rem; max-width: 5rem"><div class="h-full bg-primary rounded-full" style="width: {{ $topProductSales > 0 ? min(100, (float) $product->sales_total / $topProductSales * 100) : 0 }}%"></div></div><span class="font-semibold text-light-primary-text text-right">₹{{ number_format((float) $product->sales_total, 2) }}<small class="block font-normal text-light-secondary-text">{{ number_format($product->units_sold) }} sold</small></span></div>
          @empty
            <p class="text-sm text-light-secondary-text">No paid product sales yet.</p>
          @endforelse
        </div>
      </section>
      <section class="sm:col-span-2 order-2 lg:order-3 bg-white border border-gray-300 rounded-2xl">
        <div class="px-4 sm:px-6 py-4"><h3 class="text-lg font-bold leading-7 text-light-primary-text">Sales Revenue</h3><p class="text-sm text-light-secondary-text mt-1">Paid orders over the last 12 months</p></div>
        <div class="px-4 sm:px-6 pb-4 sm:pb-6 flex items-end gap-2 h-56 overflow-x-auto" role="img" aria-label="Monthly sales revenue">
          @php $maxMonthlyRevenue = max(1, $monthlyRevenue->max('amount')); @endphp
          @foreach ($monthlyRevenue as $month)
            <div class="flex-1 min-w-10 h-full flex flex-col justify-end items-center gap-2" title="{{ $month['label'] }}: ₹{{ number_format($month['amount'], 2) }}"><span class="text-xs text-light-secondary-text">{{ $month['amount'] > 0 ? number_format($month['amount'], 0) : '0' }}</span><div class="w-full bg-primary rounded-t-md" style="height: {{ max(2, $month['amount'] / $maxMonthlyRevenue * 150) }}px"></div><span class="text-xs text-light-secondary-text">{{ $month['label'] }}</span></div>
          @endforeach
        </div>
      </section>
      <section class="lg:col-span-1 order-3 bg-white border border-gray-300 rounded-2xl">
        <div class="px-4 sm:px-6 py-4"><h3 class="text-lg font-bold leading-7 text-light-primary-text">Order Fulfillment Status</h3></div>
        <div class="px-4 sm:px-6 pb-4 sm:pb-6 space-y-6 pt-3">
          @foreach ($fulfillmentCards as $status)
            @php $percentage = $totalOrders ? min(100, round($status['count'] / $totalOrders * 100)) : 0; @endphp
            <div class="space-y-3"><div class="flex items-center justify-between text-sm"><span class="font-semibold text-light-primary-text">{{ $status['label'] }}</span><span class="text-light-primary-text">{{ number_format($status['count']) }} <span class="text-light-secondary-text">({{ $percentage }}%)</span></span></div><div class="w-full h-2 rounded-full overflow-hidden bg-gray-100"><div class="h-full rounded-full" style="background-color: {{ $status['color'] }}; width: {{ $percentage }}%"></div></div></div>
          @endforeach
        </div>
      </section>
    </div>
  </div>
  <div class="grid grid-cols-1 xl:grid-cols-2 gap-4 sm:gap-6">
    <section class="bg-white border border-gray-300 rounded-2xl overflow-hidden">
      <div class="p-4 sm:p-6 flex items-center justify-between"><h2 class="text-lg font-bold text-light-primary-text">Recent Orders</h2><a href="{{ route('admin.orders.index') }}" class="text-sm font-semibold text-primary">View all</a></div>
      <div class="overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-light-secondary-text"><tr><th class="p-3">Order</th><th class="p-3">Customer</th><th class="p-3">Total</th><th class="p-3">Status</th></tr></thead>
        <tbody>
          @forelse ($recentOrders as $order)
            <tr class="border-t border-gray-200">
              <td class="p-3"><a class="font-semibold text-primary" href="{{ route('admin.orders.show', $order) }}">#{{ $order->id }}</a><div class="text-xs text-light-secondary-text">{{ $order->created_at->format('d M Y') }}</div></td>
              <td class="p-3">{{ $order->customer_name }}</td><td class="p-3">₹{{ number_format((float) $order->total, 2) }}</td>
              <td class="p-3"><span class="capitalize">{{ str_replace('_', ' ', $order->status) }}</span><div class="text-xs text-light-secondary-text capitalize">Payment: {{ $order->payment_status }}</div></td>
            </tr>
          @empty
            <tr><td colspan="4" class="p-6 text-center text-light-secondary-text">No orders yet.</td></tr>
          @endforelse
        </tbody>
      </table></div>
    </section>
    <section class="bg-white border border-gray-300 rounded-2xl overflow-hidden">
      <div class="p-4 sm:p-6 flex items-center justify-between"><h2 class="text-lg font-bold text-light-primary-text">Stock Products</h2><a href="{{ route('admin.products.stocks') }}" class="text-sm font-semibold text-primary">View stock</a></div>
      <div class="overflow-x-auto"><table class="w-full text-left text-sm">
        <thead class="bg-gray-50 text-light-secondary-text"><tr><th class="p-3">Product</th><th class="p-3">SKU</th><th class="p-3">Stock</th><th class="p-3">Status</th></tr></thead>
        <tbody>
          @forelse ($stockProducts as $product)
            <tr class="border-t border-gray-200">
              <td class="p-3"><a class="font-semibold text-primary" href="{{ route('admin.products.edit', $product) }}">{{ $product->name }}</a></td>
              <td class="p-3">{{ $product->sku ?: '—' }}</td><td class="p-3">{{ number_format($product->stock_quantity) }}</td>
              <td class="p-3">{{ $product->stock_quantity === 0 ? 'Out of stock' : 'Low stock' }}</td>
            </tr>
          @empty
            <tr><td colspan="4" class="p-6 text-center text-light-secondary-text">No products need a stock update.</td></tr>
          @endforelse
        </tbody>
      </table></div>
    </section>
  </div>
</div>
      </main>
    </div>
  </div>
  <section aria-label="Notifications alt+T" tabindex="-1" aria-live="polite" aria-relevant="additions text"
    aria-atomic="false"></section>

  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>

</html>
