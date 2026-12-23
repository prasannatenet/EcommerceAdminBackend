<?php

namespace Database\Seeders;

use App\Models\CartSession;
use Illuminate\Database\Seeder;

class CartSessionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CartSession::factory()->count(3)->create();
    }
}
