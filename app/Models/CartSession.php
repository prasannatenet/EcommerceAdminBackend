<?php

namespace App\Models;

use Database\Factories\CartSessionFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

#[Fillable(['user_id', 'session_id', 'status', 'subtotal', 'discount', 'total', 'started_at', 'last_activity_at', 'checkout_started_at', 'abandoned_at', 'converted_at', 'order_reference'])]
class CartSession extends Model
{
    /** @use HasFactory<CartSessionFactory> */
    use HasFactory;

    protected function casts(): array
    {
        return ['subtotal' => 'decimal:2', 'discount' => 'decimal:2', 'total' => 'decimal:2', 'started_at' => 'datetime', 'last_activity_at' => 'datetime', 'checkout_started_at' => 'datetime', 'abandoned_at' => 'datetime', 'converted_at' => 'datetime'];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartSessionItem::class);
    }

    /** @param array<int, int> $cart */
    public static function synchronize(?User $user, string $sessionId, array $cart): self
    {
        return DB::transaction(function () use ($user, $sessionId, $cart): self {
            $query = self::query()->where('status', 'active');
            $query->where($user ? 'user_id' : 'session_id', $user?->id ?? $sessionId);
            $cartSession = $query->latest('id')->first();
            if (! $cartSession) {
                $cartSession = self::create(['user_id' => $user?->id, 'session_id' => $sessionId, 'status' => 'active', 'started_at' => now()]);
            }

            $products = Product::query()->whereIn('id', array_keys($cart))->get()->keyBy('id');
            $subtotal = 0.0;
            foreach ($cartSession->items()->whereNull('removed_at')->get() as $item) {
                if (! isset($cart[$item->product_id]) || ! $products->has($item->product_id)) {
                    $item->update(['removed_at' => now()]);
                }
            }
            foreach ($cart as $productId => $quantity) {
                $product = $products->get($productId);
                if (! $product || $quantity < 1) {
                    continue;
                }
                $item = $cartSession->items()->where('product_id', $productId)->whereNull('removed_at')->first();
                $price = $item ? (float) $item->unit_price : (float) $product->sale_price;
                $lineTotal = round($price * $quantity, 2);
                $subtotal += $lineTotal;
                if ($item) {
                    $item->update(['quantity' => $quantity, 'line_total' => $lineTotal]);
                } else {
                    $cartSession->items()->create(['product_name' => $product->name, 'sku' => $product->sku, 'quantity' => $quantity, 'unit_price' => $price, 'line_total' => $lineTotal, 'product_id' => $productId, 'added_at' => now()]);
                }
            }
            $cartSession->update(['subtotal' => $subtotal, 'total' => max(0, $subtotal - (float) $cartSession->discount), 'last_activity_at' => now(), 'user_id' => $user?->id, 'session_id' => $sessionId]);

            return $cartSession;
        });
    }

    public static function markAbandoned(int $minutes = 30): int
    {
        $marked = 0;
        self::query()->where('status', 'active')->where('last_activity_at', '<', now()->subMinutes($minutes))
            ->chunkById(100, function ($sessions) use (&$marked): void {
                foreach ($sessions as $cartSession) {
                    $updated = self::query()->whereKey($cartSession->id)->where('status', 'active')
                        ->update(['status' => 'abandoned', 'abandoned_at' => now()]);
                    if ($updated === 0) {
                        continue;
                    }
                    CustomerEvent::create([
                        'user_id' => $cartSession->user_id,
                        'cart_session_id' => $cartSession->id,
                        'event_type' => 'cart_abandoned',
                        'total' => $cartSession->total,
                        'session_id' => $cartSession->session_id,
                        'occurred_at' => now(),
                    ]);
                    $marked++;
                }
            });

        return $marked;
    }
}
