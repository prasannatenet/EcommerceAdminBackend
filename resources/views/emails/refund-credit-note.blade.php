<!doctype html>
<html lang="en">
<body>
    <h1>Refund credit note</h1>
    <p>Hello {{ $refund->order->customer_name }},</p>
    <p>Your refund for order #{{ $refund->order_id }} has been processed.</p>
    <p><strong>Refund amount:</strong> ₹{{ number_format((float) $refund->amount, 2) }}</p>
    <p><strong>Method:</strong>
        @if ($refund->method === 'gehna_coins')
            {{ number_format($refund->coins_credited) }} Gehna Coins have been credited to your account.
        @elseif ($refund->method === 'bank_transfer')
            Bank / UPI transfer
        @else
            Razorpay
        @endif
    </p>
    <p><strong>Reason:</strong> {{ $refund->reason }}</p>
    <p>Thank you,<br>Sellzy</p>
</body>
</html>
