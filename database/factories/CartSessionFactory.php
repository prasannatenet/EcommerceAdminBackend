<?php

namespace Database\Factories;

use App\Models\CartSession;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CartSession>
 */
class CartSessionFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory(),
            'session_id' => fake()->uuid(),
            'status' => 'active',
            'subtotal' => 0,
            'discount' => 0,
            'total' => 0,
            'started_at' => now(),
            'last_activity_at' => now(),
        ];
    }
}
