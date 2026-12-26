<?php

namespace App\Services;

use App\Models\CartSession;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class MergeCustomerGuestShopping
{
    public function handle(Request $request, User $user): void
    {
        $cart = $request->session()->get('cart', []);
        $wishlist = $request->session()->get('wishlist', []);

        DB::transaction(function () use ($cart, $wishlist, $user): void {
            if (is_array($cart)) {
                foreach ($cart as $productId => $quantity) {
                    if (! is_numeric($productId) || ! is_numeric($quantity) || (int) $quantity < 1 || (int) $quantity > 999) {
                        continue;
                    }
                    if (! Product::query()->whereKey((int) $productId)->where('status', 'published')->exists()) {
                        continue;
                    }
                    $existing = DB::table('customer_cart_items')->where('user_id', $user->id)->where('product_id', (int) $productId)->where('variation_key', '')->first();
                    if ($existing) {
                        DB::table('customer_cart_items')->where('id', $existing->id)->update(['quantity' => min(999, $existing->quantity + (int) $quantity), 'updated_at' => now()]);
                    } else {
                        DB::table('customer_cart_items')->insert(['user_id' => $user->id, 'product_id' => (int) $productId, 'variation_key' => '', 'quantity' => (int) $quantity, 'created_at' => now(), 'updated_at' => now()]);
                    }
                }
            }

            if (is_array($wishlist)) {
                foreach ($wishlist as $productId) {
                    if (is_numeric($productId) && Product::query()->whereKey((int) $productId)->exists()) {
                        DB::table('customer_wishlist_items')->insertOrIgnore(['user_id' => $user->id, 'product_id' => (int) $productId, 'created_at' => now(), 'updated_at' => now()]);
                    }
                }
            }
        });

        $request->session()->forget(['cart', 'wishlist']);
        $mergedCart = DB::table('customer_cart_items')->where('user_id', $user->id)->pluck('quantity', 'product_id')->mapWithKeys(fn ($quantity, $productId): array => [(int) $productId => (int) $quantity])->all();
        if ($mergedCart !== []) {
            CartSession::synchronize($user, $request->session()->getId(), $mergedCart);
        }
    }
}
