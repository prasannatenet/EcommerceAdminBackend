<?php

namespace Database\Seeders;

use App\Models\CartSessionItem;
use Illuminate\Database\Seeder;

class CartSessionItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CartSessionItem::factory()->count(3)->create();
    }
}
