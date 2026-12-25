<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>My account | Sellzy</title></head>
<body class="min-h-screen bg-gray-50 p-4 antialiased">
    <main class="mx-auto mt-10 max-w-2xl rounded-2xl bg-white p-6 shadow-sm">
        <div class="flex items-start justify-between gap-4"><div><h1 class="text-2xl font-bold text-light-primary-text">My account</h1><p class="mt-1 text-sm text-light-secondary-text">Welcome, {{ $customer->name }}.</p></div><form method="POST" action="{{ route('customer.logout') }}">@csrf<button class="text-sm font-semibold text-primary">Sign out</button></form></div>
        <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2"><div><dt class="text-light-secondary-text">Email</dt><dd class="font-semibold">{{ $customer->email }}</dd></div><div><dt class="text-light-secondary-text">Mobile</dt><dd class="font-semibold">{{ $customer->phone ?: 'Not provided' }}</dd></div><div><dt class="text-light-secondary-text">Saved cart items</dt><dd class="font-semibold">{{ $cartItems }}</dd></div><div><dt class="text-light-secondary-text">Wishlist items</dt><dd class="font-semibold">{{ $wishlistItems }}</dd></div><div><dt class="text-light-secondary-text">Gehna Coins</dt><dd class="font-semibold text-primary">{{ number_format($customer->gehna_coins) }}</dd></div></dl>
        <div class="mt-6 flex gap-4 text-sm font-semibold text-primary"><a href="{{ route('customer.shop') }}">Shop products</a><a href="{{ route('customer.cart') }}">View cart</a><a href="{{ route('customer.wishlist') }}">View wishlist</a></div>
    </main>
</body></html>
