<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
    <title>All Categories | Vasuh Jewels</title>
</head>
<body class="min-h-screen bg-gray-50 p-4 antialiased">
    <main class="mx-auto mt-8 max-w-5xl rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-light-primary-text">Shop by category</h1>
            <a href="{{ route('customer.shop') }}" class="text-sm font-semibold text-primary">All products</a>
        </div>
        <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            @forelse ($categories as $category)
                <a href="{{ route('customer.shop', ['category' => $category->id]) }}" class="overflow-hidden rounded-xl border border-gray-200 hover:border-primary">
                    <img src="{{ $category->image ? Storage::disk('public')->url($category->image) : asset('frontend/images/category/view-all-categorie.webp') }}" alt="{{ $category->name }}" class="h-48 w-full object-cover">
                    <h2 class="p-4 font-semibold text-light-primary-text">{{ $category->name }}</h2>
                </a>
            @empty
                <p class="text-sm text-light-secondary-text">No categories with products are available yet.</p>
            @endforelse
        </div>
    </main>
</body>
</html>
