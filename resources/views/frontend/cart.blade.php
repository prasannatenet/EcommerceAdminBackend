<!doctype html>
<html lang="en"><head>@include('components.frontend.favicon')<meta charset="utf-8"><meta name="csrf-token" content="{{ csrf_token() }}"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>Cart | Vasuh Jewels</title></head>
<body class="min-h-screen bg-gray-50 p-4 antialiased">
<main class="mx-auto mt-8 max-w-3xl rounded-2xl bg-white p-6 shadow-sm">
    <div class="flex justify-between gap-4"><a href="{{ url('/') }}" class="text-sm font-semibold text-primary">Home</a>@auth('web')<a href="{{ route('customer.account') }}" class="text-sm font-semibold text-primary">My account</a>@else<a href="{{ route('customer.login') }}" data-open-auth class="text-sm font-semibold text-primary">My account</a>@endauth</div>
    <h1 class="mt-5 text-2xl font-bold text-light-primary-text">Your cart</h1>
    @if ($errors->any())<p class="mt-4 text-sm text-red-700" role="alert">{{ $errors->first() }}</p>@endif
    @if(session('success'))<p class="mt-4 rounded-xl bg-green-50 p-3 text-sm text-green-800">{{ session('success') }}</p>@endif
    @php($total = 0)
    <div class="mt-5 divide-y divide-gray-100">
        @forelse($cart as $productId => $quantity)
            @php($product = $products->get($productId))
            @if($product)
                @php($total += (float) $product->sale_price * $quantity)
                <div class="flex flex-wrap items-center justify-between gap-3 py-4"><div><a href="{{ route('customer.product', $product->publicSlug()) }}" class="font-semibold text-light-primary-text">{{ $product->name }}</a><p class="text-sm text-light-secondary-text">₹{{ number_format((float) $product->sale_price, 2) }} each</p></div><form method="POST" action="{{ route('customer.cart.update', $product) }}" class="flex items-center gap-2">@csrf @method('PUT')<label for="quantity-{{ $product->id }}" class="text-sm">Quantity</label><input id="quantity-{{ $product->id }}" type="number" name="quantity" min="0" max="999" value="{{ $quantity }}" class="h-10 w-20 rounded-xl border border-gray-300 px-3"><button class="text-sm font-semibold text-primary">Update</button></form></div>
            @endif
        @empty
            <p class="py-8 text-sm text-light-secondary-text">Your cart is empty.</p>
        @endforelse
    </div>
    <p class="mt-4 text-lg font-bold">Total ₹{{ number_format($total, 2) }}</p>
    @if($cart !== [])<div class="mt-5 flex gap-3"><form method="POST" action="{{ route('customer.cart.clear') }}">@csrf @method('DELETE')<button class="rounded-full border border-gray-300 px-5 py-2 text-sm font-semibold">Clear cart</button></form><a href="{{ route('customer.checkout.show') }}" class="rounded-full bg-primary px-5 py-2 text-sm font-semibold text-white">Checkout</a></div>@endif
</main>@include('components.frontend.auth-modal')</body></html>
