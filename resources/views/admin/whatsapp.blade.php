<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>WhatsApp | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="whatsapp" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col  ">
      <x-admin.header />
      <main class="flex-1 space-y-5 px-4 py-4 lg:p-6 xl:px-10">
        <div class="rounded-2xl bg-white p-4 sm:p-6">
          <p class="text-xs font-semibold uppercase tracking-wide text-primary">3rd party setup</p>
          <h1 class="mt-1 text-xl font-bold text-light-primary-text">WhatsApp Configuration</h1>
          <p class="mt-1 text-sm text-light-secondary-text">Configure WhatsApp templates for customer login and order confirmation.</p>
        </div>
        @if (session('success'))
          <div role="status" class="rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800">{{ session('success') }}</div>
        @endif
        @if (session('error'))
          <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
          <div role="alert" class="rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
        @endif
        <form method="POST" action="{{ route('admin.whatsapp.update') }}" class="space-y-4">
          @csrf
          @method('PATCH')
          <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6">
            <h2 class="mb-2 text-lg font-bold text-light-primary-text">Provider and template</h2>
            <p class="mb-6 text-sm text-light-secondary-text">The sender supports Meta Cloud API and Alots' Meta-compatible send route. For Alots, use https://alots.io as the base URL; the sender appends v21.0, the phone number ID, and /messages. Use the Bearer token and exact template name and language from the provider.</p>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:gap-6">
              <x-admin.email-field name="provider_name" label="Provider Name" :value="$settings['provider_name'] ?? 'meta_cloud'" required autocomplete="off" />
              <x-admin.email-field name="provider_api_base_url" label="Provider API Base URL" type="url" :value="$settings['provider_api_base_url'] ?? 'https://graph.facebook.com'" required autocomplete="off" />
              <x-admin.email-field name="business_account_id" label="WhatsApp Business Account ID" :value="$settings['business_account_id'] ?? ''" autocomplete="off" />
              <x-admin.email-field name="phone_number_id" label="Phone Number ID" :value="$settings['phone_number_id'] ?? ''" required autocomplete="off" />
              <x-admin.email-field name="template_name" label="OTP Message Template Name" :value="$settings['template_name'] ?? 'login_otp_verification'" required autocomplete="off" />
              <x-admin.email-field name="order_confirmation_template_name" label="Order Confirmation Template Name" :value="$settings['order_confirmation_template_name'] ?? 'order_confirmation_list'" required autocomplete="off" />
              <div>
                <x-admin.email-field name="order_confirmation_image" label="Order Confirmation Header Image URL or Meta Media ID" :value="$settings['order_confirmation_image'] ?? ''" autocomplete="off" />
                <p class="mt-2 px-4 text-xs text-light-secondary-text">Required for automatic order messages. Use a public HTTPS image URL or uploaded Meta media ID.</p>
              </div>
              <x-admin.email-field name="template_language" label="Template Language" :value="$settings['template_language'] ?? 'en'" required autocomplete="off" />
              <div class="md:col-span-2">
                <x-admin.email-field name="access_token" label="Access Token" type="password" autocomplete="new-password" />
                <p class="mt-2 px-4 text-xs text-light-secondary-text">{{ $hasToken ? 'Token saved. Leave blank to keep it.' : 'Enter a token with permission to send WhatsApp messages.' }}</p>
              </div>
            </div>
          </section>
          <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6">
            <h2 class="mb-4 text-lg font-bold text-light-primary-text">Test and availability</h2>
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2">
              <div>
                <x-admin.email-field name="test_number" label="Test WhatsApp Number" type="tel" :value="$settings['test_number'] ?? ''" placeholder="+919876543210 or 919876543210" autocomplete="off" />
                <p class="mt-2 px-4 text-xs text-light-secondary-text">The sender removes a leading + before submitting the recipient number.</p>
              </div>
              <div>
                <x-admin.email-field name="order_test_image" label="Order Test Header Image URL or Meta Media ID" placeholder="https://your-public-site.com/order-image.jpg or media ID" autocomplete="off" />
              </div>
              <div>
                <label for="order_test_body_values" class="mb-2 block text-sm font-medium text-light-primary-text">Order confirmation test body values</label>
                <textarea id="order_test_body_values" name="order_test_body_values" rows="4" class="w-full rounded-xl border border-gray-300 px-4 py-3 text-sm">{{ old('order_test_body_values', "Sample Customer\nTEST-ORDER-1001\n1 x Sample Product\nINR 999.00") }}</textarea>
                <p class="mt-2 text-xs text-light-secondary-text">Sample values for body variables 1–4. Edit them to match the wording and variable order of your approved template. Use a public HTTPS image URL or an uploaded Meta media ID; localhost images cannot be fetched by WhatsApp.</p>
              </div>
              <div class="flex items-center gap-3 md:pt-8">
                <div class="w-full">
                  <x-admin.email-field name="order_test_button_url_value" label="Visit website button URL value (optional)" placeholder="Only for a template URL ending in a variable" autocomplete="off" />
                  <p class="mt-2 text-xs text-light-secondary-text">The button URL is set in Alots/Meta. A fixed URL must be changed there. If the template URL ends in a variable, enter only that variable's value here.</p>
                </div>
              </div>
              <div class="flex items-center gap-3 md:pt-8">
                <input type="hidden" name="enabled" value="0">
                <input id="enabled" name="enabled" type="checkbox" value="1" @checked((string) old('enabled', $settings['enabled'] ?? '0') === '1') class="size-5 accent-primary">
                <label for="enabled" class="text-sm font-medium text-light-primary-text">Enable WhatsApp OTP and order confirmations</label>
              </div>
            </div>
          </section>
          <div class="flex flex-wrap justify-end gap-3">
            <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full border border-primary px-4 text-sm font-bold text-primary hover:bg-primary-alpha-16">Save WhatsApp Settings</button>
            <button type="submit" name="send_test" value="1" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-bold text-white hover:bg-primary-dark">Save &amp; Send OTP Test</button>
            <button type="submit" name="send_order_test" value="1" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-bold text-white hover:bg-primary-dark">Save &amp; Send Order Confirmation Test</button>
          </div>
        </form>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
