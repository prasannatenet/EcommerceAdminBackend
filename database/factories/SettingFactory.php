<?php

namespace Database\Factories;

use App\Models\Setting;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Setting>
 */
class SettingFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'scope' => 'admin:'.fake()->unique()->numberBetween(1, 100000),
            'key' => fake()->unique()->slug(2),
            'value' => fake()->word(),
        ];
    }
}
