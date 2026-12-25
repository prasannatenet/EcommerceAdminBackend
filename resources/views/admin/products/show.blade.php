<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
  <title>{{ $product->name }} | <x-admin.shop-name /></title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="products" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <a href="{{ route('admin.products.index') }}" class="mb-5 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline">&larr; Back to products</a>

        <section class="rounded-2xl bg-white p-4 sm:p-6">
          <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
            <div>
              <p class="mb-1 font-mono text-sm text-light-secondary-text">{{ sprintf('PRD-%06d', $product->id) }}</p>
              <h1 class="text-2xl font-bold text-light-primary-text">{{ $product->name }}</h1>
            </div>
            <a href="{{ route('admin.products.edit', $product) }}" class="inline-flex h-9 items-center gap-2 rounded-full bg-primary px-4 text-sm font-semibold text-white hover:bg-primary-dark">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
              Edit product
            </a>
          </div>

          <div class="grid gap-6 lg:grid-cols-2">
            <div class="min-w-0 rounded-xl border border-gray-200 bg-gray-50 p-4">
              @if ($product->primary_image)
                <div class="flex min-h-64 items-center justify-center rounded-lg bg-white p-4">
                  <img src="{{ Storage::disk('public')->url($product->primary_image) }}" alt="{{ $product->name }}" class="max-h-60 max-w-[280px] w-full object-contain">
                </div>
              @else
                <div class="flex min-h-64 items-center justify-center rounded-lg bg-gray-100 text-sm font-medium text-light-secondary-text">No product image available</div>
              @endif

              @if ($product->additional_images)
                <div class="mt-4 flex flex-wrap gap-3">
                  @foreach ($product->additional_images as $imagePath)
                    <img src="{{ Storage::disk('public')->url($imagePath) }}" alt="{{ $product->name }} additional image" class="size-20 rounded-lg border border-gray-200 object-cover" loading="lazy">
                  @endforeach
                </div>
              @endif
            </div>

            <div class="space-y-4">
              <div class="rounded-xl border border-gray-200 p-4">
                <div class="mb-4 flex items-center justify-between gap-3">
                  <h2 class="text-lg font-bold text-light-primary-text">Product information</h2>
                  <span class="rounded-full px-3 py-1 text-xs font-semibold {{ $product->status === 'published' ? 'bg-primary-alpha-16 text-primary-dark' : ($product->status === 'draft' ? 'bg-warning-alpha-16 text-warning-dark' : 'bg-info-lighter text-info-dark') }}">{{ ucfirst($product->status) }}</span>
                </div>
                <dl class="grid grid-cols-2 gap-x-4 gap-y-4 text-sm">
                  <div><dt class="text-light-secondary-text">Title Name</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->title_name ?: '—' }}</dd></div>
                  <div><dt class="text-light-secondary-text">SKU</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->sku ?: '—' }}</dd></div>
                  <div><dt class="text-light-secondary-text">Category</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->category ?: '—' }}</dd></div>
                  <div><dt class="text-light-secondary-text">Brand</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->brand ?: '—' }}</dd></div>
                  <div><dt class="text-light-secondary-text">Seller</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->seller ?: '—' }}</dd></div>
                  <div><dt class="text-light-secondary-text">Regular price</dt><dd class="mt-1 font-semibold text-light-primary-text">INR {{ number_format((float) $product->regular_price, 2) }}</dd></div>
                  <div><dt class="text-light-secondary-text">Sale price</dt><dd class="mt-1 font-semibold text-primary">INR {{ number_format((float) $product->sale_price, 2) }}</dd></div>
                  <div><dt class="text-light-secondary-text">Stock</dt><dd class="mt-1 font-semibold text-light-primary-text">{{ $product->manage_stock ? $product->stock_quantity : 'Not tracked' }}</dd></div>
                  <div><dt class="text-light-secondary-text">Product type</dt><dd class="mt-1 font-semibold capitalize text-light-primary-text">{{ str_replace('_', ' ', $product->product_type) }}</dd></div>
                </dl>
              </div>

              @if ($product->short_description || $product->description)
                <div class="rounded-xl border border-gray-200 p-4">
                  <h2 class="mb-3 text-lg font-bold text-light-primary-text">Description</h2>
                  @if ($product->short_description)<p class="mb-3 text-sm font-medium text-light-primary-text">{{ $product->short_description }}</p>@endif
                  @if ($product->description)<div class="product-description text-sm leading-6 text-light-secondary-text">{!! \App\Support\ProductDescriptionHtml::clean($product->description) !!}</div>@endif
                </div>
              @endif

              @if ($product->tags)
                <div class="rounded-xl border border-gray-200 p-4">
                  <h2 class="mb-3 text-lg font-bold text-light-primary-text">Tags</h2>
                  <div class="flex flex-wrap gap-2">
                    @foreach ($product->tags as $tag)
                      <span class="rounded-full bg-gray-100 px-3 py-1 text-xs font-medium text-light-secondary-text">{{ $tag }}</span>
                    @endforeach
                  </div>
                </div>
              @endif
            </div>
          </div>
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
