<!doctype html>
<html lang="en">
<head><meta charset="utf-8"><title>Order confirmation #{{ $order->id }}</title></head>
<body style="font-family:Arial,sans-serif;color:#1f2937;max-width:720px;margin:24px auto">
  <h1>Thank you for your order #{{ $order->id }}</h1>
  <p>Your order details are below. We will update you as your order progresses.</p>
  <p>Placed {{ $order->created_at?->format('d M Y, H:i') }} · {{ $order->paymentProvider?->name }} · Payment {{ ucfirst($order->payment_status) }}</p>
  <p><strong>Customer:</strong> {{ $order->customer_name }} ({{ $order->customer_email }})</p>
  <table style="width:100%;border-collapse:collapse">
    <thead><tr><th style="text-align:left;border-bottom:1px solid #ddd;padding:8px">Product</th><th style="text-align:right;border-bottom:1px solid #ddd;padding:8px">Qty</th><th style="text-align:right;border-bottom:1px solid #ddd;padding:8px">Amount</th></tr></thead>
    <tbody>@foreach ($order->items as $item)<tr><td style="padding:8px;border-bottom:1px solid #eee">{{ $item->product_name }} @if($item->sku) ({{ $item->sku }}) @endif</td><td style="padding:8px;text-align:right;border-bottom:1px solid #eee">{{ $item->quantity }}</td><td style="padding:8px;text-align:right;border-bottom:1px solid #eee">₹{{ number_format((float) $item->line_total, 2) }}</td></tr>@endforeach</tbody>
  </table>
  <p style="text-align:right">Subtotal: ₹{{ number_format((float) $order->subtotal, 2) }}</p>
  @if ((float) $order->combo_discount > 0)<p style="text-align:right">Combo discount: −₹{{ number_format((float) $order->combo_discount, 2) }}</p>@endif
  @if ((float) $order->coupon_discount > 0)<p style="text-align:right">Coupon discount: −₹{{ number_format((float) $order->coupon_discount, 2) }}</p>@endif
  @if ((float) $order->coins_discount > 0)<p style="text-align:right">Gehna Coins: −₹{{ number_format((float) $order->coins_discount, 2) }}</p>@endif
  <p style="text-align:right">Shipping: ₹{{ number_format((float) $order->shipping_charge, 2) }}</p>
  <h2 style="text-align:right">Total: ₹{{ number_format((float) $order->total, 2) }}</h2>
  @if ($order->coupon_reward_coins > 0)<p style="text-align:right">Coupon reward: {{ $order->coupon_reward_coins }} Gehna Coins on delivery</p>@endif
</body>
</html>
