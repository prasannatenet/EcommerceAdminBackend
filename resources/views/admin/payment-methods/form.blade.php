@php($editing = $provider->exists)
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $editing ? 'Edit' : 'Add' }} Payment Provider | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="payment-methods" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
      <x-admin.header />
      <main class="flex-1 px-4 py-4 lg:p-6 xl:px-10">
        <div class="mx-auto max-w-3xl space-y-5">
          <div class="rounded-2xl bg-white p-4 sm:p-6">
            <a href="{{ route('admin.payment-methods.index') }}" class="text-sm font-semibold text-primary">Back to payment methods</a>
            <h1 class="mt-3 text-xl font-bold text-light-primary-text">{{ $editing ? 'Edit payment provider' : 'Add payment provider' }}</h1>
            <p class="mt-1 text-sm text-light-secondary-text">Save provider details and connection keys.</p>
          </div>
          @if (session('success'))
            <div class="rounded-xl border border-green-200 bg-green-50 p-4 text-sm text-green-800" role="status">{{ session('success') }}</div>
          @endif
          @if ($errors->any())
            <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert">
              <p class="font-semibold">Please check the provider details.</p>
              <ul class="mt-2 list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
            </div>
          @endif
          <form method="POST" action="{{ $editing ? route('admin.payment-methods.update', $provider) : route('admin.payment-methods.store') }}" class="space-y-5 rounded-2xl bg-white p-4 sm:p-6">
            @csrf
            @if ($editing) @method('PUT') @endif
            <div class="grid gap-5 md:grid-cols-2">
              <div>
                <label for="provider-name" class="mb-1 block text-sm font-semibold text-light-primary-text">Provider name</label>
                <input id="provider-name" name="name" type="text" required maxlength="255" value="{{ old('name', $provider->name) }}" placeholder="e.g. Bank transfer" class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm focus:border-primary focus:outline-none">
              </div>
              <div>
                <label for="provider-slug" class="mb-1 block text-sm font-semibold text-light-primary-text">Slug</label>
                <input id="provider-slug" name="slug" type="text" required maxlength="255" value="{{ old('slug', $provider->slug) }}" placeholder="e.g. bank-transfer" @readonly($editing && $provider->isSupported()) class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm focus:border-primary focus:outline-none">
                <p class="mt-1 text-xs text-light-secondary-text">Use lowercase letters, numbers and hyphens. Built-in slugs cannot change.</p>
              </div>
              <div class="md:col-span-2">
                <label for="provider-public-key" class="mb-1 block text-sm font-semibold text-light-primary-text">Public key</label>
                <input id="provider-public-key" name="public_key" type="text" maxlength="255" autocomplete="off" value="{{ old('public_key', $provider->public_key) }}" placeholder="Optional for providers that do not use keys" class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm focus:border-primary focus:outline-none">
              </div>
              <div class="md:col-span-2">
                <label for="provider-environment" class="mb-1 block text-sm font-semibold text-light-primary-text">Environment</label>
                <select id="provider-environment" name="environment" class="h-11 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm focus:border-primary focus:outline-none">
                  <option value="test" @selected(old('environment', $provider->environment ?? 'test') === 'test')>Test / Sandbox</option>
                  <option value="live" @selected(old('environment', $provider->environment ?? 'test') === 'live')>Live</option>
                </select>
              </div>
              <div>
                <label for="provider-secret-key" class="mb-1 block text-sm font-semibold text-light-primary-text">Secret key</label>
                <input id="provider-secret-key" name="secret_key" type="password" maxlength="255" autocomplete="new-password" placeholder="{{ filled($provider->secret_key) ? 'Saved - leave blank to keep' : 'Enter secret key if needed' }}" class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm focus:border-primary focus:outline-none">
                <p class="mt-1 text-xs text-light-secondary-text">{{ filled($provider->secret_key) ? 'A secret is saved. Leave blank to keep it.' : 'No secret saved.' }}</p>
              </div>
              <div>
                <label for="provider-webhook-secret" class="mb-1 block text-sm font-semibold text-light-primary-text">Webhook secret</label>
                <input id="provider-webhook-secret" name="webhook_secret" type="password" maxlength="255" autocomplete="new-password" placeholder="{{ filled($provider->webhook_secret) ? 'Saved - leave blank to keep' : 'Enter webhook secret if needed' }}" class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm focus:border-primary focus:outline-none">
                <p class="mt-1 text-xs text-light-secondary-text">{{ filled($provider->webhook_secret) ? 'A webhook secret is saved. Leave blank to keep it.' : 'No webhook secret saved.' }}</p>
              </div>
            </div>
            @if ($provider->isPayoutSupported())
              <section class="space-y-4 border-t border-gray-100 pt-5">
                <div>
                  <h2 class="text-sm font-bold text-light-primary-text">Outbound refunds / payouts</h2>
                  <p class="mt-1 text-xs text-light-secondary-text">These credentials and activation are separate from checkout. Payout availability also depends on the provider account, customer destination, and available balance.</p>
                </div>
                <div class="grid gap-5 md:grid-cols-2">
                  <div>
                    <label for="payout_environment" class="mb-1 block text-sm font-semibold text-light-primary-text">Payout environment</label>
                    <select id="payout_environment" name="payout_environment" class="h-11 w-full rounded-xl border border-gray-300 bg-white px-3 text-sm">
                      <option value="test" @selected(old('payout_environment', $provider->payout_environment ?? 'test') === 'test')>Test</option>
                      <option value="live" @selected(old('payout_environment', $provider->payout_environment ?? 'test') === 'live')>Live</option>
                    </select>
                    <p class="mt-1 text-xs text-light-secondary-text">Use payout credentials and source accounts for this environment. Stripe mode is determined by the key you enter.</p>
                  </div>
                  @if ($provider->slug !== 'stripe')
                    <div class="md:col-span-2">
                      <label for="payout_public_key" class="mb-1 block text-sm font-semibold text-light-primary-text">{{ $provider->slug === 'cashfree' ? 'Payouts Client ID' : 'RazorpayX Key ID' }}</label>
                      <input id="payout_public_key" name="payout_public_key" type="text" maxlength="255" autocomplete="off" value="{{ old('payout_public_key', $provider->payout_public_key) }}" class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm">
                    </div>
                  @endif
                  <div>
                    <label for="payout_secret_key" class="mb-1 block text-sm font-semibold text-light-primary-text">{{ $provider->slug === 'cashfree' ? 'Payout client secret (oldest active key)' : 'Payout secret key' }}</label>
                    <input id="payout_secret_key" name="payout_secret_key" type="password" maxlength="255" autocomplete="new-password" placeholder="{{ filled($provider->payout_secret_key) ? 'Saved - leave blank to keep' : 'Enter payout secret key' }}" class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm">
                    <p class="mt-1 text-xs text-light-secondary-text">{{ filled($provider->payout_secret_key) ? 'A payout secret is saved. Leave blank to keep it.' : 'No payout secret saved.' }}</p>
                  </div>
                  @if ($provider->slug !== 'cashfree')
                    <div>
                      <label for="payout_webhook_secret" class="mb-1 block text-sm font-semibold text-light-primary-text">Payout webhook secret</label>
                      <input id="payout_webhook_secret" name="payout_webhook_secret" type="password" maxlength="255" autocomplete="new-password" placeholder="{{ filled($provider->payout_webhook_secret) ? 'Saved - leave blank to keep' : 'Enter payout webhook secret' }}" class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm">
                      <p class="mt-1 text-xs text-light-secondary-text">{{ filled($provider->payout_webhook_secret) ? 'A payout webhook secret is saved. Leave blank to keep it.' : 'No payout webhook secret saved.' }}</p>
                    </div>
                  @else
                    <p class="md:col-span-2 text-xs text-light-secondary-text">Cashfree Payouts V2 webhook signatures are verified using the payout client secret above.</p>
                  @endif
                  @if ($provider->slug === 'razorpay')
                    <div class="md:col-span-2">
                      <label for="payout_account_number" class="mb-1 block text-sm font-semibold text-light-primary-text">RazorpayX source account number</label>
                      <input id="payout_account_number" name="payout_account_number" type="password" maxlength="80" autocomplete="new-password" placeholder="{{ filled($provider->payout_account_number) ? 'Saved - leave blank to keep' : 'Enter RazorpayX source account number' }}" class="h-11 w-full rounded-xl border border-gray-300 px-3 text-sm">
                      <p class="mt-1 text-xs text-light-secondary-text">{{ filled($provider->payout_account_number) ? 'A source account number is saved. Leave blank to keep it.' : 'No source account number saved.' }} This is the merchant source account, not the customer’s bank account.</p>
                    </div>
                  @endif
                </div>
                <label class="inline-flex items-center gap-3 text-sm font-semibold text-light-primary-text"><input type="hidden" name="payouts_active" value="0"><input type="checkbox" name="payouts_active" value="1" @checked((bool) old('payouts_active', $provider->payouts_active)) class="size-5 accent-primary">Enable this provider for customer payouts</label>
                <p class="text-xs text-light-secondary-text">
                  @if ($provider->slug === 'razorpay')
                    RazorpayX requires a separately enabled RazorpayX account, IP allowlisting and webhook subscription for payout events.
                  @elseif ($provider->slug === 'cashfree')
                    Cashfree Payouts requires a separately enabled Payouts account, API keys, IP allowlisting and the V2 payout webhook.
                  @else
                    Stripe Connect requires linked, payout-enabled customer connected accounts and enough available platform balance.
                  @endif
                </p>
                <p class="text-xs text-light-secondary-text">
                  Payout webhook URL:
                  <code class="break-all rounded bg-gray-100 px-1 py-0.5">{{ $provider->slug === 'razorpay' ? route('payment.webhook.razorpay-payouts') : ($provider->slug === 'stripe' ? route('payment.webhook.stripe-payouts') : route('payment.webhook.cashfree-payouts')) }}</code>
                </p>
              </section>
            @endif
            <div class="border-t border-gray-100 pt-5">
              <input type="hidden" name="is_active" value="0">
              <label class="inline-flex items-center gap-3 text-sm font-semibold text-light-primary-text"><input type="checkbox" name="is_active" value="1" @checked((bool) old('is_active', $provider->is_active)) class="size-5 accent-primary">Active provider</label>
              <p class="mt-1 text-xs text-light-secondary-text">Razorpay needs a Key ID (public key) and Key Secret to enable checkout; its webhook secret is only needed to verify Razorpay webhooks. Cashfree needs a public and secret key. Stripe needs a secret key and webhook secret. Custom provider names need a checkout integration before customers can use them.</p>
            </div>
            <div class="flex justify-end gap-3 border-t border-gray-100 pt-5">
              <a href="{{ route('admin.payment-methods.index') }}" class="rounded-full border border-gray-300 px-5 py-2 text-sm font-semibold text-light-primary-text">Cancel</a>
              <button type="submit" class="rounded-full bg-primary px-5 py-2 text-sm font-bold text-white hover:bg-primary-dark">{{ $editing ? 'Save changes' : 'Add provider' }}</button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
