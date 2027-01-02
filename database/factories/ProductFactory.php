<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(3, true);
        $price = fake()->randomFloat(2, 10, 500);

        return [
            'name' => $name,
            'slug' => str($name)->slug()->toString(),
            'category' => fake()->word(),
            'product_type' => 'simple',
            'regular_price' => $price,
            'discount_type' => 'none',
            'discount_value' => 0,
            'sale_price' => $price,
            'sku' => fake()->unique()->bothify('SKU-####'),
            'stock_quantity' => fake()->numberBetween(10, 100),
            'manage_stock' => true,
            'tags' => [],
            'status' => 'published',
        ];
    }
}
