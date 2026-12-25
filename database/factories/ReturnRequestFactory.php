<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\ReturnRequest;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ReturnRequest>
 */
class ReturnRequestFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'user_id' => fn (array $attributes): int => Order::query()->findOrFail($attributes['order_id'])->user_id,
            'status' => 'requested',
            'payout_method' => 'gehna_coins',
            'reason' => fake()->sentence(),
        ];
    }
}
