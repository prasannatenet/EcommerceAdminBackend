@props(['active', 'title'])

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <link rel="icon" href="{{ $shopFaviconUrl ?? asset('images/logo/logo-white-icon.svg') }}">
  <title>{{ $title }} | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar :active="$active" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col  ">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <div class="rounded-2xl bg-white">
          <div class="px-4 pt-4 sm:px-6 sm:pt-6">
            <h1 class="text-xl font-bold text-light-primary-text">Settings</h1>
          </div>
          <nav class="-mb-px flex gap-6 overflow-x-auto border-b border-gray-500/20 px-4 sm:gap-10 sm:px-6" aria-label="Settings tabs">
            <a href="{{ route('admin.settings.general') }}" @if ($active === 'general-settings') aria-current="page" @endif class="whitespace-nowrap border-b-3 py-3 text-sm font-semibold transition-colors {{ $active === 'general-settings' ? 'border-primary text-light-primary-text' : 'border-transparent text-light-secondary-text hover:border-gray-300 hover:text-light-primary-text' }}">General</a>
            <a href="{{ route('admin.settings.shop') }}" @if ($active === 'shop-settings') aria-current="page" @endif class="whitespace-nowrap border-b-3 py-3 text-sm font-semibold transition-colors {{ $active === 'shop-settings' ? 'border-primary text-light-primary-text' : 'border-transparent text-light-secondary-text hover:border-gray-300 hover:text-light-primary-text' }}">Shop</a>
            <a href="{{ route('admin.settings.delivery') }}" @if ($active === 'delivery-settings') aria-current="page" @endif class="whitespace-nowrap border-b-3 py-3 text-sm font-semibold transition-colors {{ $active === 'delivery-settings' ? 'border-primary text-light-primary-text' : 'border-transparent text-light-secondary-text hover:border-gray-300 hover:text-light-primary-text' }}">Shipping &amp; Coins</a>
          </nav>
          <div class="space-y-4 px-4 py-6 sm:px-6">
            {{ $slot }}
          </div>
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
