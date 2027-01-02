@php
    $firstItem = $order->items->first();
    $itemCount = $order->items->sum('quantity');
    $orderStatus = \Illuminate\Support\Str::headline($order->status);
@endphp
<article class="account-order-row" data-order-status="{{ $order->status }}">
    <a class="account-order-thumb" href="{{ route('customer.checkout.order', $order) }}" aria-label="View order {{ $order->id }}">
        <img src="{{ $firstItem?->product?->primary_image ? asset('storage/' . $firstItem->product->primary_image) : asset('frontend/images/category/view-all-categorie.webp') }}" alt="{{ $firstItem?->product_name ?? 'Order item' }}" loading="lazy">
    </a>
    <div class="account-order-info">
        <strong>{{ $firstItem?->product_name ?? 'Order' }}{{ $order->items->count() > 1 ? ' and ' . ($order->items->count() - 1) . ' more' : '' }}</strong>
        <span>Order #{{ $order->id }} &middot; {{ $order->created_at?->format('d M Y') }}</span>
        @unless ($compact)
            <small>Qty: {{ $itemCount }} &middot; Payment: {{ \Illuminate\Support\Str::headline($order->payment_status) }}</small>
        @endunless
    </div>
    <div class="account-order-price">&#8377;{{ number_format((float) $order->total, 2) }}</div>
    <span class="account-status status-{{ \Illuminate\Support\Str::slug($order->status) }}">{{ $orderStatus }}</span>
    @unless ($compact)
        <a class="account-outline-button" href="{{ route('customer.checkout.order', $order) }}">View Details</a>
    @endunless
</article>
