<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Payment Method | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="payment-methods" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
      <x-admin.header />
      <main class="flex-1 space-y-5 px-4 py-4 lg:p-6 xl:px-10">
        <div class="rounded-2xl bg-white p-4 sm:p-6">
          <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
              <p class="text-xs font-semibold uppercase tracking-wide text-primary">3rd party setup</p>
              <h1 class="mt-1 text-xl font-bold text-light-primary-text">Payment Method</h1>
              <p class="mt-1 text-sm text-light-secondary-text">Manage all saved payment providers.</p>
            </div>
            <a href="{{ route('admin.payment-methods.create') }}" class="inline-flex h-10 items-center rounded-full bg-primary px-5 text-sm font-bold text-white hover:bg-primary-dark">Add payment provider</a>
          </div>
        </div>
        <div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900" role="note">
          Razorpay is already available as a built-in provider. Edit its existing row to add your Key ID and Key Secret, then activate it. Do not add a separate Razorpay provider; custom providers need their own checkout integration.
        </div>
        @if (session('success'))
          <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('success') }}</div>
        @endif
        @if ($errors->any())
          <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">{{ $errors->first() }}</div>
        @endif
        <div class="overflow-hidden rounded-2xl bg-white">
          <div class="overflow-x-auto">
            <table class="w-full min-w-[850px] text-left text-sm">
              <thead class="border-b border-gray-200 bg-gray-100 text-light-primary-text">
                <tr><th class="px-5 py-4 font-semibold">Provider</th><th class="px-5 py-4 font-semibold">Slug</th><th class="px-5 py-4 font-semibold">Public key</th><th class="px-5 py-4 font-semibold">Secret key</th><th class="px-5 py-4 font-semibold">Checkout</th><th class="px-5 py-4 font-semibold">Payouts</th><th class="px-5 py-4 text-right font-semibold">Actions</th></tr>
              </thead>
              <tbody class="divide-y divide-gray-100">
                @forelse ($providers as $provider)
                  <tr>
                    <td class="px-5 py-4"><div class="font-semibold text-light-primary-text">{{ $provider->name }}</div><div class="text-xs text-light-secondary-text">{{ $provider->isSupported() ? 'Checkout supported' : 'Custom record' }}</div></td>
                    <td class="px-5 py-4 font-mono text-xs text-light-secondary-text">{{ $provider->slug }}</td>
                    <td class="px-5 py-4 text-light-secondary-text">{{ $provider->public_key ? \Illuminate\Support\Str::limit($provider->public_key, 22) : '—' }}</td>
                    <td class="px-5 py-4 text-light-secondary-text">{{ filled($provider->secret_key) ? '••••••••' : '—' }}</td>
                    <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $provider->isReady() ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $provider->isReady() ? 'Ready' : ($provider->is_active ? 'Not integrated' : 'Inactive') }}</span></td>
                    <td class="px-5 py-4"><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $provider->isPayoutReady() ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">{{ $provider->isPayoutReady() ? 'Ready' : ($provider->payouts_active ? 'Needs setup' : ($provider->isPayoutSupported() ? 'Inactive' : 'Not supported')) }}</span></td>
                    <td class="px-5 py-4">
                      <div class="flex items-center justify-end gap-3 whitespace-nowrap">
                        <form method="POST" action="{{ route('admin.payment-methods.status', $provider) }}">@csrf @method('PATCH')<input type="hidden" name="is_active" value="{{ $provider->is_active ? 0 : 1 }}"><button class="font-semibold text-primary">{{ $provider->is_active ? 'Deactivate' : 'Activate' }}</button></form>
                        <a href="{{ route('admin.payment-methods.edit', $provider) }}" class="font-semibold text-light-primary-text">Edit</a>
                        @unless ($provider->isSupported())
                          <form method="POST" action="{{ route('admin.payment-methods.destroy', $provider) }}" onsubmit="return confirm('Delete this payment provider?')">@csrf @method('DELETE')<button class="font-semibold text-red-600">Delete</button></form>
                        @endunless
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="7" class="px-5 py-12 text-center text-light-secondary-text">No payment providers found.</td></tr>
                @endforelse
              </tbody>
            </table>
          </div>
          <div class="border-t border-gray-100 p-5">{{ $providers->links('admin.pagination') }}</div>
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
