<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Email | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="email" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
      <x-admin.header />
      <main class="flex-1 space-y-5 px-4 py-4 lg:p-6 xl:px-10">
        <div class="rounded-2xl bg-white p-4 sm:p-6">
          <p class="text-xs font-semibold uppercase tracking-wide text-primary">3rd party setup</p>
          <h1 class="mt-1 text-xl font-bold text-light-primary-text">Email</h1>
          <p class="mt-1 text-sm text-light-secondary-text">Configure outgoing emails for your store.</p>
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

  <form method="POST" action="{{ route('admin.email.update') }}" class="space-y-4">
    @csrf
    @method('PATCH')
    <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="smtp-settings">
      <h2 id="smtp-settings" class="mb-2 text-lg font-bold text-light-primary-text">SMTP Configuration</h2>
      <p class="mb-6 text-sm text-light-secondary-text">These settings control outgoing store emails. Save them before sending a test.</p>
      <div class="grid grid-cols-1 gap-4 md:grid-cols-2 lg:gap-6">
        <x-admin.email-field name="smtp_host" label="SMTP Host" :value="$settings['smtp_host'] ?? ''" required autocomplete="off" />
        <x-admin.email-field name="smtp_port" label="SMTP Port" type="number" :value="$settings['smtp_port'] ?? '587'" min="1" max="65535" required />
        <div>
          <label for="smtp_encryption" class="mb-2 block text-sm font-medium text-light-secondary-text">Encryption</label>
          <select id="smtp_encryption" name="smtp_encryption" class="h-14 w-full rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text outline-none focus:border-primary" required>
            <option value="starttls" @selected(old('smtp_encryption', $settings['smtp_encryption'] ?? 'starttls') === 'starttls')>STARTTLS (usually port 587)</option>
            <option value="ssl" @selected(old('smtp_encryption', $settings['smtp_encryption'] ?? 'starttls') === 'ssl')>SSL/TLS (usually port 465)</option>
            <option value="none" @selected(old('smtp_encryption', $settings['smtp_encryption'] ?? 'starttls') === 'none')>None</option>
          </select>
        </div>
        <x-admin.email-field name="smtp_username" label="SMTP Username" :value="$settings['smtp_username'] ?? ''" autocomplete="off" />
        <div>
          <x-admin.email-field name="smtp_password" label="SMTP Password" type="password" autocomplete="new-password" />
          <p class="mt-2 px-4 text-xs text-light-secondary-text">{{ $hasPassword ? 'Password saved. Leave blank to keep it.' : 'Enter the SMTP password if your server requires one.' }}</p>
        </div>
        <x-admin.email-field name="smtp_from_email" label="From Email" type="email" :value="$settings['smtp_from_email'] ?? ''" required />
        <x-admin.email-field name="smtp_from_name" label="From Name" :value="$settings['smtp_from_name'] ?? ''" required />
      </div>
    </section>

    <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="test-email-settings">
      <h2 id="test-email-settings" class="mb-2 text-lg font-bold text-light-primary-text">Test Email</h2>
      <p class="mb-5 text-sm text-light-secondary-text">Send a test using the settings entered above.</p>
      <div class="max-w-xl"><x-admin.email-field name="test_recipient_email" label="Test Recipient Email" type="email" :value="$settings['test_recipient_email'] ?? ''" /></div>
    </section>

    <div class="flex flex-wrap justify-end gap-4">
      <button type="submit" class="inline-flex h-9 items-center justify-center rounded-full border border-primary px-4 text-sm font-bold text-primary hover:bg-primary-alpha-16">Save Changes</button>
      <button type="submit" name="send_test" value="1" class="inline-flex h-9 items-center justify-center rounded-full bg-primary px-4 text-sm font-bold text-white hover:bg-primary-dark">Save &amp; Send Test Email</button>
    </div>
  </form>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
