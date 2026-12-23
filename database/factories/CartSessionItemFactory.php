<?php

namespace Database\Factories;

use App\Models\CartSession;
use App\Models\CartSessionItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CartSessionItem>
 */
class CartSessionItemFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'cart_session_id' => CartSession::factory(),
            'product_name' => fake()->words(2, true),
            'quantity' => 1,
            'unit_price' => 100,
            'line_total' => 100,
            'added_at' => now(),
        ];
    }
}
