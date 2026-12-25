<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Affiliate Marketing | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="affiliate-marketing" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)]">
      <x-admin.header />
      <main class="flex-1 px-4 py-4 lg:p-6 xl:px-10">
        <section class="rounded-2xl bg-white p-4 sm:p-6">
          <h1 class="text-xl font-bold text-light-primary-text">Affiliate Marketing</h1>
          <p class="mt-2 text-sm text-light-secondary-text">Affiliate program setup is not configured yet.</p>
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
