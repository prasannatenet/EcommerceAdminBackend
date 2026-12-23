<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>Stock Products | <x-admin.shop-name /></title>
  <meta name="description" content="Manage live product stock levels.">
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="products.stocks" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
          <div>
            <p class="text-sm font-medium text-light-secondary-text">Products</p>
            <h1 class="mt-1 text-xl font-bold text-light-primary-text sm:text-2xl">Stock Products</h1>
            <p class="mt-1 text-sm text-light-secondary-text">Live stock levels and tracking status from your catalog.</p>
          </div>
          <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.products.stocks.export', request()->query()) }}" class="inline-flex h-10 items-center rounded-full border border-gray-300 bg-white px-4 text-sm font-semibold text-light-primary-text hover:bg-gray-50">Download CSV</a>
            <a href="{{ route('admin.products.stocks.create') }}" class="inline-flex h-10 items-center rounded-full bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-dark">Add stock</a>
          </div>
        </div>

        @if (session('success'))
          <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">{{ session('success') }}</div>
        @endif

        <section class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Stock summary">
          <article class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-5"><p class="text-sm font-medium text-light-secondary-text">Total products</p><p class="mt-2 text-2xl font-bold text-light-primary-text">{{ number_format($stats['total']) }}</p><p class="mt-1 text-xs text-light-secondary-text">{{ number_format($stats['untracked']) }} without tracking</p></article>
          <article class="rounded-2xl border border-green-200 bg-white p-4 sm:p-5"><p class="text-sm font-medium text-light-secondary-text">In stock</p><p class="mt-2 text-2xl font-bold text-green-700">{{ number_format($stats['inStock']) }}</p><p class="mt-1 text-xs text-light-secondary-text">More than 10 tracked units</p></article>
          <article class="rounded-2xl border border-amber-200 bg-white p-4 sm:p-5"><p class="text-sm font-medium text-light-secondary-text">Low stock</p><p class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($stats['lowStock']) }}</p><p class="mt-1 text-xs text-light-secondary-text">1 to 10 tracked units</p></article>
          <article class="rounded-2xl border border-red-200 bg-white p-4 sm:p-5"><p class="text-sm font-medium text-light-secondary-text">Out of stock</p><p class="mt-2 text-2xl font-bold text-red-700">{{ number_format($stats['outOfStock']) }}</p><p class="mt-1 text-xs text-light-secondary-text">Tracked products with zero units</p></article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-gray-500/20 bg-white">
          <div class="border-b border-gray-500/20 p-4 sm:p-5">
            <form method="GET" action="{{ route('admin.products.stocks') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(14rem,1.5fr)_repeat(3,minmax(10rem,1fr))_auto_auto]">
              <label class="sr-only" for="stock-search">Search products</label>
              <input id="stock-search" name="q" value="{{ $search }}" type="search" placeholder="Search name, SKU, or brand" class="h-10 w-full rounded-full border border-gray-500/20 bg-gray-50 px-4 text-sm text-light-primary-text placeholder:text-light-secondary-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
              <label class="sr-only" for="stock-category">Filter category</label>
              <select id="stock-category" name="category" class="h-10 rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text"><option value="">All categories</option>@foreach ($categories as $availableCategory)<option value="{{ $availableCategory }}" @selected($category === $availableCategory)>{{ $availableCategory }}</option>@endforeach</select>
              <label class="sr-only" for="stock-status">Filter stock status</label>
              <select id="stock-status" name="stock" class="h-10 rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text">
                <option value="all" @selected($stockFilter === 'all')>All stock levels</option><option value="in_stock" @selected($stockFilter === 'in_stock')>In stock</option><option value="low_stock" @selected($stockFilter === 'low_stock')>Low stock</option><option value="out_of_stock" @selected($stockFilter === 'out_of_stock')>Out of stock</option><option value="untracked" @selected($stockFilter === 'untracked')>Not tracked</option>
              </select>
              <label class="sr-only" for="stock-sort">Sort products</label>
              <select id="stock-sort" name="sort" class="h-10 rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text"><option value="updated" @selected($sort === 'updated')>Recently updated</option><option value="name" @selected($sort === 'name')>Name A to Z</option><option value="stock_asc" @selected($sort === 'stock_asc')>Lowest quantity</option><option value="stock_desc" @selected($sort === 'stock_desc')>Highest quantity</option></select>
              <button type="submit" class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-dark">Apply</button>
              <a href="{{ route('admin.products.stocks') }}" class="inline-flex h-10 items-center justify-center rounded-full border border-gray-300 px-5 text-sm font-semibold text-light-primary-text hover:bg-gray-50">Clear</a>
            </form>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full min-w-[900px] text-left text-sm">
              <thead class="border-b border-gray-500/20 bg-gray-50 text-light-primary-text"><tr><th class="px-5 py-3 font-semibold">Product</th><th class="px-3 py-3 font-semibold">Category</th><th class="px-3 py-3 font-semibold">Price</th><th class="px-3 py-3 font-semibold">Quantity</th><th class="px-3 py-3 font-semibold">Tracking</th><th class="px-3 py-3 font-semibold">Seller</th><th class="px-3 py-3 font-semibold">Updated</th><th class="px-5 py-3 text-right font-semibold">Actions</th></tr></thead>
              <tbody class="divide-y divide-gray-500/10">
                @forelse ($products as $product)
                  @php
                    $stockStatus = !$product->manage_stock ? 'Not tracked' : ($product->stock_quantity === 0 ? 'Out of stock' : ($product->stock_quantity <= 10 ? 'Low stock' : 'In stock'));
                    $stockColor = !$product->manage_stock ? 'bg-gray-100 text-gray-700' : ($product->stock_quantity === 0 ? 'bg-red-50 text-red-700' : ($product->stock_quantity <= 10 ? 'bg-amber-50 text-amber-700' : 'bg-green-50 text-green-700'));
                  @endphp
                  <tr class="hover:bg-gray-50/70">
                    <td class="px-5 py-4"><div class="flex items-center gap-3"><div class="flex size-16 shrink-0 items-center justify-center overflow-hidden rounded-xl border border-gray-200 bg-gray-100">@if ($product->primary_image)<img src="{{ Storage::disk('public')->url($product->primary_image) }}" alt="{{ $product->name }}" loading="lazy" class="size-full object-cover">@else<span class="text-sm font-bold text-light-secondary-text">{{ str($product->name)->substr(0, 1)->upper() }}</span>@endif</div><div class="min-w-0"><a href="{{ route('admin.products.show', $product) }}" class="font-semibold text-light-primary-text hover:text-primary">{{ $product->name }}</a><p class="mt-0.5 text-xs text-light-secondary-text">{{ $product->sku ?: 'No SKU' }} · PRD-{{ str_pad((string) $product->id, 6, '0', STR_PAD_LEFT) }}</p></div></div></td>
                    <td class="px-3 py-4 text-light-secondary-text">{{ $product->category ?: 'Uncategorized' }}</td>
                    <td class="px-3 py-4 whitespace-nowrap text-light-primary-text">₹{{ number_format((float) $product->sale_price, 2) }}</td>
                    <td class="px-3 py-4 font-semibold text-light-primary-text">{{ $product->manage_stock ? number_format($product->stock_quantity) : '—' }}</td>
                    <td class="px-3 py-4"><span class="inline-flex rounded-full px-2.5 py-1 text-xs font-semibold {{ $stockColor }}">{{ $stockStatus }}</span></td>
                    <td class="px-3 py-4 text-light-secondary-text">{{ $product->seller ?: '—' }}</td>
                    <td class="px-3 py-4 whitespace-nowrap text-light-secondary-text">{{ $product->updated_at?->format('d M Y') ?: '—' }}</td>
                    <td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.products.stocks.create', ['product_id' => $product->id]) }}" class="inline-flex h-8 items-center rounded-full bg-primary px-3 text-xs font-semibold text-white hover:bg-primary-dark">Add stock</a><a href="{{ route('admin.inventory.show', $product) }}" class="inline-flex h-8 items-center rounded-full border border-gray-300 px-3 text-xs font-semibold text-light-primary-text hover:bg-gray-50">View</a></div></td>
                  </tr>
                @empty
                  <tr><td colspan="8" class="px-5 py-12 text-center"><p class="font-semibold text-light-primary-text">No products match these filters</p><p class="mt-1 text-sm text-light-secondary-text">Try another search or clear the filters.</p></td></tr>
                @endforelse
              </tbody>
            </table>
          </div>

          <div class="border-t border-gray-500/20 p-4">{{ $products->links('admin.pagination') }}</div>
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
