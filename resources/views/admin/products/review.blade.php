<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
<link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <style data-admin-page-style>
    .review-star::before{content:"\2605";color:#d1d5db;font-size:1rem}.review-star.is-filled::before{color:#f59e0b}
    .reviews-page-header{display:flex;align-items:center;justify-content:space-between;gap:1rem;margin-bottom:1.25rem}
    .reviews-kpi-grid{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:1rem;margin-bottom:1.25rem}
    .reviews-kpi-card{background:var(--color-white);border:1px solid rgba(145,158,171,.2);border-radius:1rem;padding:1.125rem 1.25rem;display:flex;align-items:center;gap:1rem}
    .reviews-kpi-icon{width:3rem;height:3rem;border-radius:.75rem;background:var(--color-primary-lighter);color:var(--color-primary-dark);display:flex;align-items:center;justify-content:center;flex-shrink:0}
    .reviews-kpi-value{font-size:1.5rem;font-weight:700;line-height:1.2;color:var(--color-light-primary-text)}
    .reviews-kpi-label{font-size:.8125rem;color:var(--color-light-secondary-text);margin-top:.125rem}
    .reviews-filter-card{background:var(--color-white);border:1px solid rgba(145,158,171,.2);border-radius:1rem;padding:1.25rem 1.5rem;margin-bottom:1.5rem}
    .reviews-field-label{display:block;font-size:.8125rem;font-weight:600;color:var(--color-light-primary-text);margin-bottom:.375rem}
    .reviews-field-control{width:100%;max-width:32rem;height:2.5rem;padding:0 .875rem;border-radius:.625rem;border:1px solid rgba(145,158,171,.2);background:var(--color-gray-100);font-size:.875rem;color:var(--color-light-primary-text)}
    .reviews-filter-actions{display:flex;gap:.625rem;margin-top:1rem}
    .reviews-btn-apply{display:inline-flex;align-items:center;justify-content:center;gap:.5rem;height:2.5rem;padding:0 1.125rem;border-radius:.625rem;border:0;background:var(--color-primary);color:var(--color-white);font-size:.875rem;font-weight:600;cursor:pointer}
    .reviews-btn-clear{display:inline-flex;align-items:center;justify-content:center;height:2.5rem;padding:0 1rem;border-radius:.625rem;border:1px solid rgba(145,158,171,.2);background:var(--color-gray-100);color:var(--color-light-primary-text);font-size:.875rem;font-weight:500}
    @media(max-width:768px){.reviews-kpi-grid{grid-template-columns:1fr}}
  </style>
  <title>Product Reviews | <x-admin.shop-name /></title>
</head>
<body class="dm_sans_efc253b3-module__w1i8Da__variable public_sans_97488c5b-module__BMdkga__variable urbanist_6ad93ace-module__UTwf1G__variable antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="products.review" />
    <div class="flex-1 min-w-0 flex flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300 admin-content-shell">
      <x-admin.header />
      <main class="flex-1 py-4 px-4 lg:p-6 xl:px-10 overflow-auto">
        <div class="reviews-page-header"><h1 class="text-xl sm:text-2xl font-bold text-light-primary-text">Product Reviews</h1><a href="{{ route('admin.dashboard') }}" class="text-sm font-medium text-light-secondary-text hover:text-primary transition-colors">Dashboard</a></div>
        <div class="reviews-kpi-grid" aria-label="Review summary">
          <div class="reviews-kpi-card"><div class="reviews-kpi-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5h18v14H3zM7 9h10M7 13h6"/></svg></div><div><div class="reviews-kpi-value">{{ number_format($productCount) }}</div><div class="reviews-kpi-label">Products</div></div></div>
          <div class="reviews-kpi-card"><div class="reviews-kpi-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="currentColor" class="size-6"><path d="m12 2.8 2.8 5.7 6.3.9-4.55 4.43 1.08 6.27L12 17.15l-5.63 2.95 1.08-6.27L2.9 9.4l6.3-.92L12 2.8Z"/></svg></div><div><div class="reviews-kpi-value">{{ $averageRating ? number_format((float) $averageRating, 1) : '0'}}</div><div class="reviews-kpi-label">Average Rating</div></div></div>
          <div class="reviews-kpi-card"><div class="reviews-kpi-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227L12 21l2.755-4.133a48 48 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48 48 0 0 0 12 3c-2.4 0-4.7.2-7 .5C3.4 3.8 2.3 5.1 2.3 6.7v6Z"/></svg></div><div><div class="reviews-kpi-value">{{ number_format($reviewCount) }}</div><div class="reviews-kpi-label">Total Reviews</div></div></div>
        </div>
        <section class="reviews-filter-card" aria-label="Review filters">
          <div class="mb-4 text-base font-bold text-light-primary-text">Filters</div>
          <form method="GET" action="{{ route('admin.products.review') }}">
            <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-5">
              <div><label for="review-search" class="reviews-field-label">Search</label><input id="review-search" name="search" value="{{ $search }}" type="search" class="reviews-field-control" placeholder="Search product name"></div>
              <div><label for="review-rating" class="reviews-field-label">Rating</label><select id="review-rating" name="rating" class="reviews-field-control"><option value="">All ratings</option>@foreach ([5, 4, 3, 2, 1] as $starRating)<option value="{{ $starRating }}" @selected((string) $rating === (string) $starRating)>{{ $starRating }} {{ $starRating === 1 ? 'Star' : 'Stars' }}</option>@endforeach</select></div>
              <div><label for="review-product" class="reviews-field-label">Product</label><select id="review-product" name="product" class="reviews-field-control"><option value="">All products</option>@foreach ($availableProducts as $availableProduct)<option value="{{ $availableProduct->id }}" @selected((string) $productId === (string) $availableProduct->id)>{{ $availableProduct->name }}</option>@endforeach</select></div>
              <div><label for="review-date-from" class="reviews-field-label">Date from</label><input id="review-date-from" name="dateFrom" value="{{ $dateFrom }}" type="date" class="reviews-field-control"></div>
              <div><label for="review-date-to" class="reviews-field-label">Date to</label><input id="review-date-to" name="dateTo" value="{{ $dateTo }}" type="date" class="reviews-field-control"></div>
            </div>
            <div class="reviews-filter-actions"><button type="submit" class="reviews-btn-apply"><svg viewBox="0 0 16 16" fill="currentColor" class="size-4" aria-hidden="true"><path fill-rule="evenodd" d="M7.333.583a6.75 6.75 0 1 0 4.213 12.022l2.59 2.592a.75.75 0 0 0 1.062-1.06l-2.591-2.592A6.75 6.75 0 0 0 7.334.583zm0 1.5a5.25 5.25 0 1 1 0 10.5 5.25 5.25 0 0 1-5.25-5.25 5.25 5.25 0 0 1 5.25-5.25" clip-rule="evenodd"/></svg><span>Apply Filters</span></button><a href="{{ route('admin.products.review') }}" class="reviews-btn-clear">Clear</a></div>
          </form>
        </section>
        <div class="bg-white rounded-2xl w-full border border-gray-500/20 overflow-hidden"><div class="relative w-full overflow-auto"><table class="w-full caption-bottom text-sm"><thead><tr class="bg-gray-100 border-y border-gray-500/20 text-left text-light-primary-text"><th class="h-12 px-5 font-semibold whitespace-nowrap">Product ID</th><th class="h-12 px-3 font-semibold">Product Name</th><th class="h-12 px-3 font-semibold whitespace-nowrap">Rating</th><th class="h-12 px-3 font-semibold whitespace-nowrap">Last Review Date</th><th class="h-12 px-5 font-semibold text-center">Action</th></tr></thead><tbody>
          @forelse ($products as $product)
            <tr class="border-b border-gray-500/20 last:border-0 hover:bg-gray-50/50"><td class="px-5 py-3.5 font-mono text-xs text-light-secondary-text whitespace-nowrap">{{ sprintf('PRD-%06d', $product->id) }}</td><td class="px-3 py-3.5 font-semibold text-light-primary-text">{{ $product->name }}<span class="block text-xs font-normal text-light-secondary-text">{{ $product->reviews_count }} {{ \Illuminate\Support\Str::plural('review', $product->reviews_count) }}</span></td><td class="px-3 py-3.5 whitespace-nowrap"><span class="text-amber-500" aria-label="{{ number_format((float) $product->reviews_avg_rating, 1) }} out of 5 stars">@for ($star = 1; $star <= 5; $star++)<span class="review-star @if ($star <= round((float) $product->reviews_avg_rating)) is-filled @endif" aria-hidden="true"></span>@endfor</span><span class="ml-1 text-light-secondary-text">{{ $product->reviews_count ? number_format((float) $product->reviews_avg_rating, 1) : '0' }}</span></td><td class="px-3 py-3.5 text-light-secondary-text whitespace-nowrap">{{ $product->last_review_at ? \Illuminate\Support\Carbon::parse($product->last_review_at)->format('d M Y') : '-' }}</td><td class="px-5 py-3.5 text-center"><a href="{{ route('admin.products.reviews', $product) }}" aria-label="View reviews for {{ $product->name }}" title="View reviews" class="inline-flex size-9 items-center justify-center rounded-full text-primary hover:bg-green-50 focus:outline-none focus:ring-2 focus:ring-primary"><svg viewBox="0 0 24 24" fill="none" class="size-5" aria-hidden="true"><path d="M2 12s3.6-6 10-6 10 6 10 6-3.6 6-10 6S2 12 2 12Z" stroke="currentColor" stroke-width="1.7"/><circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7"/></svg></a></td></tr>
          @empty
            <tr><td colspan="5" class="px-5 py-12 text-center text-light-secondary-text">No products found.</td></tr>
          @endforelse
        </tbody></table></div><div class="p-4">{{ $products->links('admin.pagination') }}</div></div>
      </main>
    </div>
  </div>
    <script src="{{ asset('js/app.js') }}"></script>
      <script src="{{ asset('js/review.js') }}"></script>
</body>
</html>

