<?php

namespace App\Models;

use Database\Factories\CustomerEventFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

#[Fillable(['user_id', 'product_id', 'cart_session_id', 'order_reference', 'event_type', 'quantity', 'price', 'total', 'properties', 'session_id', 'occurred_at'])]
class CustomerEvent extends Model
{
    /** @use HasFactory<CustomerEventFactory> */
    use HasFactory;

    /**
     * @param  array<string, mixed>  $properties
     * @param  array<string, mixed>  $details
     */
    public static function record(Request $request, ?User $user, string $eventType, array $properties = [], array $details = []): self
    {
        $attribution = $request->hasSession() ? $request->session()->get('customer_attribution', []) : [];
        foreach (['utm_source', 'utm_medium', 'utm_campaign', 'utm_content', 'utm_term'] as $key) {
            $value = $request->query($key);
            if (is_string($value) && $value !== '') {
                $attribution[$key] = mb_substr($value, 0, 255);
            }
        }
        if ($request->hasSession() && $attribution !== []) {
            $request->session()->put('customer_attribution', $attribution);
        }

        return self::create([
            ...array_intersect_key($details, array_flip(['product_id', 'cart_session_id', 'order_reference', 'quantity', 'price', 'total'])),
            'user_id' => $user?->id,
            'event_type' => $eventType,
            'properties' => $attribution === [] ? $properties : [...$properties, 'attribution' => $attribution],
            'session_id' => $request->hasSession() ? $request->session()->getId() : null,
            'occurred_at' => now(),
        ]);
    }

    protected function casts(): array
    {
        return ['properties' => 'array', 'occurred_at' => 'datetime', 'price' => 'decimal:2', 'total' => 'decimal:2'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function cartSession(): BelongsTo
    {
        return $this->belongsTo(CartSession::class);
    }
}
