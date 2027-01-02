<!doctype html>
<html lang="en">
  <meta http-equiv="content-type" content="text/html;charset=utf-8" />
  <head>
    <meta charset="utf-8" />
    <meta name="csrf-token" content="{{ csrf_token() }}" />
    <meta name="admin-logout-url" content="{{ route('admin.logout') }}" />

    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}" />
    <title>Products | <x-admin.shop-name /> - Admin Dashboard</title>
    <meta name="description" content="Manage your product catalog." />
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="38x38" type="image/x-icon" />
  </head>
  <body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
    <div class="xl:flex min-h-screen">
      <x-admin.sidebar active="products" />
      <div class="flex-1 min-w-0 flex flex-col   transition-[margin] duration-300 admin-content-shell">
        <x-admin.header />
        <span hidden="" style="
            position: fixed;
            top: 1px;
            left: 1px;
            width: 1px;
            height: 0;
            padding: 0;
            margin: -1px;
            overflow: hidden;
            clip: rect(0, 0, 0, 0);
            white-space: nowrap;
            border-width: 0;
            display: none;
          "></span>
      <main class="flex-1 overflow-auto bg-gray-50 px-4 py-4 lg:p-6 xl:px-10">
          <div class="w-full overflow-hidden rounded-2xl border border-gray-500/20 bg-white">
            <div class="p-4 sm:p-6 pb-4">
              <div class="flex items-center justify-between gap-4 mb-4 sm:mb-6">
                <h3 class="text-xl font-bold text-light-primary-text leading-7">
                  Product List
                </h3>
                <a class="rounded-full inline-flex items-center justify-center cursor-pointer font-bold transition-colors focus:outline-none disabled:cursor-not-allowed bg-primary text-white hover:bg-primary-dark disabled:bg-[rgba(145,158,171,0.24)] disabled:text-[rgba(145,158,171,0.80)] disabled:opacity-100 px-4 py-1 h-9 text-sm leading-6" href="{{ route('admin.products.create') }}" data-product-create-link>Create Product</a>
              </div>
              <div class="flex flex-col lg:flex-row justify-between gap-4 lg:items-center">
                <div class="relative sm:w-[300px] w-full">
                  <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 16 16" class="absolute size-4 text-light-primary-text left-3 top-1/2 -translate-y-1/2 z-10 pointer-events-none">
                    <g clip-path="url(#search_svg__a)">
                      <path fill="currentColor" fill-rule="evenodd" d="M7.333.583a6.75 6.75 0 1 0 4.213 12.022l2.59 2.592a.75.75 0 0 0 1.062-1.06l-2.591-2.592A6.75 6.75 0 0 0 7.334.583zm0 1.5a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1 0-10.5" clip-rule="evenodd"></path>
                    </g>
                    <defs>
                      <clipPath id="search_svg__a">
                        <path fill="currentColor" d="M0 0h16v16H0z"></path>
                      </clipPath>
                    </defs>
                  </svg>
                  <div class="relative" data-headlessui-state="">
                    <input class="pl-9 w-full pr-3.5 ring h-9 ring-gray-500/20 py-2 bg-gray-100 border-none rounded-full text-sm focus:outline-none focus:ring-primary transition-all font-normal text-light-primary-text placeholder:text-light-secondary-text" placeholder="Search..." id="headlessui-combobox-input-_R_6solfivabrb_" role="combobox" type="text" aria-expanded="false" aria-autocomplete="list" data-headlessui-state="" />
                  </div>
                </div>
                <div class="flex items-center gap-3 flex-wrap">
                  <div class="min-w-[140px]">
                    <div class="relative w-full">
                      <div class="relative w-full" data-headlessui-state="">
                        <button class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none" id="headlessui-listbox-button-_R_6r8lfivabrb_" type="button" aria-haspopup="listbox" aria-expanded="false" data-headlessui-state="">
                          <span class="block truncate text-light-secondary-text">Category</span><span class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                              <path fill="currentColor" fill-rule="evenodd" d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z" clip-rule="evenodd"></path>
                            </svg></span>
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="min-w-[140px]">
                    <div class="relative w-full">
                      <div class="relative w-full" data-headlessui-state="">
                        <button class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none" id="headlessui-listbox-button-_R_6t8lfivabrb_" type="button" aria-haspopup="listbox" aria-expanded="false" data-headlessui-state="">
                          <span class="block truncate text-light-secondary-text">Seller</span><span class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                              <path fill="currentColor" fill-rule="evenodd" d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z" clip-rule="evenodd"></path>
                            </svg></span>
                        </button>
                      </div>
                    </div>
                  </div>
                  <div class="min-w-[140px]">
                    <div class="relative w-full">
                      <div class="relative w-full" data-headlessui-state="">
                        <button class="relative h-9 ring inline-flex text-sm items-center justify-between ring-[rgba(145,158,171,0.20)] w-full cursor-default rounded-full bg-gray-200 px-3 py-2 text-left focus:outline-none" id="headlessui-listbox-button-_R_6v8lfivabrb_" type="button" aria-haspopup="listbox" aria-expanded="false" data-headlessui-state="">
                          <span class="block truncate text-light-secondary-text">Status</span><span class="pointer-events-none flex items-center pl-2"><svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 20 20" class="h-5 w-5 transition-transform">
                              <path fill="currentColor" fill-rule="evenodd" d="M14.47 6.97a.75.75 0 1 1 1.06 1.06l-4.293 4.293c-.151.152-.318.32-.476.44a1.3 1.3 0 0 1-.64.273l-.121.007a1.23 1.23 0 0 1-.76-.28c-.16-.12-.326-.288-.477-.44L4.47 8.03a.75.75 0 1 1 1.06-1.06l4.293 4.293.177.174.177-.174z" clip-rule="evenodd"></path>
                            </svg></span>
                        </button>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>
            <div class="relative w-full overflow-auto">
              <table class="w-full caption-bottom text-sm" data-category-options='@json($categories->map(fn ($category) => ["id" => $category->id, "name" => $category->name])->values())' data-brand-options='@json($brands)' data-tag-options='@json($tags)'>
                <thead class="[&amp;_tr]:border-b">
                  <tr class="transition-colors data-[state=selected]:bg-muted bg-gray-100 hover:bg-gray-100 border-y border-gray-500/20">
                    <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0 w-[50px] pl-6">
                      <label class="relative inline-flex items-center cursor-pointer"><input type="checkbox" class="peer sr-only" />
                        <div class="h-5 w-5 rounded border-2 border-gray-500 bg-transparent transition-all flex items-center justify-center peer-focus-visible:ring-2 peer-focus-visible:ring-primary peer-focus-visible:ring-offset-2 peer-disabled:cursor-not-allowed peer-disabled:opacity-50 peer-checked:bg-primary peer-checked:border-primary peer-checked:text-white peer-checked:[&amp;_svg]:opacity-100">
                          <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="lucide lucide-check h-3.5 w-3.5 opacity-0 transition-opacity" aria-hidden="true">
                            <path d="M20 6 9 17l-5-5"></path>
                          </svg>
                        </div>
                      </label>
                    </th>
                    <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      ID
                    </th>
                    <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Product
                    </th>
                    <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Category
                    </th>
                    <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Price
                    </th>
                    <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Seller
                    </th>
                    <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 text-left align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0">
                      Status
                    </th>
                    <th class="h-12 p-3 first:pl-5 whitespace-nowrap last:pr-5 align-middle text-light-primary-text text-sm font-semibold [&amp;:has([role=checkbox])]:pr-0 text-left pr-6">
                      Action
                    </th>
                  </tr>
                </thead>
                <tbody class="[&amp;_tr:last-child]:border-0" data-total-count="{{ $products->total() }}">
@forelse ($products as $product)
<tr class="transition-colors border-b last:border-0 border-gray-500/20 hover:bg-gray-50/50" data-product-name="{{ $product->name }}" data-product-sku="{{ $product->sku }}" data-product-type="{{ $product->product_type }}" data-product-category-id="{{ $product->categoryRecord?->id }}" data-product-category="{{ $product->categoryRecord?->name ?? $product->category }}" data-product-brand="{{ $product->brand }}" data-product-tags="{{ implode(' ', $product->tags ?? []) }}" data-product-stock="{{ $product->manage_stock ? $product->stock_quantity : '-' }}">
<td class="px-3 py-3.5 pl-6"><input type="checkbox" aria-label="Select {{ $product->name }}"></td>
<td class="px-3 py-3.5 font-mono text-xs text-light-secondary-text">{{ sprintf('PRD-%06d', $product->id) }}</td>
<td class="px-3 py-3.5"><div class="flex min-w-0 items-center gap-3">@if ($product->primary_image)<img class="product-table-thumbnail" src="{{ Storage::disk('public')->url($product->primary_image) }}" alt="{{ $product->name }}" loading="lazy">@else<div class="product-table-thumbnail flex items-center justify-center bg-gray-100 text-xs font-semibold text-gray-400" aria-label="No product image">No image</div>@endif<span class="truncate text-sm font-medium text-light-primary-text">{{ $product->name }}</span></div></td>
<td class="px-3 py-3.5 text-light-secondary-text">{{ $product->categoryRecord?->name ?? $product->category ?? '-' }}</td>
<td class="px-3 py-3.5 font-semibold text-sm text-primary">&#8377;{{ number_format((float) (in_array($product->discount_type, ['percentage', 'fixed'], true) && $product->sale_price !== null && (float) $product->sale_price < (float) $product->regular_price ? $product->sale_price : $product->regular_price), 2) }}</td>
<td class="px-3 py-3.5 text-light-secondary-text">{{ $product->seller ?: '-' }}</td>
<td class="px-3 py-3.5"><form method="POST" action="{{ route('admin.products.status', $product) }}" data-product-status-form>@csrf @method('PATCH')<label class="sr-only" for="product-status-{{ $product->id }}">Change status for {{ $product->name }}</label><select id="product-status-{{ $product->id }}" name="status" class="rounded-full border-0 px-2.5 py-1 text-xs font-semibold focus:outline-none focus:ring-2 focus:ring-primary {{ $product->status === 'published' ? 'bg-primary-alpha-16 text-primary-dark' : ($product->status === 'draft' ? 'bg-warning-alpha-16 text-warning-dark' : 'bg-info-lighter text-info-dark') }}">@foreach (['published' => 'Published', 'draft' => 'Draft', 'pending' => 'Pending'] as $statusValue => $statusLabel)<option value="{{ $statusValue }}" @selected($product->status === $statusValue)>{{ $statusLabel }}</option>@endforeach</select></form></td>
<td class="px-3 py-3.5 pr-6"><div class="flex items-center justify-end gap-1"><a class="inline-flex size-9 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" href="{{ route('admin.products.show', $product) }}" aria-label="View details for {{ $product->name }}" title="View details"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M2.5 12s3.4-6 9.5-6 9.5 6 9.5 6-3.4 6-9.5 6-9.5-6-9.5-6Z"/><circle cx="12" cy="12" r="2.5"/></svg></a><a class="inline-flex size-9 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-gray-100 hover:text-primary" href="{{ route('admin.products.edit', $product) }}" aria-label="Edit {{ $product->name }}" title="Edit"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg></a><form method="POST" action="{{ route('admin.products.destroy', $product) }}" data-product-delete-form>@csrf @method('DELETE')<button type="submit" class="inline-flex size-9 items-center justify-center rounded-lg text-light-primary-text transition-colors hover:bg-red-50 hover:text-error" aria-label="Delete {{ $product->name }}" title="Delete"><svg class="size-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M3 6h18"/><path d="M8 6V4h8v2m3 0-1 14H6L5 6"/><path d="M10 11v5m4-5v5"/></svg></button></form></div></td>
</tr>
@empty
<tr><td colspan="8" class="px-4 py-10 text-center text-sm text-light-secondary-text" style="padding: 15px">No products match the current search or filters.</td></tr>
@endforelse
</tbody>
              </table>
            </div>
            <div class="border-t border-gray-500/20 p-4 sm:p-6">{{ $products->links('admin.pagination') }}</div>
          </div>
        </main>
      </div>
    </div>
    <section aria-label="Notifications alt+T" tabindex="-1" aria-live="polite" aria-relevant="additions text" aria-atomic="false"></section>
    <script src="{{ asset('js/app.js') }}"></script>
    <script src="{{ asset('js/products.js') }}?v={{ file_exists(public_path('js/products.js')) ? filemtime(public_path('js/products.js')) : time() }}"></script>
      <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>



