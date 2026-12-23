<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>Add Stock | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="products.stocks" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <div class="mx-auto w-full max-w-6xl">
          <div class="mb-5 flex flex-wrap items-end justify-between gap-3">
            <div>
              <a href="{{ route('admin.products.stocks') }}" class="mb-2 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h12"/></svg>
                Back to stock products
              </a>
              <h1 class="text-xl font-bold text-light-primary-text sm:text-2xl">Add stock</h1>
              <p class="mt-1 text-sm text-light-secondary-text">Choose a product and enter the quantity to add to its current stock.</p>
            </div>
          </div>

          <form id="stock-form" data-stock-form data-current-variant-index="{{ old('variant_index', $selectedVariantIndex) }}" method="POST" action="{{ route('admin.products.stocks.store') }}" class="space-y-5">
            @csrf
            @if ($errors->any())
              <div class="rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700" role="alert">
                <p class="mb-2 font-semibold">Please correct the following fields:</p>
                <ul class="list-inside list-disc">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>
              </div>
            @endif

            <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="stock-product-heading">
              <div class="mb-5">
                <h2 id="stock-product-heading" class="text-lg font-bold text-light-primary-text">Product</h2>
                <p class="mt-1 text-sm text-light-secondary-text">Product details are loaded from your catalog.</p>
              </div>

              <label for="product" class="mb-2 block text-sm font-medium text-light-primary-text">Select product <span class="text-error">*</span></label>
              <select id="product" name="product_id" data-stock-product required @disabled($products->isEmpty()) class="block h-12 w-full rounded-xl border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:bg-gray-100">
                <option value="">{{ $products->isEmpty() ? 'No products available' : 'Choose a product' }}</option>
                @foreach ($products as $product)
                  <option value="{{ $product->id }}"
                    data-name="{{ $product->name }}"
                    data-code="{{ sprintf('PRD-%06d', $product->id) }}"
                    data-sku="{{ $product->sku }}"
                    data-category="{{ $product->category }}"
                    data-type="{{ $product->product_type }}"
                    data-stock="{{ $product->stock_quantity }}"
                    data-manage-stock="{{ $product->manage_stock ? 'yes' : 'no' }}"
                    data-brand="{{ $product->brand }}"
                    data-seller="{{ $product->seller }}"
                    data-variant="{{ trim(($product->variant_option ? $product->variant_option.': ' : '').($product->variant_value ?? '')) }}"
                    data-sale-price="{{ $product->sale_price }}"
                    data-image="{{ $product->primary_image ? Storage::disk('public')->url($product->primary_image) : '' }}"
                    data-variants="{{ json_encode($product->variants ?? [], JSON_HEX_APOS | JSON_HEX_QUOT) }}"
                    @selected((string) old('product_id', $selectedProductId) === (string) $product->id)>
                    {{ $product->name }}{{ $product->sku ? ' - '.$product->sku : '' }}
                  </option>
                @endforeach
              </select>

              @if ($products->isEmpty())
                <p class="mt-3 rounded-lg bg-amber-50 p-3 text-sm text-amber-800">Add a product to your catalog before adding stock.</p>
              @endif

              <div data-variant-stock-picker hidden class="mt-4">
                <label for="stock-variant" class="mb-2 block text-sm font-medium text-light-primary-text">Active variation <span class="text-error">*</span></label>
                <select id="stock-variant" name="variant_index" data-stock-variant disabled class="block h-12 w-full rounded-xl border border-gray-500/20 bg-white px-4 text-sm text-light-primary-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary"></select>
                @error('variant_index')<p class="mt-2 text-sm text-error">{{ $message }}</p>@enderror
              </div>

              <div data-selected-product-card hidden class="mt-5 overflow-hidden rounded-xl border border-gray-500/20 bg-gray-50">
                <div class="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:p-5">
                  <img data-product-image alt="" class="hidden size-20 shrink-0 rounded-lg border border-gray-200 bg-white object-cover">
                  <div data-product-image-placeholder class="flex size-20 shrink-0 items-center justify-center rounded-lg border border-gray-200 bg-white text-light-secondary-text">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="size-7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="m3 16 5-5 4 4 3-3 6 6M5 20h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2ZM8 8h.01"/></svg>
                  </div>
                  <div class="min-w-0 flex-1">
                    <div class="flex flex-wrap items-center gap-x-3 gap-y-1">
                      <h3 data-product-name class="text-base font-bold text-light-primary-text"></h3>
                      <span data-product-code class="rounded-md bg-white px-2 py-1 font-mono text-xs text-light-secondary-text"></span>
                    </div>
                    <dl class="mt-3 grid grid-cols-2 gap-x-5 gap-y-3 text-xs sm:grid-cols-3 lg:grid-cols-5">
                      <div><dt class="text-light-secondary-text">SKU</dt><dd data-product-sku class="mt-0.5 break-words font-semibold text-light-primary-text"></dd></div>
                      <div><dt class="text-light-secondary-text">Category</dt><dd data-product-category class="mt-0.5 break-words font-semibold text-light-primary-text"></dd></div>
                      <div><dt class="text-light-secondary-text">Product type</dt><dd data-product-type class="mt-0.5 capitalize font-semibold text-light-primary-text"></dd></div>
                      <div><dt class="text-light-secondary-text">Brand</dt><dd data-product-brand class="mt-0.5 break-words font-semibold text-light-primary-text"></dd></div>
                      <div><dt class="text-light-secondary-text">Variant</dt><dd data-product-variant class="mt-0.5 break-words font-semibold text-light-primary-text"></dd></div>
                      <div><dt class="text-light-secondary-text">Seller</dt><dd data-product-seller class="mt-0.5 break-words font-semibold text-light-primary-text"></dd></div>
                      <div><dt class="text-light-secondary-text">Sale price</dt><dd class="mt-0.5 font-semibold text-light-primary-text">INR <span data-product-sale-price></span></dd></div>
                      <div><dt class="text-light-secondary-text">Stock tracking</dt><dd data-product-stock-tracking class="mt-0.5 font-semibold text-light-primary-text"></dd></div>
                    </dl>
                  </div>
                </div>
              </div>
            </section>

            <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="add-stock-heading">
              <div class="mb-5">
                <h2 id="add-stock-heading" class="text-lg font-bold text-light-primary-text">Stock quantity</h2>
                <p class="mt-1 text-sm text-light-secondary-text">The quantity entered will be added to the existing product stock.</p>
              </div>
              <div class="grid grid-cols-1 gap-4 sm:grid-cols-3 sm:gap-5">
                <div class="rounded-xl border border-gray-500/20 bg-gray-50 p-4">
                  <p class="text-xs font-medium text-light-secondary-text">Current stock</p>
                  <p class="mt-2 text-2xl font-bold text-light-primary-text"><span data-current-stock>—</span> <span class="text-sm font-medium text-light-secondary-text">units</span></p>
                </div>
                <div>
                  <label for="quantity" class="mb-2 block text-sm font-medium text-light-primary-text">Quantity to add <span class="text-error">*</span></label>
                  <input id="quantity" name="quantity" type="number" min="1" step="1" max="4294967295" value="{{ old('quantity') }}" required placeholder="Enter quantity" @disabled($products->isEmpty()) class="block h-12 w-full rounded-xl border border-gray-500/20 px-4 text-sm text-light-primary-text placeholder:text-light-disabled-text focus:border-primary focus:outline-none focus:ring-1 focus:ring-primary disabled:cursor-not-allowed disabled:bg-gray-100">
                  <p data-stock-capacity-message class="mt-2 text-xs text-light-secondary-text" aria-live="polite"></p>
                </div>
                <div class="rounded-xl border border-primary/20 bg-primary-alpha-16 p-4">
                  <p class="text-xs font-medium text-primary-dark">Stock after adding</p>
                  <p class="mt-2 text-2xl font-bold text-primary-dark"><span data-resulting-stock>—</span> <span class="text-sm font-medium">units</span></p>
                </div>
              </div>
            </section>

            <div class="flex flex-wrap justify-end gap-3">
              <a href="{{ route('admin.products.stocks') }}" class="inline-flex h-10 items-center justify-center rounded-full border border-gray-300 px-5 text-sm font-semibold text-light-primary-text transition-colors hover:bg-gray-50">Cancel</a>
              <button type="submit" data-save-stock @disabled($products->isEmpty()) class="inline-flex h-10 items-center justify-center rounded-full bg-primary px-5 text-sm font-semibold text-white transition-colors hover:bg-primary-dark focus:outline-none focus:ring-2 focus:ring-primary focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-50">Save stock</button>
            </div>
          </form>
        </div>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
  <script src="{{ asset('js/add.js') }}?v={{ file_exists(public_path('js/add.js')) ? filemtime(public_path('js/add.js')) : time() }}"></script>
</body>
</html>
