<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><x-admin.shop-name /></title><link rel="stylesheet" href="{{ asset('frontend/css/home.css') }}"></head>
<body>
  <header class="site-header"><a class="brand" href="{{ route('home') }}"><x-admin.shop-name /></a><nav aria-label="Main navigation"><a href="{{ route('customer.shop') }}">Shop</a><a href="{{ route('customer.cart') }}">Cart</a><a href="{{ route('customer.account') }}">Account</a></nav></header>
  <main>
    @if ($sliders->isNotEmpty())
      <section class="home-slider" data-home-slider aria-label="Featured promotions">
        @foreach ($sliders as $slider)
          <article class="home-slide" data-home-slide @if (! $loop->first) hidden @endif>
            @if ($slider->image_link)<a href="{{ $slider->image_link }}" class="home-slide-image-link" aria-label="{{ $slider->slider_name }}">@endif
              <picture><source media="(max-width: 640px)" srcset="{{ Storage::disk('public')->url($slider->mobile_image) }}"><img src="{{ Storage::disk('public')->url($slider->desktop_image) }}" alt="{{ $slider->slider_name }}" @if ($loop->first) fetchpriority="high" @else loading="lazy" @endif></picture>
            @if ($slider->image_link)</a>@endif
            @if ($slider->title || $slider->subtitle || $slider->description || $slider->button_1 || $slider->button_2)
              <div class="home-slide-shade"></div>
              <div class="home-slide-content">
                @if ($slider->subtitle)<p class="home-slide-subtitle">{{ $slider->subtitle }}</p>@endif
                @if ($slider->title)<h1>{{ $slider->title }}</h1>@endif
                @if ($slider->description)<p class="home-slide-description">{{ $slider->description }}</p>@endif
                <div class="home-slide-actions">@if ($slider->button_1 && $slider->button_1_link)<a class="primary-button" href="{{ $slider->button_1_link }}">{{ $slider->button_1 }}</a>@endif @if ($slider->button_2 && $slider->button_2_link)<a class="secondary-button" href="{{ $slider->button_2_link }}">{{ $slider->button_2 }}</a>@endif</div>
              </div>
            @endif
          </article>
        @endforeach
        @if ($sliders->count() > 1)
          <div class="home-slider-controls"><button type="button" data-slide-previous aria-label="Previous slide">&#8249;</button><span data-slide-counter aria-live="polite">1 / {{ $sliders->count() }}</span><button type="button" data-slide-next aria-label="Next slide">&#8250;</button></div>
        @endif
      </section>
    @else
      <section class="home-empty"><h1>Discover our collection</h1><p>Explore the latest products in our shop.</p><a class="primary-button" href="{{ route('customer.shop') }}">Shop now</a></section>
    @endif
    <section class="home-next"><h2>Shop our products</h2><a href="{{ route('customer.shop') }}">Browse the collection &rarr;</a></section>
  </main>
  <script src="{{ asset('frontend/js/home-slider.js') }}" defer></script>
</body></html>
