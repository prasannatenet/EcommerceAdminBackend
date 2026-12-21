<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <meta name="admin-logout-url" content="{{ route('admin.logout') }}">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="{{ asset('css/styles.css') }}?v={{ file_exists(public_path('css/styles.css')) ? filemtime(public_path('css/styles.css')) : time() }}">
  <title>{{ $product->name }} Reviews | Sellzy Admin</title>
</head>
<body class="antialiased">
  <div class="xl:flex min-h-screen">
    <x-admin.sidebar active="products.review" />
    <div class="admin-content-shell flex min-w-0 flex-1 flex-col bg-[rgba(0,171,85,0.08)] transition-[margin] duration-300">
      <x-admin.header />
      <main class="flex-1 overflow-auto px-4 py-4 lg:p-6 xl:px-10">
        <div class="mb-5 flex flex-wrap items-center justify-between gap-3">
          <div>
            <a href="{{ route('admin.products.review') }}" class="mb-2 inline-flex items-center gap-2 text-sm font-semibold text-primary hover:underline">
              <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="m15 18-6-6 6-6"/><path d="M9 12h12"/></svg>
              Back to product reviews
            </a>
            <p class="font-mono text-xs text-light-secondary-text">{{ sprintf('PRD-%06d', $product->id) }}</p>
            <h1 class="mt-1 text-xl font-bold text-light-primary-text sm:text-2xl">{{ $product->name }}</h1>
          </div>
          <div class="rounded-xl border border-gray-500/20 bg-white px-4 py-3 text-center">
            <div class="text-xl font-bold text-light-primary-text">{{ number_format($reviews->total()) }}</div>
            <div class="text-xs text-light-secondary-text">{{ \Illuminate\Support\Str::plural('review', $reviews->total()) }}</div>
          </div>
        </div>

        <section class="rounded-2xl border border-gray-500/20 bg-white p-4 sm:p-6" aria-labelledby="reviews-heading">
          <div class="mb-5 flex flex-wrap items-center justify-between gap-3 border-b border-gray-500/20 pb-4">
            <div>
              <h2 id="reviews-heading" class="text-lg font-bold text-light-primary-text">Customer reviews</h2>
              <p class="mt-1 text-sm text-light-secondary-text">Ratings and feedback for this product</p>
            </div>
            <span class="rounded-full bg-primary-alpha-16 px-3 py-1 text-xs font-semibold text-primary-dark">{{ number_format($reviews->total()) }} total</span>
          </div>

          <div class="divide-y divide-gray-200">
            @forelse ($reviews as $review)
              <article class="py-5 first:pt-0 last:pb-0">
                <div class="flex flex-wrap items-start justify-between gap-3">
                  <div class="flex min-w-0 items-center gap-3">
                    <div class="flex size-10 shrink-0 items-center justify-center rounded-full bg-primary-alpha-16 text-sm font-bold text-primary-dark" aria-hidden="true">{{ mb_strtoupper(mb_substr($review->user?->name ?? 'D', 0, 1)) }}</div>
                    <div class="min-w-0">
                      <h3 class="truncate text-sm font-semibold text-light-primary-text">{{ $review->user?->name ?? 'Deleted customer' }}</h3>
                      <p class="mt-1 text-xs text-light-secondary-text">{{ $review->created_at->format('d M Y, h:i A') }}</p>
                    </div>
                  </div>
                  <div class="inline-flex items-center gap-2 rounded-full bg-amber-50 px-3 py-1.5" aria-label="{{ $review->rating }} out of 5 stars">
                    <span class="inline-flex gap-0.5" aria-hidden="true">
                      @for ($star = 1; $star <= 5; $star++)
                        <svg viewBox="0 0 24 24" class="size-4 {{ $star <= $review->rating ? 'text-amber-500' : 'text-gray-300' }}" fill="currentColor"><path d="m12 2.8 2.8 5.7 6.3.9-4.55 4.43 1.08 6.27L12 17.15l-5.63 2.95 1.08-6.27L2.9 9.4l6.3-.92L12 2.8Z"/></svg>
                      @endfor
                    </span>
                    <span class="text-xs font-semibold text-light-primary-text">{{ $review->rating }}/5</span>
                  </div>
                </div>
                @if ($review->review)
                  <p class="mt-4 whitespace-pre-line text-sm leading-6 text-light-secondary-text">{{ $review->review }}</p>
                @else
                  <p class="mt-4 text-sm italic text-light-secondary-text">No written comment provided.</p>
                @endif
              </article>
            @empty
              <div class="py-12 text-center">
                <div class="mx-auto mb-3 flex size-12 items-center justify-center rounded-full bg-gray-100 text-light-secondary-text" aria-hidden="true">
                  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M7.5 8.25h9m-9 3H12m-9.75 1.51c0 1.6 1.123 2.994 2.707 3.227L12 21l2.755-4.133a48 48 0 0 0 3.423-.379c1.584-.233 2.707-1.626 2.707-3.228V6.741c0-1.602-1.123-2.995-2.707-3.228A48 48 0 0 0 12 3c-2.4 0-4.7.2-7 .5C3.4 3.8 2.3 5.1 2.3 6.7v6Z"/></svg>
                </div>
                <h3 class="font-semibold text-light-primary-text">No reviews yet</h3>
                <p class="mt-1 text-sm text-light-secondary-text">Customer reviews for this product will appear here.</p>
              </div>
            @endforelse
          </div>

          @if ($reviews->hasPages())
            <div class="mt-5 border-t border-gray-500/20 pt-4">{{ $reviews->links() }}</div>
          @endif
        </section>
      </main>
    </div>
  </div>
  <script src="{{ asset('js/app.js') }}"></script>
  <script src="{{ asset('js/admin-navigation.js') }}"></script>
</body>
</html>
