<!doctype html>
<html lang="en">
<head>
    @include('components.frontend.favicon')
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Shop by Category | Vasuh Jewels</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet" media="print" onload="this.media='all'">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css') }}?v={{ filemtime(public_path('frontend/css/style.min.css')) }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.min.css') }}">
    <style>
        .category-index { padding: 5rem 0 7rem; background: #faf8f5; }
        .category-index__intro { max-width: 72rem; margin: 0 auto 3.5rem; text-align: center; padding: 0 2rem; }
        .category-index__eyebrow { color: var(--color-primary, #67201b); font-size: 1.2rem; font-weight: 700; letter-spacing: .18em; }
        .category-index__intro h1 { margin: .8rem 0 1rem; color: var(--color-primary-dark, #67201b);  font-size: clamp(3.6rem, 6vw, 6.4rem); font-weight: 400; }
        .category-index__intro p { margin: 0; color: #6e625e; font-size: 1.5rem; line-height: 1.7; }
        .category-index__grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 2.2rem; }
        .category-index__card { position: relative; display: block; min-height: 36rem; overflow: hidden; border-radius: 1.4rem; background: #e9dfd9; color: #fff; isolation: isolate; }
        .category-index__card::after { position: absolute; z-index: -1; inset: 35% 0 0; background: linear-gradient(transparent, rgba(32, 16, 14, .75)); content: ''; }
        .category-index__card img { position: absolute; z-index: -2; inset: 0; width: 100%; height: 100%; object-fit: cover; transition: transform .55s ease; }
        .category-index__card:hover img { transform: scale(1.06); }
        .category-index__card-content { position: absolute; right: 2rem; bottom: 2rem; left: 2rem; display: flex; align-items: center; justify-content: space-between; gap: 1rem; }
        .category-index__card h2 { margin: 0; color: #fff; font-family: 'Viaoda Libre', serif; font-size: clamp(2.5rem, 3vw, 3.6rem); font-weight: 400; }
        .category-index__arrow { display: grid; width: 4.4rem; height: 4.4rem; flex: 0 0 auto; place-items: center; border: 1px solid rgba(255,255,255,.7); border-radius: 50%; transition: background .2s ease, color .2s ease; }
        .category-index__card:hover .category-index__arrow { background: #fff; color: var(--color-primary-dark, #67201b); }
        .category-index__empty { grid-column: 1 / -1; padding: 4rem 2rem; color: #6e625e; text-align: center; }
        @media (max-width: 900px) { .category-index__grid { grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 1.5rem; } .category-index__card { min-height: 30rem; } }
        @media (max-width: 600px) { .category-index { padding: 3.5rem 0 5rem; } .category-index__grid { grid-template-columns: 1fr 1fr; gap: 1rem; } .category-index__card { min-height: 23rem; border-radius: 1rem; } .category-index__card-content { right: 1.2rem; bottom: 1.2rem; left: 1.2rem; } .category-index__card h2 { font-size: 2.2rem; } .category-index__arrow { width: 3.4rem; height: 3.4rem; } }
    </style>
</head>
<body>
    @include('components.frontend.header')
    @include('components.frontend.mobile-search')

    <main>
        <section class="category-index">
            <div class="container">
                <div class="category-index__intro">
                    <span class="category-index__eyebrow">FIND YOUR PERFECT STYLE</span>
                    <h1>Shop by Category</h1>
                    <p>Explore thoughtfully curated collections and find the pieces that feel like you.</p>
                </div>
                <div class="category-index__grid">
                    @forelse ($categories as $category)
                        @php
                            $categoryKey = strtolower($category->slug ?: $category->name);
                            $fallbackImage = match (true) {
                                str_contains($categoryKey, 'earring') => 'earrings.webp',
                                str_contains($categoryKey, 'necklace'), str_contains($categoryKey, 'pendant') => 'necklaces.webp',
                                str_contains($categoryKey, 'bracelet'), str_contains($categoryKey, 'bangle') => 'bracelets.webp',
                                str_contains($categoryKey, 'ring') => 'rings.webp',
                                default => 'view-all-categorie.webp',
                            };
                            $imageUrl = $category->image
                                ? Storage::disk('public')->url($category->image)
                                : asset('frontend/images/category/' . $fallbackImage);
                        @endphp
                        <a href="{{ route('customer.category', ['category' => $category->slug ?: $category->id]) }}" class="category-index__card">
                            <img src="{{ $imageUrl }}" alt="{{ $category->name }} jewellery collection" loading="lazy" decoding="async" width="400" height="432">
                            <div class="category-index__card-content">
                                <h2>{{ $category->name }}</h2>
                                <span class="category-index__arrow"><span class="material-symbols-outlined" aria-hidden="true">arrow_forward</span></span>
                            </div>
                        </a>
                    @empty
                        <p class="category-index__empty">No categories are available yet.</p>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    @include('components.frontend.footer')
    <script src="{{ asset('frontend/js/header.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/mobile-menu.min.js') }}" defer></script>
    <script src="{{ asset('frontend/js/search-modal.min.js') }}" defer></script>
</body>
</html>
