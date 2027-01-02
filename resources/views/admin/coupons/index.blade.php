<div>
    <!-- It is not the man who has too little, but the man who craves more, that is poor. - Seneca -->
</div>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Coupons | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="coupons" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col   transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <div class="space-y-4 rounded-2xl bg-white sm:space-y-6">
          <div class="px-4 pt-4 sm:px-6 sm:pt-6">
            <div class="mb-4 flex flex-col justify-between gap-4 sm:mb-6 sm:flex-row sm:items-center">
              <h1 class="text-xl font-bold leading-7 text-light-primary-text">Coupons</h1>
              <div class="flex items-center gap-3">
                <a href="{{ route('admin.coupons.create') }}" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 py-1 text-sm font-bold text-white transition-colors hover:bg-primary-dark">Create Coupon</a>
                <a href="{{ route('admin.coupons.export') }}" class="inline-flex h-9 items-center justify-center rounded-full border border-gray-300 px-4 py-1 text-sm font-bold text-light-primary-text hover:bg-gray-50">Export</a>
              </div>
            </div>

            @if (session('success'))
              <div class="mb-4 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800" role="status">{{ session('success') }}</div>
            @endif

            <div class="mb-4 grid grid-cols-1 gap-4 sm:mb-6 sm:grid-cols-3">
              <div class="rounded-2xl bg-accent-1/60 p-5"><p class="mb-1 text-sm font-semibold text-light-primary-text">Total Coupons</p><p class="text-2xl font-bold text-light-primary-text">{{ number_format($totalCoupons) }}</p></div>
              <div class="rounded-2xl bg-accent-2/60 p-5"><p class="mb-1 text-sm font-semibold text-light-primary-text">Active Coupons</p><p class="text-2xl font-bold text-light-primary-text">{{ number_format($activeCoupons) }}</p></div>
              <div class="rounded-2xl bg-accent-3/60 p-5"><p class="mb-1 text-sm font-semibold text-light-primary-text">Expired Coupons</p><p class="text-2xl font-bold text-light-primary-text">{{ number_format($expiredCoupons) }}</p></div>
            </div>

            <form method="GET" action="{{ route('admin.coupons.index') }}" class="mb-5 flex flex-col gap-3 sm:flex-row sm:items-center">
              <input type="search" name="q" value="{{ $search }}" placeholder="Search coupon code..." aria-label="Search coupon code" class="h-10 w-full rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none sm:max-w-xs">
              <select name="type" aria-label="Filter coupon type" class="h-10 rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                <option value="">All Types</option>
                @foreach (['percent' => 'Percent', 'fixed' => 'Fixed amount', 'buy_get' => 'Buy X Get Y', 'gehna_coins' => 'Gehna Coins'] as $value => $label)
                  <option value="{{ $value }}" @selected($type === $value)>{{ $label }}</option>
                @endforeach
              </select>
              <select name="status" aria-label="Filter coupon status" class="h-10 rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none">
                <option value="">All Statuses</option>
                @foreach (['active' => 'Active', 'inactive' => 'Inactive', 'scheduled' => 'Scheduled', 'expired' => 'Expired'] as $value => $label)
                  <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                @endforeach
              </select>
              <button type="submit" class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-dark">Apply</button>
              @if ($search !== '' || $type !== '' || $status !== '')
                <a href="{{ route('admin.coupons.index') }}" class="text-sm font-medium text-light-secondary-text hover:text-primary">Clear</a>
              @endif
            </form>
          </div>

          <div class="relative w-full overflow-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
              <thead class="border-y border-gray-500/20 bg-gray-100 text-light-primary-text">
                <tr>
                  <th class="h-12 px-4 font-semibold">ID</th><th class="h-12 px-4 font-semibold">Banner</th><th class="h-12 px-4 font-semibold">Title</th><th class="h-12 px-4 font-semibold">Code</th><th class="h-12 px-4 font-semibold">Coupon Amount</th><th class="h-12 px-4 font-semibold">Min Amount</th><th class="h-12 px-4 font-semibold">User Limit</th><th class="h-12 px-4 font-semibold">Start Date</th><th class="h-12 px-4 font-semibold">End Date</th><th class="h-12 px-4 font-semibold">Status</th><th class="h-12 px-4 text-right font-semibold">Action</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                @forelse ($coupons as $coupon)
                  @php
                    $isExpired = $coupon->expires_at !== null && \Illuminate\Support\Carbon::parse($coupon->expires_at)->isPast();
                    $isScheduled = $coupon->starts_at !== null && \Illuminate\Support\Carbon::parse($coupon->starts_at)->isFuture() && (bool) $coupon->is_active && ! $isExpired;
                    $isActive = (bool) $coupon->is_active && ! $isExpired;
                    $isEnabled = (bool) $coupon->is_active;
                    $couponTypeLabel = match ($coupon->type) {
                      'percent' => 'Percentage discount',
                      'fixed' => 'Fixed amount discount',
                      'buy_get' => 'Buy '.$coupon->buy_quantity.' Get '.$coupon->get_quantity,
                      'gehna_coins' => 'Gehna Coins reward',
                      default => ucfirst($coupon->type),
                    };
                    $couponAmount = match ($coupon->type) {
                      'percent' => rtrim(rtrim(number_format((float) $coupon->amount, 2), '0'), '.').'%',
                      'fixed' => '₹'.number_format((float) $coupon->amount, 2),
                      'buy_get' => $coupon->buy_quantity.' + '.$coupon->get_quantity.' free',
                      'gehna_coins' => number_format((int) $coupon->reward_coins).' coins',
                      default => '—',
                    };
                  @endphp
                  <tr class="transition-colors hover:bg-gray-50/50">
                    <td class="whitespace-nowrap px-4 py-3.5 text-light-secondary-text">#{{ $coupon->id }}</td>
                    <td class="px-4 py-3.5"><span class="flex size-8 items-center justify-center rounded bg-gray-100 text-xs font-bold text-primary">%</span></td>
                    <td class="px-4 py-3.5"><div class="font-medium text-light-primary-text">{{ $coupon->title ?: $couponTypeLabel }}</div>@if (filled($coupon->title))<div class="text-xs text-light-secondary-text">{{ $couponTypeLabel }}</div>@endif</td>
                    <td class="whitespace-nowrap px-4 py-3.5 font-mono text-light-primary-text">{{ $coupon->code }}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-light-secondary-text">{{ $couponAmount }}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-light-secondary-text">{{ $coupon->min_order_amount !== null ? '₹'.number_format((float) $coupon->min_order_amount, 2) : '—' }}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-light-secondary-text">{{ $coupon->max_uses ?? 'Unlimited' }}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-light-secondary-text">{{ $coupon->starts_at ? \Illuminate\Support\Carbon::parse($coupon->starts_at)->format('d M, Y') : '—' }}</td>
                    <td class="whitespace-nowrap px-4 py-3.5 text-light-secondary-text">{{ $coupon->expires_at ? \Illuminate\Support\Carbon::parse($coupon->expires_at)->format('d M, Y') : '—' }}</td>
                    <td class="px-4 py-3.5"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $isActive ? 'bg-green-100 text-green-700' : ($isExpired ? 'bg-gray-100 text-gray-600' : ($isScheduled ? 'bg-blue-100 text-blue-700' : 'bg-red-100 text-red-700')) }}">{{ $isExpired ? 'Expired' : ($isScheduled ? 'Scheduled' : ($isActive ? 'Active' : 'Inactive')) }}</span></td>
                    <td class="px-4 py-3.5"><div class="flex items-center justify-end gap-2">
                      <form method="POST" action="{{ route('admin.coupons.status', $coupon->id) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $isEnabled ? 0 : 1 }}"><button type="submit" class="rounded-lg px-2 py-1 text-xs font-semibold text-primary hover:bg-primary/10" aria-label="{{ $isEnabled ? 'Deactivate' : 'Activate' }} {{ $coupon->code }}">{{ $isEnabled ? 'Deactivate' : 'Activate' }}</button></form>
                      <form method="POST" action="{{ route('admin.coupons.destroy', $coupon->id) }}" onsubmit="return confirm('Delete coupon {{ $coupon->code }}?')">@csrf @method('DELETE')<button type="submit" class="rounded-lg px-2 py-1 text-xs font-semibold text-error hover:bg-red-50" aria-label="Delete {{ $coupon->code }}">Delete</button></form>
                    </div></td>
                  </tr>
                @empty
                  <tr><td colspan="11" class="px-6 py-12 text-center text-sm text-light-secondary-text">No coupons found.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="border-t border-gray-500/20 p-4 sm:p-6">{{ $coupons->links('admin.pagination') }}</div>
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
