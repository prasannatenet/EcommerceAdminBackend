<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="Complete your Vasuh Jewels & Crafts order securely.">
    <title>Checkout | Vasuh Jewels</title>

    <link rel="icon" type="image/png" href="{{ asset('frontend/images/favicon-96x96.png') }}" sizes="96x96">
    <link rel="icon" type="image/svg+xml" href="{{ asset('frontend/images/favicon.svg') }}">
    <link rel="shortcut icon" href="{{ asset('frontend/images/favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('frontend/images/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('frontend/images/site.webmanifest') }}">

    <!-- Material Icon and FONT -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet">

    <!-- Custom CSS -->
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css?v=collection-3d-3') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/checkout.min.css') }}">
</head>

<body>
    @include('components.frontend.header')
    @include('components.frontend.mobile-search')

    <main class="checkout-page">
        <div class="container">
            <div class="checkout-container">
                <div class="checkout-heading">
                    <div>
                        <a href="{{ route('customer.cart') }}" class="checkout-back-link">
                            <span class="material-symbols-outlined" aria-hidden="true">arrow_back</span>
                            <span>Back to cart</span>
                        </a>
                        <span class="checkout-eyebrow">VASUH JEWELS &amp; CRAFTS</span>
                        <h1>Checkout</h1>
                        <p>Review your pieces, enter delivery details, and complete your order.</p>
                    </div>
                    <div class="checkout-secure-note">
                        <span class="material-symbols-outlined" aria-hidden="true">verified_user</span>
                        <span>Secure Checkout</span>
                    </div>
                </div>

                @if ($errors->any())
                    <div class="checkout-alert checkout-alert--error" role="alert">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

@php($total = 0)

                @if ($items->isEmpty())
                    <section class="checkout-card checkout-empty-card">
                        <p>Your cart is empty.</p>
                        <a href="{{ route('customer.cart') }}" class="checkout-primary-link">Return to cart</a>
                    </section>
                @else
                    <div class="checkout-layout">
                        <div>
                            @if ($providers->isNotEmpty())
                                <form method="POST" action="{{ route('customer.checkout.place') }}" data-checkout-token-url="{{ route('customer.checkout.token') }}" data-checkout-coupon-url="{{ route('customer.checkout.coupon') }}" id="checkout-order-form" class="checkout-form-stack">
                                    @csrf
                                    <input type="hidden" name="checkout_token" value="{{ $checkoutToken }}">

                                    <section class="checkout-card">
                                        <div class="checkout-card-header">
                                            <div class="checkout-card-icon">
                                                <span class="material-symbols-outlined" aria-hidden="true">local_shipping</span>
                                            </div>
                                            <div>
                                                <h2>Delivery details</h2>
                                                <p>Where should we deliver your jewellery?</p>
                                            </div>
                                        </div>

                                        <div class="checkout-address-tabs" role="tablist" aria-label="Delivery address options">
                                            <button type="button" id="checkout-new-address-tab" role="tab" aria-controls="checkout-new-address-panel" aria-selected="{{ $savedAddresses->isEmpty() ? 'true' : 'false' }}" class="{{ $savedAddresses->isEmpty() ? 'is-active' : '' }}" data-checkout-address-tab="new">New address</button>
                                            <button type="button" id="checkout-saved-address-tab" role="tab" aria-controls="checkout-saved-address-panel" aria-selected="{{ $savedAddresses->isNotEmpty() ? 'true' : 'false' }}" class="{{ $savedAddresses->isNotEmpty() ? 'is-active' : '' }}" data-checkout-address-tab="saved">Saved addresses <span>{{ $savedAddresses->count() }}</span></button>
                                        </div>
                                        <div id="checkout-saved-address-panel" class="checkout-saved-address-list" role="tabpanel" aria-labelledby="checkout-saved-address-tab" data-checkout-address-panel="saved" @if ($savedAddresses->isEmpty()) hidden @endif>
                                            @forelse ($savedAddresses as $savedAddress)
                                                <article class="checkout-saved-address-card {{ $savedAddress['is_primary'] ? 'is-primary' : '' }}">
                                                    <div class="checkout-saved-address-card__details">
                                                        <strong>{{ $savedAddress['label'] }}</strong>
                                                        @if ($savedAddress['is_primary'])<span class="checkout-saved-address-primary">Primary</span>@endif
                                                        <p>{{ collect([$savedAddress['line1'], $savedAddress['line2'], $savedAddress['city'], $savedAddress['state'], $savedAddress['postal_code']])->filter()->join(', ') }}</p>
                                                        @if (filled($savedAddress['phone']))<small>{{ $savedAddress['phone'] }}</small>@endif
                                                    </div>
                                                    <button type="button" class="checkout-saved-address-use" data-use-saved-address="{{ json_encode($savedAddress, JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT) }}">Use this address</button>
                                                </article>
                                            @empty
                                                <p class="checkout-no-saved-addresses">No saved addresses yet. Add one from <a href="{{ route('customer.account', ['tab' => 'addresses']) }}">My Addresses</a>.</p>
                                            @endforelse
                                        </div>
                                        <div id="checkout-new-address-panel" role="tabpanel" aria-labelledby="checkout-new-address-tab" data-checkout-address-panel="new" @if ($savedAddresses->isNotEmpty()) hidden @endif>

                                        <div class="checkout-grid">
                                            <div class="checkout-field">
                                                <label for="checkout-phone">Phone</label>
                                                <input id="checkout-phone" name="phone" type="tel" required maxlength="32" value="{{ old('phone', $primaryAddress['phone'] ?? $user->phone) }}" class="checkout-input">
                                            </div>
                                            <div class="checkout-field">
                                                <label for="checkout-postal">Postal code</label>
                                                <input id="checkout-postal" name="postal_code" required maxlength="20" value="{{ old('postal_code', $primaryAddress['postal_code'] ?? '') }}" class="checkout-input">
                                            </div>
                                            <div class="checkout-field checkout-field--full">
                                                <label for="checkout-line1">Address line 1</label>
                                                <input id="checkout-line1" name="line1" required maxlength="255" value="{{ old('line1', $primaryAddress['line1'] ?? '') }}" class="checkout-input">
                                            </div>
                                            <div class="checkout-field checkout-field--full">
                                                <label for="checkout-line2">Address line 2 <span class="checkout-field-hint">(optional)</span></label>
                                                <input id="checkout-line2" name="line2" maxlength="255" value="{{ old('line2', $primaryAddress['line2'] ?? '') }}" class="checkout-input">
                                            </div>
                                            <div class="checkout-field">
                                                <label for="checkout-city">City</label>
                                                <input id="checkout-city" name="city" required maxlength="120" value="{{ old('city', $primaryAddress['city'] ?? '') }}" class="checkout-input">
                                            </div>
                                            <div class="checkout-field">
                                                <label for="checkout-state">State</label>
                                                <input id="checkout-state" name="state" required maxlength="120" value="{{ old('state', $primaryAddress['state'] ?? '') }}" class="checkout-input">
                                            </div>
                                        </div>
                                        </div>
                                    </section>

                                    
                                    <section class="checkout-card">
                                        <div class="checkout-card-header">
                                            <div class="checkout-card-icon">
                                                <span class="material-symbols-outlined" aria-hidden="true">receipt_long</span>
                                            </div>
                                            <div>
                                                <h2>Billing address</h2>
                                                <p>Leave blank to use your delivery address.</p>
                                            </div>
                                        </div>

                                        <fieldset class="checkout-fieldset">
                                            <legend class="sr-only">Billing address (leave blank to use delivery address)</legend>
                                            <input type="hidden" name="billing_same_as_shipping" value="0" form="checkout-order-form">
                                            <label class="checkout-same-address-option" for="checkout-billing-same-as-shipping">
                                                <input id="checkout-billing-same-as-shipping" type="checkbox" name="billing_same_as_shipping" value="1" form="checkout-order-form" @checked((bool) old('billing_same_as_shipping', true)) data-billing-same-as-shipping>
                                                <span>Use delivery address as billing address</span>
                                            </label>
                                            <div class="checkout-grid" data-billing-address-fields hidden>
                                                <div class="checkout-field checkout-field--full">
                                                    <label for="checkout-billing-line1">Address line 1</label>
                                                    <input id="checkout-billing-line1" name="billing_line1" value="{{ old('billing_line1') }}" maxlength="255" class="checkout-input">
                                                </div>
                                                <div class="checkout-field checkout-field--full">
                                                    <label for="checkout-billing-line2">Address line 2</label>
                                                    <input id="checkout-billing-line2" name="billing_line2" value="{{ old('billing_line2') }}" maxlength="255" class="checkout-input">
                                                </div>
                                                <div class="checkout-field">
                                                    <label for="checkout-billing-city">City</label>
                                                    <input id="checkout-billing-city" name="billing_city" value="{{ old('billing_city') }}" maxlength="120" class="checkout-input">
                                                </div>
                                                <div class="checkout-field">
                                                    <label for="checkout-billing-state">State</label>
                                                    <input id="checkout-billing-state" name="billing_state" value="{{ old('billing_state') }}" maxlength="120" class="checkout-input">
                                                </div>
                                                <div class="checkout-field">
                                                    <label for="checkout-billing-postal">Postal code</label>
                                                    <input id="checkout-billing-postal" name="billing_postal_code" value="{{ old('billing_postal_code') }}" maxlength="20" class="checkout-input">
                                                </div>
                                            </div>
                                        </fieldset>
                                    </section>

                                    <section class="checkout-card">
                                        <div class="checkout-card-header">
                                            <div class="checkout-card-icon"><span class="material-symbols-outlined" aria-hidden="true">payments</span></div>
                                            <div><h2>Payment method</h2><p>Choose an active payment option.</p></div>
                                        </div>
                                        <div class="checkout-payment-list">
                                            @foreach ($providers as $provider)
                                                <label class="checkout-payment-option">
                                                    <input type="radio" name="payment_provider_id" value="{{ $provider->id }}" data-provider-slug="{{ $provider->slug }}" required @checked((int) old('payment_provider_id', $providers->first()->id) === $provider->id)>
                                                    <span class="checkout-payment-option__icon material-symbols-outlined" aria-hidden="true">{{ $provider->slug === 'cod' ? 'local_shipping' : ($provider->slug === 'stripe' ? 'credit_card' : 'account_balance_wallet') }}</span>
                                                    <span class="checkout-payment-option__details"><strong class="checkout-payment-name">{{ $provider->name }}</strong><small>&nbsp; {{ $provider->slug === 'cod' ? 'Pay when your order arrives' : 'Secure online payment' }}</small></span>
                                                </label>
                                            @endforeach
                                        </div>
                                    </section>


                                    <p class="checkout-payment-feedback" data-checkout-payment-feedback role="alert" hidden></p>
                                    <button class="checkout-submit-btn" type="submit"><span class="material-symbols-outlined" aria-hidden="true">lock</span>Place order securely</button>




                                </form>
                            @else
                                <div class="checkout-alert checkout-alert--warning">
                                    No payment method is available right now.
                                </div>
                            @endif
                        </div>

                        <aside class="checkout-summary-column">
@if ($providers->isNotEmpty())
<section class="checkout-card checkout-offers-card">
<div class="checkout-card-header"><div class="checkout-card-icon"><span class="material-symbols-outlined" aria-hidden="true">loyalty</span></div><div><h2>Offers &amp; {{ $shopName }} Coins</h2><p>Apply a coupon code or redeem your available coins.</p></div></div>
<div class="checkout-offer-fields"><div class="checkout-field"><label for="checkout-coupon">Coupon code</label><div class="checkout-coupon-entry"><input form="checkout-order-form" id="checkout-coupon" name="coupon_code" value="{{ old('coupon_code', $appliedCouponCode) }}" maxlength="255" class="checkout-input" placeholder="Click a coupon button to reveal its code"><button type="button" class="checkout-apply-coupon" data-apply-coupon>Apply coupon</button></div><p class="checkout-coupon-feedback" data-coupon-feedback aria-live="polite"></p></div>@if ((int) $user->gehna_coins > 0)<div class="checkout-field"><label for="checkout-coins">{{ $shopName }} Coins to use <span class="checkout-field-hint">({{ (int) $user->gehna_coins }} available; {{ $coinsPerRupee }} coins = &#8377;1)</span></label><input form="checkout-order-form" id="checkout-coins" name="coins_to_redeem" type="number" min="0" max="{{ (int) $user->gehna_coins }}" value="{{ old('coins_to_redeem', 0) }}" class="checkout-input"></div>@endif</div>
<div class="checkout-available-coupons">
<button type="button" class="checkout-coupons-toggle" aria-expanded="false" aria-controls="checkout-coupons-list" data-coupons-toggle><h3>Available coupons</h3><span class="material-symbols-outlined" aria-hidden="true">expand_more</span></button>
<div id="checkout-coupons-list" class="checkout-coupons-list" hidden>
@forelse ($coupons as $coupon)
@php($amountToUnlock = max(0, (float) ($coupon->min_order_amount ?? 0) - (float) $subtotal))
<article class="checkout-coupon-card {{ $amountToUnlock > 0 ? 'checkout-coupon-card--locked' : '' }}">
    <div class="checkout-coupon-card__ticket"><span class="material-symbols-outlined" aria-hidden="true">sell</span></div>
    <div class="checkout-coupon-card__details">
        <span class="checkout-coupon-card__label">{{ $amountToUnlock > 0 ? 'Offer available' : 'Ready to use' }}</span>
        @if (filled($coupon->title))<span class="checkout-coupon-card__offer">{{ $coupon->title }}</span>@endif
        <strong class="checkout-coupon-card__code" data-coupon-code hidden>{{ $coupon->code }}</strong>
        <span class="checkout-coupon-card__offer">@if ($coupon->type === 'percent'){{ number_format((float) $coupon->amount) }}% off @elseif ($coupon->type === 'fixed')&#8377;{{ number_format((float) $coupon->amount, 2) }} off @elseif ($coupon->type === 'buy_get')Buy {{ (int) $coupon->buy_quantity }}, get {{ (int) $coupon->get_quantity }} @else Earn {{ (int) $coupon->reward_coins }} {{ $shopName }} Coins @endif</span>
        @if ($coupon->min_order_amount > 0)<span class="checkout-coupon-card__minimum">Minimum order &#8377;{{ number_format((float) $coupon->min_order_amount, 2) }}</span>@endif
        @if ($amountToUnlock > 0)<span class="checkout-coupon-card__unlock">Add &#8377;{{ number_format($amountToUnlock, 2) }} more to unlock</span>@endif
    </div>
    <button class="checkout-coupon-card__button" type="button" data-checkout-coupon="{{ $coupon->code }}" data-coupon-reveal data-coupon-type="{{ $coupon->type }}" data-coupon-amount="{{ (float) $coupon->amount }}" data-coupon-minimum="{{ (float) ($coupon->min_order_amount ?? 0) }}" data-coupon-buy="{{ (int) ($coupon->buy_quantity ?? 0) }}" data-coupon-get="{{ (int) ($coupon->get_quantity ?? 0) }}" data-coupon-coins="{{ (int) ($coupon->reward_coins ?? 0) }}">{{ $amountToUnlock > 0 ? 'Copy' : 'Show coupon' }}</button>
</article>
@empty
<p class="checkout-no-coupons">No coupons are available for this order right now.</p>
@endforelse
</div>
</div>
</section>
@endif
<div class="checkout-card checkout-summary-card">
                            <div class="checkout-card-header">
                                <div class="checkout-card-icon">
                                    <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
                                </div>
                                <div>
                                    <h2>Order summary</h2>
                                    <p>{{ $items->sum('quantity') }} {{ \Illuminate\Support\Str::plural('item', (int) $items->sum('quantity')) }} in your bag</p>
                                </div>
                            </div>

                            <div class="checkout-items">
                                @forelse ($items as $item)
                                    @php($product = $products->get($item->product_id))
                                    @if ($product)
                                        @php($lineTotal = (float) $product->sale_price * $item->quantity)
                                        @php($total += $lineTotal)
                                        <div class="checkout-item" data-checkout-item data-unit-price="{{ (float) $product->sale_price }}" data-product-url="{{ route('customer.cart.update', $product) }}">
                                            <div class="checkout-item-left">
                                                <div class="checkout-item-thumb">
                                                    @if ($product->primary_image)
                                                        <img src="{{ asset('storage/' . $product->primary_image) }}" alt="{{ $product->image_alt_text ?: $product->name }}">
                                                    @else
                                                        <span class="material-symbols-outlined" aria-hidden="true">diamond</span>
                                                    @endif
                                                </div>
                                                <div>
                                                    <div class="checkout-item-name">{{ $product->name }}</div>
                                                    <div class="checkout-item-qty">&#8377;{{ number_format((float) $product->sale_price, 2) }} each</div>
                                                    <div class="checkout-quantity-control" aria-label="Quantity for {{ $product->name }}"><button type="button" data-quantity-step="-1" aria-label="Decrease quantity">−</button><input type="number" min="1" max="999" value="{{ (int) $item->quantity }}" data-checkout-quantity aria-label="Quantity"><button type="button" data-quantity-step="1" aria-label="Increase quantity">+</button></div>
                                                </div>
                                            </div>
                                            <span class="checkout-item-price" data-line-total>&#8377;{{ number_format($lineTotal, 2) }}</span>
                                        </div>
                                    @endif
                                @empty
                                    <p>Your cart is empty.</p>
                                @endforelse
                            </div>
                            <div class="checkout-totals">
                                <div class="checkout-total-row">
                                    <span>Item subtotal</span>
                                    <span data-checkout-subtotal>&#8377;{{ number_format($total, 2) }}</span>
                                </div>
                                <div class="checkout-total-row">
                                    <span>Delivery</span>
                                    @if ($shippingCharge > 0)
                                        <span>&#8377;{{ number_format($shippingCharge, 2) }}</span>
                                    @else
                                        <span class="checkout-free-badge">Free</span>
                                    @endif
                                </div>
                                <div class="checkout-total-row" data-coupon-discount-row hidden>
                                    <span>Coupon discount</span>
                                    <span data-coupon-discount>&#8377;0.00</span>
                                </div>
                                <div class="checkout-total-row checkout-total-row--strong">
                                    <span> Total</span>
                                    <span data-checkout-total>&#8377;{{ number_format($total + $shippingCharge, 2) }}</span>
                                </div>
                            </div>

                            <div class="checkout-notes">
                                @if ($freeDeliveryThreshold > 0)
                                    <span>Free delivery on item subtotals of &#8377;{{ number_format($freeDeliveryThreshold, 2) }} or more.</span>
                                @endif
                                <span>Offers and {{ $shopName }} Coin redemption are applied when you place the order.</span>
                            </div>
                            </div>
                        </div>
                        </aside>
                    </div>
                @endif
            </div>
        </div>
    </main>

    @include('components.frontend.footer')

    <nav class="mobile-bottom-nav" aria-label="Quick navigation">
        <a class="mobile-bottom-nav-item" href="{{ route('home') }}" aria-label="Home">
            <span class="material-symbols-outlined" aria-hidden="true">home</span>
            <span>Home</span>
        </a>
        <a class="mobile-bottom-nav-item" href="{{ route('customer.wishlist') }}" aria-label="Wishlist" data-store-drawer-open="wishlist" aria-haspopup="dialog" aria-controls="store-drawer">
            <span class="material-symbols-outlined" aria-hidden="true">favorite</span>
            <span>Wishlist</span>
        </a>
        <a class="mobile-bottom-nav-item" href="{{ auth('web')->check() ? route('customer.account') : route('customer.login') }}" aria-label="My account" @guest('web') data-open-auth @endguest>
            <span class="material-symbols-outlined" aria-hidden="true">person</span>
            <span>My Account</span>
        </a>
        <a class="mobile-bottom-nav-item is-active" href="{{ route('customer.cart') }}" aria-label="Cart" data-store-drawer-open="cart" aria-haspopup="dialog" aria-controls="store-drawer">
            <span class="material-symbols-outlined" aria-hidden="true">shopping_bag</span>
            <span>Cart</span>
        </a>
    </nav>

    <script src="{{ asset('frontend/js/header.min.js') }}"></script>
    <script src="{{ asset('frontend/js/mobile-menu.min.js') }}"></script>
    <script src="{{ asset('frontend/js/search-modal.min.js') }}"></script>
    @if ($providers->contains('slug', 'razorpay'))
        <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
    @endif
<script>
document.querySelectorAll('[data-coupon-reveal]').forEach((button) => {
    button.addEventListener('click', async () => {
        const couponCode = button.dataset.checkoutCoupon;
        const couponCard = button.closest('.checkout-coupon-card');
        const codeElement = couponCard.querySelector('[data-coupon-code]');
        codeElement.hidden = false;
        document.getElementById('checkout-coupon').value = couponCode;
        try {
            await navigator.clipboard.writeText(couponCode);
            button.textContent = 'Copied';
        } catch {
            button.textContent = 'Code shown';
        }
    });
});

document.querySelector('[data-coupons-toggle]')?.addEventListener('click', (event) => {
    const button = event.currentTarget;
    const couponList = document.getElementById(button.getAttribute('aria-controls'));
    const isExpanded = button.getAttribute('aria-expanded') === 'true';
    button.setAttribute('aria-expanded', String(!isExpanded));
    couponList.hidden = isExpanded;
});

let appliedCoupon = null;
let cartUpdateQueue = Promise.resolve();
let cartUpdateFailed = false;
const checkoutForm = document.getElementById('checkout-order-form');
const refreshCheckoutToken = async () => {
    const response = await fetch(checkoutForm.dataset.checkoutTokenUrl, {
        method: 'POST',
        credentials: 'same-origin',
        headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
    });
    if (!response.ok) throw new Error('Could not refresh your checkout. Please reload the page.');
    const result = await response.json();
    checkoutForm.elements.namedItem('checkout_token').value = result.checkout_token;
};
const queueCheckoutTokenRefresh = () => {
    cartUpdateQueue = cartUpdateQueue.catch(() => {}).then(refreshCheckoutToken).then(() => {
        cartUpdateFailed = false;
    }).catch(() => {
        cartUpdateFailed = true;
    });
};
const queueCouponSessionUpdate = (couponCode) => {
    cartUpdateQueue = cartUpdateQueue.catch(() => {}).then(async () => {
        await refreshCheckoutToken();
        const response = await fetch(checkoutForm.dataset.checkoutCouponUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
            body: JSON.stringify({ coupon_code: couponCode }),
        });
        const result = await response.json();
        if (!response.ok) throw new Error(result.message || 'Could not save this coupon.');
        cartUpdateFailed = false;
        return result;
    });

    return cartUpdateQueue;
};
const formatRupees = (amount) => '\u20b9' + amount.toLocaleString('en-IN', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

const billingSameAsShipping = document.querySelector('[data-billing-same-as-shipping]');
const billingAddressFields = document.querySelector('[data-billing-address-fields]');
const updateBillingAddressVisibility = () => {
    if (billingSameAsShipping && billingAddressFields) {
        billingAddressFields.hidden = billingSameAsShipping.checked;
    }
};
billingSameAsShipping?.addEventListener('change', updateBillingAddressVisibility);
updateBillingAddressVisibility();

const checkoutAddressTabs = document.querySelectorAll('[data-checkout-address-tab]');
const activateCheckoutAddressTab = (tabName) => {
    checkoutAddressTabs.forEach((tab) => {
        const isActive = tab.dataset.checkoutAddressTab === tabName;
        tab.classList.toggle('is-active', isActive);
        tab.setAttribute('aria-selected', String(isActive));
    });
    document.querySelectorAll('[data-checkout-address-panel]').forEach((panel) => {
        panel.hidden = panel.dataset.checkoutAddressPanel !== tabName;
    });
};
checkoutAddressTabs.forEach((tab) => tab.addEventListener('click', () => activateCheckoutAddressTab(tab.dataset.checkoutAddressTab)));

document.querySelectorAll('[data-use-saved-address]').forEach((button) => {
    button.addEventListener('click', () => {
    const address = JSON.parse(button.dataset.useSavedAddress);
    for (const field of ['phone', 'line1', 'line2', 'city', 'state', 'postal_code']) {
        const input = document.querySelector(`[name="${field}"]`);
        if (input && address[field] !== undefined) input.value = address[field];
    }
    queueCheckoutTokenRefresh();
    activateCheckoutAddressTab('new');
    });
});

const updateCheckoutTotal = () => {
    let subtotal = 0;
    const unitPrices = [];
    document.querySelectorAll('[data-checkout-item]').forEach((item) => {
        const quantity = Number(item.querySelector('[data-checkout-quantity]').value) || 1;
        const unitPrice = Number(item.dataset.unitPrice);
        const lineTotal = unitPrice * quantity;
        for (let index = 0; index < quantity; index += 1) unitPrices.push(unitPrice);
        subtotal += lineTotal;
        item.querySelector('[data-line-total]').textContent = formatRupees(lineTotal);
        const name = item.querySelector('.checkout-item-name');
        const baseName = name.dataset.baseName || name.textContent;
        name.dataset.baseName = baseName;
        name.textContent = `${baseName} \u00d7 ${quantity}`;
    });
    document.querySelector('[data-checkout-subtotal]').textContent = formatRupees(subtotal);
    const shipping = Number(@json($shippingCharge));
    const freeThreshold = Number(@json($freeDeliveryThreshold));
    const delivery = freeThreshold > 0 && subtotal >= freeThreshold ? 0 : shipping;
    const deliveryLine = document.querySelector('[data-checkout-subtotal]').closest('.checkout-totals').children[1].lastElementChild;
    deliveryLine.textContent = delivery === 0 ? 'Free' : formatRupees(delivery);
    let discount = 0;
    if (appliedCoupon) {
        if (subtotal < appliedCoupon.minimum) {
            appliedCoupon = null;
            document.getElementById('checkout-coupon').value = '';
            document.querySelector('[data-coupon-feedback]').textContent = 'Cart total changed; this coupon no longer meets its minimum order amount.';
            queueCouponSessionUpdate('');
        } else if (appliedCoupon.type === 'percent') {
            discount = subtotal * appliedCoupon.amount / 100;
        } else if (appliedCoupon.type === 'fixed') {
            discount = appliedCoupon.amount;
        } else if (appliedCoupon.type === 'buy_get' && appliedCoupon.buy > 0 && appliedCoupon.get > 0) {
            unitPrices.sort((first, second) => first - second);
            const freeUnits = Math.floor(unitPrices.length / (appliedCoupon.buy + appliedCoupon.get)) * appliedCoupon.get;
            discount = unitPrices.slice(0, freeUnits).reduce((sum, price) => sum + price, 0);
        }
        discount = Math.min(Math.max(0, discount), subtotal);
    }
    const discountRow = document.querySelector('[data-coupon-discount-row]');
    discountRow.hidden = discount <= 0;
    document.querySelector('[data-coupon-discount]').textContent = '−' + formatRupees(discount);
    document.querySelector('[data-checkout-total]').textContent = formatRupees(Math.max(0, subtotal - discount + delivery));
};

const savedCouponCode = @json($appliedCouponCode);
if (savedCouponCode) {
    const savedCouponButton = [...document.querySelectorAll('[data-coupon-reveal]')].find((button) => button.dataset.checkoutCoupon.toLowerCase() === savedCouponCode.toLowerCase());
    if (savedCouponButton) {
        const couponCard = savedCouponButton.closest('.checkout-coupon-card');
        couponCard.querySelector('[data-coupon-code]').hidden = false;
        savedCouponButton.textContent = 'Applied';
        appliedCoupon = {
            code: savedCouponButton.dataset.checkoutCoupon,
            type: savedCouponButton.dataset.couponType,
            amount: Number(savedCouponButton.dataset.couponAmount),
            minimum: Number(savedCouponButton.dataset.couponMinimum),
            buy: Number(savedCouponButton.dataset.couponBuy),
            get: Number(savedCouponButton.dataset.couponGet),
        };
        document.querySelector('[data-coupon-feedback]').textContent = 'Coupon applied. Your discount is shown in the order total.';
        updateCheckoutTotal();
    }
}

document.querySelector('[data-apply-coupon]')?.addEventListener('click', async (event) => {
    const applyButton = event.currentTarget;
    const code = document.getElementById('checkout-coupon').value.trim().toLowerCase();
    const couponButton = [...document.querySelectorAll('[data-coupon-reveal]')].find((button) => button.dataset.checkoutCoupon.toLowerCase() === code);
    const feedback = document.querySelector('[data-coupon-feedback]');
    applyButton.disabled = true;
    try {
        if (!code) {
            await queueCouponSessionUpdate('');
            appliedCoupon = null;
            feedback.textContent = 'Coupon removed.';
            updateCheckoutTotal();
            return;
        }
        if (!couponButton) {
            await queueCouponSessionUpdate('');
            appliedCoupon = null;
            feedback.textContent = 'Choose an available coupon or enter a valid coupon code.';
            updateCheckoutTotal();
            return;
        }
        const minimum = Number(couponButton.dataset.couponMinimum);
        const subtotal = [...document.querySelectorAll('[data-checkout-item]')].reduce((sum, item) => sum + Number(item.dataset.unitPrice) * Number(item.querySelector('[data-checkout-quantity]').value), 0);
        if (subtotal < minimum) {
            await queueCouponSessionUpdate('');
            appliedCoupon = null;
            feedback.textContent = 'Add ' + formatRupees(minimum - subtotal) + ' more to use this coupon.';
            updateCheckoutTotal();
            return;
        }
        const savedCoupon = await queueCouponSessionUpdate(couponButton.dataset.checkoutCoupon);
        appliedCoupon = { code: savedCoupon.coupon_code, type: couponButton.dataset.couponType, amount: Number(couponButton.dataset.couponAmount), minimum, buy: Number(couponButton.dataset.couponBuy), get: Number(couponButton.dataset.couponGet) };
        feedback.textContent = 'Coupon applied. Your discount is shown in the order total.';
        updateCheckoutTotal();
    } catch (error) {
        feedback.textContent = error.message || 'Could not save this coupon. Please try again.';
    } finally {
        applyButton.disabled = false;
    }
});
document.getElementById('checkout-order-form')?.addEventListener('submit', () => {
    document.getElementById('checkout-coupon').value = appliedCoupon?.code || '';
});

document.getElementById('checkout-order-form')?.addEventListener('submit', async (event) => {
    const selectedProvider = document.querySelector('input[name="payment_provider_id"]:checked');
    event.preventDefault();
    const form = event.currentTarget;
    const submitButton = form.querySelector('.checkout-submit-btn');
    const feedback = document.querySelector('[data-checkout-payment-feedback]');
    const quantityControls = document.querySelectorAll('[data-checkout-quantity], [data-quantity-step]');
    const setQuantityControlsDisabled = (disabled) => quantityControls.forEach((control) => { control.disabled = disabled; });
    submitButton.disabled = true;
    setQuantityControlsDisabled(true);
    feedback.hidden = true;

    try {
        let latestCartUpdate;
        do {
            latestCartUpdate = cartUpdateQueue;
            await latestCartUpdate;
        } while (latestCartUpdate !== cartUpdateQueue);
        if (cartUpdateFailed) {
            throw new Error('Your cart changes could not be saved. Please try changing the quantity again.');
        }
        if (selectedProvider?.dataset.providerSlug !== 'razorpay') {
            HTMLFormElement.prototype.submit.call(form);
            return;
        }

        const response = await fetch(form.action, {
            method: 'POST',
            credentials: 'same-origin',
            headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' },
            body: new FormData(form),
        });
        const payment = await response.json();
        if (!response.ok || payment.type !== 'razorpay') {
            throw new Error(payment.message || 'Could not start Razorpay checkout. Please try again.');
        }
        if (typeof Razorpay === 'undefined') {
            throw new Error('Razorpay Checkout could not load. Refresh the page and try again.');
        }

        const razorpayCheckout = new Razorpay({
            key: payment.key,
            amount: payment.amount,
            currency: payment.currency,
            order_id: payment.gateway_order_id,
            name: payment.shop_name,
            description: payment.description,
            prefill: payment.prefill,
            handler: async (result) => {
                const confirmation = await fetch(payment.confirm_url, {
                    method: 'POST',
                    credentials: 'same-origin',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'Accept': 'application/json' },
                    body: JSON.stringify(result),
                });
                const confirmationData = await confirmation.json();
                if (confirmation.ok && confirmationData.redirect_url) {
                    window.location.assign(confirmationData.redirect_url);
                    return;
                }
                feedback.textContent = confirmationData.message || 'Payment verification is pending. Check your order status.';
                feedback.hidden = false;
                submitButton.disabled = false;
                setQuantityControlsDisabled(false);
            },
            modal: {
                ondismiss: () => {
                    submitButton.disabled = false;
                    setQuantityControlsDisabled(false);
                },
            },
        });
        razorpayCheckout.on('payment.failed', (result) => {
            feedback.textContent = result.error?.description || 'Payment failed. Please try again.';
            feedback.hidden = false;
            submitButton.disabled = false;
            setQuantityControlsDisabled(false);
        });
        razorpayCheckout.open();
    } catch (error) {
        feedback.textContent = error.message || 'Could not start payment. Please try again.';
        feedback.hidden = false;
        submitButton.disabled = false;
        setQuantityControlsDisabled(false);
    }
});

document.querySelectorAll('[data-checkout-quantity]').forEach((input) => {
    input.addEventListener('change', () => {
        input.value = Math.min(999, Math.max(1, Number(input.value) || 1));
        updateCheckoutTotal();
        const item = input.closest('[data-checkout-item]');
        const quantity = Number(input.value);
        cartUpdateQueue = cartUpdateQueue.catch(() => {}).then(async () => {
            const response = await fetch(item.dataset.productUrl, {
                method: 'PUT',
                credentials: 'same-origin',
                headers: { 'Content-Type': 'application/json', 'Accept': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
                body: JSON.stringify({ quantity }),
            });
            if (!response.ok) {
                throw new Error('Cart quantity update failed.');
            }
            await refreshCheckoutToken();
            cartUpdateFailed = false;
        }).catch(() => {
            cartUpdateFailed = true;
        });
    });
});
checkoutForm?.elements && [...checkoutForm.elements].forEach((control) => {
    if (control.name && control.name !== 'checkout_token') {
        control.addEventListener('change', queueCheckoutTokenRefresh);
    }
});
document.querySelectorAll('[data-quantity-step]').forEach((button) => {
    button.addEventListener('click', () => {
        const input = button.parentElement.querySelector('[data-checkout-quantity]');
        input.value = Math.min(999, Math.max(1, Number(input.value) + Number(button.dataset.quantityStep)));
        input.dispatchEvent(new Event('change'));
    });
});
</script>
</body>

</html>
