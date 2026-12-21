<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>Inventory | Sellzy Admin</title>
  <meta name="description" content="Review product stock levels and inventory status.">
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="inventory" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <div class="mb-5 flex flex-wrap items-end justify-between gap-4">
          <div>
            <p class="text-sm font-medium text-light-secondary-text">Products</p>
            <h1 class="mt-1 text-xl font-bold text-light-primary-text sm:text-2xl">Manage Inventory</h1>
            <p class="mt-1 text-sm text-light-secondary-text">Live stock levels from your product catalog.</p>
          </div>
          <a href="{{ route('admin.products.stocks.create') }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-dark">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="size-4" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
            Add stock
          </a>
        </div>

        <section class="mb-5 grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4" aria-label="Inventory summary">
          <article class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-light-secondary-text">Total products</p>
            <p class="mt-2 text-2xl font-bold text-light-primary-text">{{ number_format($stats['total']) }}</p>
            <p class="mt-1 text-xs text-light-secondary-text">{{ number_format($stats['untracked']) }} without stock tracking</p>
          </article>
          <article class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-light-secondary-text">In stock</p>
            <p class="mt-2 text-2xl font-bold text-primary-dark">{{ number_format($stats['inStock']) }}</p>
            <p class="mt-1 text-xs text-light-secondary-text">More than 10 units available</p>
          </article>
          <article class="rounded-2xl border border-amber-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-light-secondary-text">Low stock</p>
            <p class="mt-2 text-2xl font-bold text-amber-700">{{ number_format($stats['lowStock']) }}</p>
            <p class="mt-1 text-xs text-light-secondary-text">1 to 10 units available</p>
          </article>
          <article class="rounded-2xl border border-red-200 bg-white p-4 sm:p-5">
            <p class="text-sm font-medium text-light-secondary-text">Out of stock</p>
            <p class="mt-2 text-2xl font-bold text-red-700">{{ number_format($stats['outOfStock']) }}</p>
            <p class="mt-1 text-xs text-light-secondary-text">Stock tracking enabled, quantity is zero</p>
          </article>
        </section>

        <section class="overflow-hidden rounded-2xl border border-gray-500/20 bg-white">
          <div class="border-b border-gray-500/20 p-4 sm:p-5">
            <form method="GET" action="{{ route('admin.inventory.index') }}" class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-[minmax(14rem,1.5fr)_repeat(3,minmax(10rem,1fr))_auto_auto]">
              <label class="sr-only" for="inventory-search">Search products</label>
              <input id="inventory-search" name="q" value="{{ $search }}" type="search" placeholder="Search name, SKU, or brand" class="h-10 w-full rounded-full border border-gray-500/20 bg-gray-50 px-4 text-sm text-light-primary-text placeholder:text-light-secondary-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
              <label class="sr-only" for="inventory-category">Filter by category</label>
              <select id="inventory-category" name="category" class="h-10 w-full rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">All categories</option>
                @foreach ($categories as $availableCategory)
                  <option value="{{ $availableCategory }}" @selected($category === $availableCategory)>{{ $availableCategory }}</option>
                @endforeach
              </select>
              <label class="sr-only" for="inventory-stock">Filter by stock status</label>
              <select id="inventory-stock" name="stock" class="h-10 w-full rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="all" @selected($stockFilter === 'all')>All stock levels</option>
                <option value="in_stock" @selected($stockFilter === 'in_stock')>In stock</option>
                <option value="low_stock" @selected($stockFilter === 'low_stock')>Low stock</option>
                <option value="out_of_stock" @selected($stockFilter === 'out_of_stock')>Out of stock</option>
                <option value="untracked" @selected($stockFilter === 'untracked')>Not tracked</option>
              </select>
              <label class="sr-only" for="inventory-date">Filter by date added</label>
              <select id="inventory-date" name="date" class="h-10 w-full rounded-full border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary">
                <option value="">Any date added</option>
                <option value="7" @selected($dateRange === '7')>Last 7 days</option>
                <option value="30" @selected($dateRange === '30')>Last 30 days</option>
                <option value="365" @selected($dateRange === '365')>Last year</option>
              </select>
              <button type="submit" class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-dark">Filter</button>
              <a href="{{ route('admin.inventory.index') }}" class="inline-flex h-10 items-center justify-center rounded-full border border-gray-300 px-5 text-sm font-semibold text-light-primary-text transition-colors hover:bg-gray-50">Clear</a>
            </form>
          </div>

          <div class="flex flex-wrap items-center justify-between gap-2 px-4 py-3 sm:px-5">
            <h2 class="font-semibold text-light-primary-text">Inventory products</h2>
            <p class="text-sm text-light-secondary-text">{{ number_format($products->total()) }} {{ \Illuminate\Support\Str::plural('product', $products->total()) }}</p>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full min-w-[760px] border-collapse text-left text-sm">
              <thead class="border-y border-gray-500/20 bg-gray-50">
                <tr>
                  <th scope="col" class="px-4 py-3 font-semibold text-light-primary-text sm:px-5">Product</th>
                  <th scope="col" class="px-4 py-3 font-semibold text-light-primary-text">Product ID / SKU</th>
                  <th scope="col" class="px-4 py-3 font-semibold text-light-primary-text">Category</th>
                  <th scope="col" class="px-4 py-3 font-semibold text-light-primary-text">Stock</th>
                  <th scope="col" class="px-4 py-3 font-semibold text-light-primary-text">Status</th>
                  <th scope="col" class="px-4 py-3 font-semibold text-light-primary-text">Updated</th>
                  <th scope="col" class="px-4 py-3 text-right font-semibold text-light-primary-text sm:px-5">Actions</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-gray-200">
                @forelse ($products as $product)
                  @php
                    $inventoryStatus = ! $product->manage_stock
                      ? 'Not tracked'
                      : ((int) $product->stock_quantity === 0
                        ? 'Out of stock'
                        : ($product->stock_quantity <= 10 ? 'Low stock' : 'In stock'));
                    $statusClasses = match ($inventoryStatus) {
                      'In stock' => 'bg-primary/10 text-primary-dark',
                      'Low stock' => 'bg-amber-100 text-amber-800',
                      'Out of stock' => 'bg-red-100 text-red-700',
                      default => 'bg-gray-100 text-gray-600',
                    };
                  @endphp
                  <tr class="transition-colors hover:bg-gray-50/70">
                    <td class="px-4 py-3 sm:px-5">
                      <div class="flex min-w-0 items-center gap-3">
                        @if ($product->primary_image)
                          <img src="{{ Storage::disk('public')->url($product->primary_image) }}" alt="{{ $product->name }}" loading="lazy" class="product-table-thumbnail bg-white">
                        @else
                          <div class="product-table-thumbnail flex items-center justify-center bg-gray-100 text-light-secondary-text" aria-hidden="true">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-5"><path stroke-linecap="round" stroke-linejoin="round" d="m3 16 5-5 4 4 3-3 6 6M5 20h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2ZM8 8h.01"/></svg>
                          </div>
                        @endif
                        <a href="{{ route('admin.inventory.show', $product) }}" class="min-w-0 truncate font-semibold text-light-primary-text hover:text-primary">{{ $product->name }}</a>
                      </div>
                    </td>
                    <td class="px-4 py-3">
                      <span class="block whitespace-nowrap font-mono text-xs text-light-primary-text">{{ sprintf('PRD-%06d', $product->id) }}</span>
                      <span class="mt-1 block whitespace-nowrap text-xs text-light-secondary-text">{{ $product->sku ?: 'No SKU' }}</span>
                    </td>
                    <td class="px-4 py-3 text-light-secondary-text">{{ $product->categoryRecord?->name ?? $product->category ?? 'Uncategorized' }}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-semibold text-light-primary-text">{{ $product->manage_stock ? number_format($product->stock_quantity).' units' : 'Not tracked' }}</td>
                    <td class="px-4 py-3"><span class="whitespace-nowrap rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusClasses }}">{{ $inventoryStatus }}</span></td>
                    <td class="whitespace-nowrap px-4 py-3 text-light-secondary-text">{{ $product->updated_at?->format('d M Y') ?? 'Not available' }}</td>
                    <td class="px-4 py-3 sm:px-5">
                      <div class="flex justify-end gap-1">
                        <a href="{{ route('admin.inventory.show', $product) }}" title="View inventory for {{ $product->name }}" aria-label="View inventory for {{ $product->name }}" class="inline-flex size-9 items-center justify-center rounded-full text-light-secondary-text transition-colors hover:bg-gray-100 hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" class="size-5" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" title="Edit {{ $product->name }}" aria-label="Edit {{ $product->name }}" class="inline-flex size-9 items-center justify-center rounded-full text-light-secondary-text transition-colors hover:bg-gray-100 hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
                        </a>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr><td colspan="7" class="px-5 py-14 text-center">
                    <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-gray-100 text-light-secondary-text" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5zM3 7.5l9 4.5m0 9v-9m0 0 9-4.5"/></svg></div>
                    <p class="font-semibold text-light-primary-text">No inventory products found</p>
                    <p class="mt-1 text-sm text-light-secondary-text">Try adjusting the filters or add a product to your catalog.</p>
                  </td></tr>
                @endforelse
              </tbody>
            </table>
          </div>

          @if ($products->hasPages())
            <div class="border-t border-gray-500/20 p-4 sm:p-5">{{ $products->links() }}</div>
          @endif
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
