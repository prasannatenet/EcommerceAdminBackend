<?php

namespace Database\Seeders;

use App\Models\CustomerEvent;
use Illuminate\Database\Seeder;

class CustomerEventSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        CustomerEvent::factory()->count(10)->create();
    }
}
