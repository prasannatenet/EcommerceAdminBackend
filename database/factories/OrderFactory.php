<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\PaymentProvider;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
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
            'payment_provider_id' => PaymentProvider::factory(),
            'checkout_token' => (string) Str::uuid(),
            'status' => 'pending',
            'payment_status' => 'pending',
            'subtotal' => '100.00',
            'total' => '100.00',
            'customer_name' => fake()->name(),
            'customer_email' => fake()->safeEmail(),
            'customer_phone' => fake()->numerify('##########'),
            'shipping_address' => ['line1' => fake()->streetAddress(), 'city' => fake()->city()],
        ];
    }
}
