<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>Draft Products | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="products.drafts" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col   transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto bg-gray-50 px-4 py-4 lg:p-6 xl:px-10">
        <section class="w-full overflow-hidden rounded-2xl border border-gray-500/20 bg-white">
          <div class="flex flex-wrap items-center justify-between gap-4 p-4 pb-4 sm:p-6">
            <div>
              <h1 class="text-xl font-bold text-light-primary-text">Draft Products</h1>
              <p class="mt-1 text-sm text-light-secondary-text">{{ $products->total() }} {{ \Illuminate\Support\Str::plural('draft product', $products->total()) }}</p>
            </div>
            <a href="{{ route('admin.products.create') }}" class="inline-flex h-9 items-center rounded-full bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-dark">Add Product</a>
          </div>

          <div class="px-4 pb-5 mb-4">
          <form method="GET" action="{{ route('admin.products.drafts') }}" class="flex flex-col gap-3  border-gray-500/20 px-4 pb-5 sm:flex-row sm:items-center sm:px-6">

          <div class="mb-4 border-t border-gray-500/20 px-4 pb-5 pt-4">
          <form method="GET" action="{{ route('admin.products.drafts') }}" class="flex flex-col gap-3 px-4 sm:flex-row sm:items-center sm:px-6">
            <label class="sr-only" for="draft-product-search">Search draft products</label>
            <input id="draft-product-search" name="q" value="{{ $search }}" type="search" placeholder="Search by product name, SKU, or brand" class="h-10 w-full rounded-full border border-gray-300 bg-gray-50 px-4 text-sm text-light-primary-text placeholder:text-light-secondary-text focus:border-primary focus:outline-none sm:max-w-sm">
            <button type="submit" class="h-10 rounded-full bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-dark">Search</button>
            @if ($search)
              <a href="{{ route('admin.products.drafts') }}" class="text-sm font-medium text-light-secondary-text hover:text-primary">Clear</a>
            @endif
          </form>
          </div>

          <div class="relative w-full overflow-auto">
            <table class="w-full min-w-[900px] text-sm">
              <thead>
                <tr class="border-y border-gray-500/20 bg-gray-100 text-left text-sm font-semibold text-light-primary-text">
                  <th class="px-5 py-3">Product ID</th>
                  <th class="px-3 py-3">Product</th>
                  <th class="px-3 py-3">Category</th>
                  <th class="px-3 py-3">Price</th>
                  <th class="px-3 py-3">SKU</th>
                  <th class="px-3 py-3">Stock</th>
                  <th class="px-3 py-3">Status</th>
                  <th class="px-5 py-3 text-right">Actions</th>
                </tr>
              </thead>
              <tbody>
                @forelse ($products as $product)
                  <tr class="border-b border-gray-500/20 last:border-0 hover:bg-gray-50/50">
                    <td class="whitespace-nowrap px-5 py-3.5 font-mono text-xs text-light-secondary-text">{{ sprintf('PRD-%06d', $product->id) }}</td>
                    <td class="px-3 py-3.5">
                      <div class="flex min-w-0 items-center gap-3">
                        @if ($product->primary_image)
                          <img src="{{ Storage::disk('public')->url($product->primary_image) }}" alt="{{ $product->name }}" class="product-table-thumbnail" loading="lazy">
                        @else
                          <span class="product-table-thumbnail flex items-center justify-center bg-gray-100 text-xs font-semibold text-gray-400">No image</span>
                        @endif
                        <span class="truncate font-semibold text-light-primary-text">{{ $product->name }}</span>
                      </div>
                    </td>
                    <td class="px-3 py-3.5 text-light-secondary-text">{{ $product->category ?: '—' }}</td>
                    <td class="whitespace-nowrap px-3 py-3.5 font-semibold text-primary">&#8377;{{ number_format((float) $product->sale_price, 2) }}</td>
                    <td class="whitespace-nowrap px-3 py-3.5 font-mono text-xs text-light-secondary-text">{{ $product->sku ?: '—' }}</td>
                    <td class="whitespace-nowrap px-3 py-3.5 text-light-secondary-text">{{ $product->manage_stock ? $product->stock_quantity : 'Not tracked' }}</td>
                    <td class="px-3 py-3.5">
                      <form method="POST" action="{{ route('admin.products.status', $product) }}" data-product-status-form>
                        @csrf
                        @method('PATCH')
                        <label class="sr-only" for="draft-product-status-{{ $product->id }}">Change status for {{ $product->name }}</label>
                        <select id="draft-product-status-{{ $product->id }}" name="status" class="rounded-full border-0 bg-warning-alpha-16 px-3 py-1 text-xs font-semibold text-warning-dark focus:outline-none focus:ring-2 focus:ring-primary">
                          <option value="published">Published</option>
                          <option value="draft" selected>Draft</option>
                          <option value="pending">Pending</option>
                        </select>
                      </form>
                    </td>
                    <td class="px-5 py-3.5">
                      <div class="flex items-center justify-end gap-1">
                        <a href="{{ route('admin.products.show', $product) }}" class="inline-flex size-9 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" aria-label="View details for {{ $product->name }}" title="View details">
                          <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg>
                        </a>
                        <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex size-9 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" aria-label="Edit {{ $product->name }}" title="Edit">
                          <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
                        </a>
                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-product-delete-form>
                          @csrf
                          @method('DELETE')
                          <button type="submit" class="inline-flex size-9 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-red-50 hover:text-error" aria-label="Delete {{ $product->name }}" title="Delete">
                            <svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2m3 0-1 14H6L5 6"/><path d="M10 11v5m4-5v5"/></svg>
                          </button>
                        </form>
                      </div>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="8" class="px-5 py-12 text-center text-sm text-light-secondary-text" style="padding: 10px">No draft products found.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
            <div class="border-t border-gray-500/20 p-4 sm:p-6">{{ $products->links('admin.pagination') }}</div>
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/products.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
