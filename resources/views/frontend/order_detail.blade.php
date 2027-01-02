<!doctype html>
<html lang="en">
<head>
    @include('components.frontend.favicon')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="View order status, items, payment and delivery details.">
    <title>Order #{{ $order->id }} | <x-admin.shop-name /></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;600;700&family=Material+Symbols+Outlined&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Viaoda+Libre&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('frontend/css/style.min.css?v=collection-3d-3') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/mobile-menu-modal.min.css') }}">
    <link rel="stylesheet" href="{{ asset('frontend/css/order-detail.min.css') }}">
</head>
<body>
    @include('components.frontend.header')
    @include('components.frontend.mobile-search')

    @php
        $statusLabel = ucfirst(str_replace('_', ' ', $order->status));
        $paymentLabel = ucfirst(str_replace('_', ' ', $order->payment_status));
        $shippingAddress = is_array($order->shipping_address) ? $order->shipping_address : [];
    @endphp

    <main class="order-page">
        <div class="container order-container">
            <a class="order-back-link" href="{{ route('customer.account', ['tab' => 'orders']) }}"><span class="material-symbols-outlined" aria-hidden="true">arrow_back</span> Back to my orders</a>

            <section class="order-hero">
                <div class="order-hero-copy">
                    <span class="order-eyebrow">YOUR ORDER</span>
                    <h1>Order #{{ $order->id }}</h1>
                    <p>Placed {{ $order->created_at?->format('d F Y') }}@if ($order->created_at) at {{ $order->created_at->format('g:i A') }}@endif</p>
                </div>
                <span class="order-status-badge order-status-badge--{{ $order->status }}"><span class="material-symbols-outlined" aria-hidden="true">{{ $order->status === 'delivered' ? 'task_alt' : ($order->status === 'cancelled' ? 'cancel' : 'schedule') }}</span>{{ $statusLabel }}</span>
            </section>

            @if (session('success'))<div role="status" class="order-notice order-notice--success">{{ session('success') }}</div>@endif
            @if ($errors->any())<div role="alert" class="order-notice order-notice--error"><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            @if ($order->status === 'requires_attention')<div class="order-notice order-notice--warning">Payment was recorded, but an item needs stock review. Please contact our team before dispatch.</div>@endif
            @if ($order->status === 'cancelled' && $order->payment_status === 'paid')<div class="order-notice order-notice--warning">Your order is cancelled. The paid amount is awaiting an admin refund.</div>@endif

            <div class="order-layout">
                <div class="order-main-column">
                    <section class="order-card">
                        <div class="order-card-heading"><div><span class="order-eyebrow">IN YOUR ORDER</span><h2>Order items</h2></div><span>{{ $order->items->count() }} {{ $order->items->count() === 1 ? 'item' : 'items' }}</span></div>
                        <div class="order-item-list">
                            @forelse ($order->items as $item)
                                <article class="order-item">
                                    <div class="order-item-icon"><span class="material-symbols-outlined" aria-hidden="true">diamond</span></div>
                                    <div class="order-item-copy"><h3>{{ $item->product_name }}</h3>@if (filled($item->sku))<span>SKU: {{ $item->sku }}</span>@endif<p>Quantity {{ $item->quantity }} <span aria-hidden="true">·</span> ₹{{ number_format((float) $item->unit_price, 2) }} each</p></div>
                                    <strong>₹{{ number_format((float) $item->line_total, 2) }}</strong>
                                </article>
                            @empty
                                <p class="order-empty">No items were found for this order.</p>
                            @endforelse
                        </div>
                    </section>

                    @if ($order->shipments->isNotEmpty())
                        <section class="order-card">
                            <div class="order-card-heading"><div><span class="order-eyebrow">DELIVERY</span><h2>Tracking updates</h2></div></div>
                            @foreach ($order->shipments as $shipment)
                                <div class="order-tracking-row"><span class="order-tracking-icon material-symbols-outlined" aria-hidden="true">local_shipping</span><div><strong>{{ $shipment->partner }}</strong><p>{{ ucfirst(str_replace('_', ' ', $shipment->status)) }} <span aria-hidden="true">·</span> {{ $shipment->tracking_number ?: 'Tracking number pending' }}</p></div>@if (filled($shipment->tracking_url))<a href="{{ $shipment->tracking_url }}" target="_blank" rel="noopener noreferrer">Track parcel <span class="material-symbols-outlined" aria-hidden="true">open_in_new</span></a>@endif</div>
                            @endforeach
                        </section>
                    @endif

                    @if ($order->returnRequests->isNotEmpty())
                        <section class="order-card">
                            <div class="order-card-heading"><div><span class="order-eyebrow">AFTER SALES</span><h2>Return requests</h2></div></div>
                            @foreach ($order->returnRequests as $returnRequest)
                                <div class="order-return-row"><div><strong>Request #{{ $returnRequest->id }}</strong><p>{{ $returnRequest->reason }}</p></div><span class="order-status-badge order-status-badge--{{ $returnRequest->status }}">{{ ucfirst(str_replace('_', ' ', $returnRequest->status)) }}</span></div>
                            @endforeach
                        </section>
                    @endif

                    @if ($order->status === 'delivered')
                        <details class="order-card order-action-card">
                            <summary><span><span class="order-eyebrow">NEED HELP?</span><strong>Request a return</strong></span><span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
                            <p class="order-action-description">Enter the quantity to return for each item. Leave 0 for items you are keeping.</p>
                            <form method="POST" action="{{ route('customer.checkout.returns.store', $order) }}" class="order-form">@csrf
                                @foreach ($order->items as $item)
                                    <div class="order-return-item"><label for="return-qty-{{ $item->id }}">{{ $item->product_name }} <small>(ordered {{ $item->quantity }})</small></label><input id="return-qty-{{ $item->id }}" type="number" name="items[{{ $loop->index }}][quantity]" value="0" min="0" max="{{ $item->quantity }}"><input type="hidden" name="items[{{ $loop->index }}][order_item_id]" value="{{ $item->id }}"></div>
                                @endforeach
                                <label class="order-form-field">Reason<textarea name="reason" required maxlength="1000">{{ old('reason') }}</textarea></label>
                                <label class="order-form-field">Payout method<select name="payout_method" required><option value="bank">Bank transfer</option><option value="upi">UPI</option><option value="gehna_coins">APP Coins</option></select></label>
                                <div class="order-payout-fields"><input name="beneficiary_name" placeholder="Bank beneficiary name"><input name="account_number" placeholder="Bank account number"><input name="ifsc" placeholder="IFSC"><input name="vpa" placeholder="UPI ID"></div>
                                <p class="order-form-hint">Add bank details for bank transfer or a UPI ID for UPI. These details are encrypted.</p>
                                <button class="order-primary-button" type="submit">Submit return request</button>
                            </form>
                        </details>
                    @endif

                    @if (in_array($order->status, ['pending', 'processing'], true))
                        <details class="order-card order-action-card order-cancel-card">
                            <summary><span><span class="order-eyebrow">CHANGED YOUR MIND?</span><strong>Cancel this order</strong></span><span class="material-symbols-outlined" aria-hidden="true">expand_more</span></summary>
                            <form method="POST" action="{{ route('customer.checkout.cancel', $order) }}" class="order-form">@csrf
                                <label class="order-form-field">Reason<textarea name="reason" required maxlength="1000">{{ old('reason') }}</textarea></label>
                                <button class="order-danger-button" type="submit">Cancel order</button>
                            </form>
                        </details>
                    @endif
                </div>

                <aside class="order-side-column">
                    <section class="order-card order-summary-card">
                        <div class="order-card-heading"><div><span class="order-eyebrow">PAYMENT</span><h2>Order summary</h2></div></div>
                        <div class="order-total-line"><span>Subtotal</span><strong>₹{{ number_format((float) $order->subtotal, 2) }}</strong></div>
                        @if ((float) $order->combo_discount > 0)<div class="order-total-line order-discount-line"><span>Combo discount</span><strong>−₹{{ number_format((float) $order->combo_discount, 2) }}</strong></div>@endif
                        @if ((float) $order->coupon_discount > 0)<div class="order-total-line order-discount-line"><span>Coupon{{ $order->coupon_code ? ' ('.$order->coupon_code.')' : '' }}</span><strong>−₹{{ number_format((float) $order->coupon_discount, 2) }}</strong></div>@endif
                        @if ((float) $order->coins_discount > 0)<div class="order-total-line order-discount-line"><span>APP Coins used ({{ $order->coins_redeemed }})</span><strong>−₹{{ number_format((float) $order->coins_discount, 2) }}</strong></div>@endif
                        <div class="order-total-line"><span>Delivery</span><strong>{{ (float) $order->shipping_charge > 0 ? '₹'.number_format((float) $order->shipping_charge, 2) : 'Free' }}</strong></div>
                        <div class="order-grand-total"><span>Total paid</span><strong>₹{{ number_format((float) $order->total, 2) }}</strong></div>
                        @if ((int) $order->coupon_reward_coins > 0)<p class="order-reward-note"><span class="material-symbols-outlined" aria-hidden="true">monetization_on</span>{{ $order->coupon_reward_coins }} APP Coins {{ $order->coupon_reward_credited_at ? 'credited to your account' : 'to be credited after delivery' }}</p>@endif
                        @if ((float) $order->refunded_total > 0)<div class="order-refund-line"><span>Refunded</span><strong>₹{{ number_format((float) $order->refunded_total, 2) }}</strong></div>@endif
                    </section>

                    <section class="order-card order-payment-card">
                        <div class="order-card-heading"><div><span class="order-eyebrow">TRANSACTION</span><h2>Payment details</h2></div></div>
                        <div class="order-payment-line"><span>Payment status</span><strong class="order-payment-status">{{ $paymentLabel }}</strong></div>
                        <div class="order-payment-line"><span>Method</span><strong>{{ $order->paymentProvider?->name ?? 'Payment provider' }}</strong></div>
                        @if ($order->paid_at)<div class="order-payment-line"><span>Paid on</span><strong>{{ $order->paid_at->format('d M Y, g:i A') }}</strong></div>@endif
                        @if (filled($order->gateway_payment_id))<div class="order-payment-line"><span>Reference</span><strong class="order-reference">{{ $order->gateway_payment_id }}</strong></div>@endif
                        @if ((float) $order->refunded_total > 0)<div class="order-payment-line"><span>Refund status</span><strong>{{ ucfirst(str_replace('_', ' ', $order->refund_status)) }}</strong></div>@endif
                    </section>

                    @if ($shippingAddress !== [])
                        <section class="order-card">
                            <div class="order-card-heading"><div><span class="order-eyebrow">DELIVERING TO</span><h2>Shipping address</h2></div></div>
                            <address class="order-address">@if (filled($order->customer_name))<strong>{{ $order->customer_name }}</strong><br>@endif{{ collect([$shippingAddress['line1'] ?? null, $shippingAddress['line2'] ?? null, $shippingAddress['city'] ?? null, $shippingAddress['state'] ?? null, $shippingAddress['postal_code'] ?? null])->filter()->join(', ') }}@if (filled($shippingAddress['phone'] ?? $order->customer_phone))<br>{{ $shippingAddress['phone'] ?? $order->customer_phone }}@endif</address>
                        </section>
                    @endif
                </aside>
            </div>
        </div>
    </main>

    @include('components.frontend.footer')
    <script src="{{ asset('frontend/js/header.min.js') }}"></script>
    <script src="{{ asset('frontend/js/mobile-menu.min.js') }}"></script>
    <script src="{{ asset('frontend/js/search-modal.min.js') }}"></script>
</body>
</html>
