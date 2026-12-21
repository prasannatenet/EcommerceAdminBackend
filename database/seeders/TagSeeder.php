<?php

namespace Database\Seeders;

use App\Models\Tag;
use Illuminate\Database\Seeder;

class TagSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['Featured', 'New Arrival', 'Best Seller'] as $name) {
            Tag::query()->firstOrCreate(['name' => $name], ['status' => 'published']);
        }
    }
}
