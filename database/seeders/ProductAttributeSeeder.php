<?php

namespace Database\Seeders;

use App\Models\ProductAttribute;
use Illuminate\Database\Seeder;

class ProductAttributeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach ([
            'Color' => ['Black', 'White', 'Blue', 'Green', 'Red'],
            'Size' => ['XS', 'S', 'M', 'L', 'XL'],
        ] as $name => $options) {
            ProductAttribute::query()->firstOrCreate(
                ['name' => $name],
                ['options' => $options, 'status' => 'published'],
            );
        }
    }
}
