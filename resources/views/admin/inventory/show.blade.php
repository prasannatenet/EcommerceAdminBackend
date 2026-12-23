<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $product->name }} Inventory | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  @php
    $inventoryStatus = ! $product->manage_stock
      ? 'Not tracked'
      : ((int) $product->stock_quantity === 0
        ? 'Out of stock'
        : ((int) $product->stock_quantity <= 10 ? 'Low stock' : 'In stock'));
    $statusClasses = match ($inventoryStatus) {
      'In stock' => 'bg-primary/10 text-primary-dark',
      'Low stock' => 'bg-amber-100 text-amber-800',
      'Out of stock' => 'bg-red-100 text-red-700',
      default => 'bg-gray-100 text-gray-600',
    };
  @endphp
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="inventory" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <section class="rounded-2xl bg-white p-4 sm:p-6">
          <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div class="flex items-center gap-3">
              <a href="{{ route('admin.inventory.index') }}" aria-label="Back to inventory" class="inline-flex size-9 items-center justify-center rounded-full text-light-secondary-text transition-colors hover:bg-gray-100 hover:text-primary focus:outline-none focus:ring-2 focus:ring-primary">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h12"/></svg>
              </a>
              <div>
                <p class="font-mono text-xs text-light-secondary-text">{{ sprintf('PRD-%06d', $product->id) }}</p>
                <h1 class="text-2xl font-bold text-light-primary-text">Inventory details</h1>
              </div>
            </div>
            <a href="{{ route('admin.products.stocks.create', ['product_id' => $product->id]) }}" class="inline-flex h-10 items-center gap-2 rounded-full bg-primary px-4 text-sm font-semibold text-white transition-colors hover:bg-primary-dark">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" class="size-4" aria-hidden="true"><path d="M12 5v14M5 12h14"/></svg>
              Add stock
            </a>
          </div>

          @if (session('success'))
            <div class="mb-5 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-800" role="status">{{ session('success') }}</div>
          @endif
          @if ($errors->any())
            <div class="mb-5 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700" role="alert">{{ $errors->first() }}</div>
          @endif

          <div class="space-y-5">
            <section class="rounded-2xl border border-gray-500/20 pb-5">
              <div class="border-b border-gray-500/20 px-4 py-4 sm:px-6">
                <h2 class="text-lg font-bold text-light-primary-text">Basic information</h2>
              </div>
              <div class="p-4 sm:p-6">
                <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center">
                  @if ($product->primary_image)
                    <img src="{{ Storage::disk('public')->url($product->primary_image) }}" alt="{{ $product->name }}" class="size-20 shrink-0 rounded-xl border border-gray-200 bg-white object-cover">
                  @else
                    <div class="flex size-20 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-light-secondary-text" aria-label="No product image">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-8" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 16 5-5 4 4 3-3 6 6M5 20h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2ZM8 8h.01"/></svg>
                    </div>
                  @endif
                  <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                      <div>
                        <h3 class="text-xl font-bold text-light-primary-text">{{ $product->name }}</h3>
                        <div class="mt-2 flex flex-wrap gap-x-5 gap-y-2 text-sm text-light-secondary-text">
                          <span>{{ $product->categoryRecord?->name ?? $product->category ?? 'Uncategorized' }}</span>
                          <span class="capitalize">{{ str_replace('_', ' ', $product->product_type ?: 'Product') }}</span>
                          @if ($product->sku)<span>SKU: {{ $product->sku }}</span>@endif
                        </div>
                      </div>
                      <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $statusClasses }}">{{ $inventoryStatus }}</span>
                    </div>
                  </div>
                </div>

                <div class="grid gap-4 sm:grid-cols-2">
                  <article class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 p-4 sm:p-5">
                    <div>
                      <p class="text-sm font-semibold text-light-secondary-text">Current stock</p>
                      <p class="mt-1 text-2xl font-bold text-light-primary-text">{{ $product->manage_stock ? number_format((int) $product->stock_quantity).' units' : 'Not tracked' }}</p>
                    </div>
                    <span class="flex size-11 items-center justify-center rounded-full bg-primary/10 text-primary-dark" aria-hidden="true">
                      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-5"><path d="M3 7.5 12 3l9 4.5v9L12 21l-9-4.5zM3 7.5l9 4.5m0 9v-9m0 0 9-4.5"/></svg>
                    </span>
                  </article>
                  <article class="flex items-center justify-between gap-4 rounded-xl border border-gray-200 p-4 sm:p-5">
                    <div>
                      <p class="text-sm font-semibold text-light-secondary-text">Stock tracking</p>
                      <p class="mt-1 text-lg font-bold text-light-primary-text">{{ $product->manage_stock ? 'Enabled' : 'Disabled' }}</p>
                      <p class="mt-1 text-xs text-light-secondary-text">Last product update: {{ $product->updated_at?->format('d M Y, g:i A') ?? 'Not available' }}</p>
                    </div>
                    <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->manage_stock ? 'bg-primary/10 text-primary-dark' : 'bg-gray-100 text-gray-600' }}">{{ $product->manage_stock ? 'Tracked' : 'Untracked' }}</span>
                  </article>
                </div>

                <dl class="mt-5 grid gap-x-6 gap-y-4 border-t border-gray-100 pt-5 text-sm sm:grid-cols-2 lg:grid-cols-3">
                  <div><dt class="text-light-secondary-text">Product code</dt><dd class="mt-1 font-mono font-semibold text-light-primary-text">{{ sprintf('PRD-%06d', $product->id) }}</dd></div>
                  <div><dt class="text-light-secondary-text">SKU</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->sku ?: 'Not set' }}</dd></div>
                  <div><dt class="text-light-secondary-text">Brand</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->brand ?: 'Not set' }}</dd></div>
                  <div><dt class="text-light-secondary-text">Seller</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->seller ?: 'Not set' }}</dd></div>
                  <div><dt class="text-light-secondary-text">Product status</dt><dd class="mt-1 font-semibold capitalize text-light-primary-text">{{ $product->status }}</dd></div>
                  <div><dt class="text-light-secondary-text">Added</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->created_at?->format('d M Y') ?? 'Not available' }}</dd></div>
                </dl>
              </div>
            </section>

            <section class="rounded-2xl border border-gray-500/20 p-4 sm:p-5">
              <h2 class="text-lg font-bold text-light-primary-text">Record a sale</h2>
              <p class="mt-1 text-sm text-light-secondary-text">Enter a completed sale to subtract it from available inventory and add it to the movement history.</p>
              <form method="POST" action="{{ route('admin.inventory.sales.store', $product) }}" class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @csrf
                @if ($product->product_type === 'variable')
                  <div class="lg:col-span-2">
                    <label for="sale-variant" class="mb-1 block text-sm font-medium text-light-primary-text">Variation</label>
                    <select id="sale-variant" name="variant_index" required class="h-11 w-full rounded-lg border border-gray-300 bg-white px-3 text-sm">
                      <option value="">Choose the variation sold</option>
                      @foreach ($variants as $index => $variant)
                        @if (! empty($variant['attributes']))
                          <option value="{{ $index }}" @selected((string) old('variant_index') === (string) $index)>{{ $variant['label'] ?? 'Variation '.($index + 1) }} ({{ number_format((int) ($variant['stock_quantity'] ?? 0)) }} available)</option>
                        @endif
                      @endforeach
                    </select>
                    @error('variant_index')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                  </div>
                @endif
                <div>
                  <label for="sale-quantity" class="mb-1 block text-sm font-medium text-light-primary-text">Quantity sold</label>
                  <input id="sale-quantity" name="quantity" type="number" min="1" max="4294967295" value="{{ old('quantity', 1) }}" required class="h-11 w-full rounded-lg border border-gray-300 px-3 text-sm">
                  @error('quantity')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>
                <div>
                  <label for="sale-reference" class="mb-1 block text-sm font-medium text-light-primary-text">Order or receipt reference</label>
                  <input id="sale-reference" name="reference" value="{{ old('reference') }}" maxlength="255" class="h-11 w-full rounded-lg border border-gray-300 px-3 text-sm" placeholder="Optional">
                </div>
                <div class="sm:col-span-2 lg:col-span-4">
                  <label for="sale-note" class="mb-1 block text-sm font-medium text-light-primary-text">Note</label>
                  <textarea id="sale-note" name="note" rows="2" maxlength="2000" class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm" placeholder="Optional sale details">{{ old('note') }}</textarea>
                </div>
                <div class="sm:col-span-2 lg:col-span-4">
                  <button type="submit" class="inline-flex h-10 items-center rounded-full bg-primary px-5 text-sm font-semibold text-white hover:bg-primary-dark">Record sale</button>
                </div>
              </form>
            </section>

            <section class="overflow-hidden rounded-2xl border border-gray-500/20">
              <div class="border-b border-gray-500/20 p-4 sm:p-5">
                <h2 class="text-lg font-bold text-light-primary-text">Stock movement history</h2>
                <p class="mt-1 text-sm text-light-secondary-text">Stock additions and recorded sales, newest first.</p>
              </div>
              @if ($movements->isEmpty())
                <p class="p-8 text-center text-sm text-light-secondary-text">No stock movements have been recorded yet.</p>
              @else
                <div class="overflow-x-auto">
                  <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-gray-50 text-light-secondary-text"><tr><th class="px-4 py-3 font-semibold">Date</th><th class="px-4 py-3 font-semibold">Movement</th><th class="px-4 py-3 font-semibold">Variation</th><th class="px-4 py-3 font-semibold">Quantity</th><th class="px-4 py-3 font-semibold">Stock change</th><th class="px-4 py-3 font-semibold">Reference / note</th><th class="px-4 py-3 font-semibold">Recorded by</th></tr></thead>
                    <tbody class="divide-y divide-gray-100">
                      @foreach ($movements as $movement)
                        <tr>
                          <td class="whitespace-nowrap px-4 py-3 text-light-secondary-text">{{ $movement->created_at?->format('d M Y, g:i A') }}</td>
                          <td class="px-4 py-3"><span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $movement->type === 'sale' ? 'bg-blue-50 text-blue-700' : 'bg-green-50 text-green-700' }}">{{ $movement->type === 'sale' ? 'Sale' : 'Stock added' }}</span></td>
                          <td class="px-4 py-3">{{ $movement->variant_label ?: '—' }}</td>
                          <td class="px-4 py-3 font-semibold {{ $movement->type === 'sale' ? 'text-blue-700' : 'text-green-700' }}">{{ $movement->type === 'sale' ? '−' : '+' }}{{ number_format($movement->quantity) }}</td>
                          <td class="whitespace-nowrap px-4 py-3 text-light-secondary-text">{{ number_format($movement->stock_before) }} → {{ number_format($movement->stock_after) }}</td>
                          <td class="px-4 py-3 text-light-secondary-text">{{ $movement->reference ?: '—' }}{{ $movement->note ? ' · '.$movement->note : '' }}</td>
                          <td class="px-4 py-3 text-light-secondary-text">{{ $movement->admin?->name ?? 'Admin removed' }}</td>
                        </tr>
                      @endforeach
                    </tbody>
                  </table>
                </div>
                <div class="border-t border-gray-100 p-4">{{ $movements->links('admin.pagination') }}</div>
              @endif
            </section>
          </div>
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
