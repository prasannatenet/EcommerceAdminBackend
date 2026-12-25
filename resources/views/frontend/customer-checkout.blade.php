<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><link rel="stylesheet" href="{{ asset('css/styles.css') }}"><title>Checkout | Sellzy</title></head>
<body class="min-h-screen bg-gray-50 p-4 antialiased">
<main class="mx-auto mt-8 max-w-3xl space-y-5">
    <div class="rounded-2xl bg-white p-6 shadow-sm"><a href="{{ route('customer.cart') }}" class="text-sm font-semibold text-primary">Back to cart</a><h1 class="mt-3 text-2xl font-bold text-light-primary-text">Checkout</h1></div>
    @if($errors->any())<div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-800" role="alert"><ul class="list-inside list-disc">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
    @php($total = 0)
    <section class="rounded-2xl bg-white p-6 shadow-sm"><h2 class="text-lg font-bold">Order summary</h2><div class="mt-3 divide-y divide-gray-100">
        @forelse($items as $item)
            @php($product = $products->get($item->product_id))
            @if($product)
                @php($total += (float) $product->sale_price * $item->quantity)
                <div class="flex justify-between gap-3 py-3 text-sm"><span>{{ $product->name }} × {{ $item->quantity }}</span><span>₹{{ number_format((float) $product->sale_price * $item->quantity, 2) }}</span></div>
            @endif
        @empty<p class="py-5 text-sm text-light-secondary-text">Your cart is empty.</p>@endforelse
    </div><p class="mt-3 text-right font-bold">Item subtotal ₹{{ number_format($total, 2) }}</p><p class="mt-1 text-right text-xs text-light-secondary-text">Offers, Gehna Coins, and shipping are applied when you place the order.</p></section>
    @if($items->isNotEmpty() && $providers->isNotEmpty())
    <form method="POST" action="{{ route('customer.checkout.place') }}" class="space-y-5 rounded-2xl bg-white p-6 shadow-sm">@csrf
        <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">
        <h2 class="text-lg font-bold">Delivery details</h2>
        <div class="grid gap-4 sm:grid-cols-2">
            <div><label for="checkout-phone" class="mb-1 block text-sm font-semibold">Phone</label><input id="checkout-phone" name="phone" type="tel" required maxlength="32" value="{{ old('phone', $user->phone) }}" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
            <div><label for="checkout-postal" class="mb-1 block text-sm font-semibold">Postal code</label><input id="checkout-postal" name="postal_code" required maxlength="20" value="{{ old('postal_code') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
            <div class="sm:col-span-2"><label for="checkout-line1" class="mb-1 block text-sm font-semibold">Address line 1</label><input id="checkout-line1" name="line1" required maxlength="255" value="{{ old('line1') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
            <div class="sm:col-span-2"><label for="checkout-line2" class="mb-1 block text-sm font-semibold">Address line 2 (optional)</label><input id="checkout-line2" name="line2" maxlength="255" value="{{ old('line2') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
            <div><label for="checkout-city" class="mb-1 block text-sm font-semibold">City</label><input id="checkout-city" name="city" required maxlength="120" value="{{ old('city') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
            <div><label for="checkout-state" class="mb-1 block text-sm font-semibold">State</label><input id="checkout-state" name="state" required maxlength="120" value="{{ old('state') }}" class="h-11 w-full rounded-xl border border-gray-300 px-3"></div>
        </div>
        <fieldset class="grid gap-4 sm:grid-cols-2"><legend class="mb-3 text-sm font-semibold">Billing address (leave blank to use delivery address)</legend>
            <label class="text-sm">Address line 1<input name="billing_line1" value="{{ old('billing_line1') }}" maxlength="255" class="mt-1 h-11 w-full rounded-xl border border-gray-300 px-3"></label>
            <label class="text-sm">Address line 2<input name="billing_line2" value="{{ old('billing_line2') }}" maxlength="255" class="mt-1 h-11 w-full rounded-xl border border-gray-300 px-3"></label>
            <label class="text-sm">City<input name="billing_city" value="{{ old('billing_city') }}" maxlength="120" class="mt-1 h-11 w-full rounded-xl border border-gray-300 px-3"></label>
            <label class="text-sm">State<input name="billing_state" value="{{ old('billing_state') }}" maxlength="120" class="mt-1 h-11 w-full rounded-xl border border-gray-300 px-3"></label>
            <label class="text-sm">Postal code<input name="billing_postal_code" value="{{ old('billing_postal_code') }}" maxlength="20" class="mt-1 h-11 w-full rounded-xl border border-gray-300 px-3"></label>
        </fieldset>
        <div class="grid gap-4 sm:grid-cols-2">
            <label class="text-sm font-semibold">Coupon code<input name="coupon_code" value="{{ old('coupon_code') }}" maxlength="255" class="mt-1 h-11 w-full rounded-xl border border-gray-300 px-3"></label>
            <label class="text-sm font-semibold">Gehna Coins to use ({{ (int) $user->gehna_coins }} available; 50 coins = ₹1)<input name="coins_to_redeem" type="number" min="0" max="{{ (int) $user->gehna_coins }}" value="{{ old('coins_to_redeem', 0) }}" class="mt-1 h-11 w-full rounded-xl border border-gray-300 px-3"></label>
        </div>
        <h2 class="pt-2 text-lg font-bold">Payment method</h2>
        <div class="space-y-2">@foreach($providers as $provider)<label class="flex items-center gap-3 rounded-xl border border-gray-200 p-4 text-sm"><input type="radio" name="payment_provider_id" value="{{ $provider->id }}" @checked(old('payment_provider_id') == $provider->id) required class="size-4 accent-primary"><span class="font-semibold">{{ $provider->name }}</span></label>@endforeach</div>
        <button class="rounded-full bg-primary px-6 py-2 text-sm font-bold text-white">Place order</button>
    </form>
    @elseif($providers->isEmpty())<div class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-900">No payment method is available right now.</div>@endif
</main></body></html>
