<?php

namespace Database\Factories;

use App\Models\CustomerEvent;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<CustomerEvent>
 */
class CustomerEventFactory extends Factory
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
            'event_type' => 'login',
            'session_id' => fake()->uuid(),
            'occurred_at' => now(),
        ];
    }
}
