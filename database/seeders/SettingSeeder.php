<?php

namespace Database\Seeders;

use App\Models\Setting;
use Illuminate\Database\Seeder;

class SettingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        foreach (['monday', 'tuesday', 'wednesday', 'thursday', 'friday', 'saturday', 'sunday'] as $day) {
            Setting::query()->firstOrCreate(['scope' => 'shop', 'key' => "hours_{$day}_open"], ['value' => '1']);
            Setting::query()->firstOrCreate(['scope' => 'shop', 'key' => "hours_{$day}_start"], ['value' => '09:00']);
            Setting::query()->firstOrCreate(['scope' => 'shop', 'key' => "hours_{$day}_end"], ['value' => '18:00']);
        }
    }
}
