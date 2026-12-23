<?php

namespace Database\Seeders;

use App\Models\PaymentProvider;
use Illuminate\Database\Seeder;

class PaymentProviderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        PaymentProvider::query()->firstOrCreate(['slug' => 'cod'], ['name' => 'Cash on Delivery', 'is_active' => true]);
        PaymentProvider::query()->firstOrCreate(['slug' => 'razorpay'], ['name' => 'Razorpay', 'is_active' => false]);
        PaymentProvider::query()->firstOrCreate(['slug' => 'stripe'], ['name' => 'Stripe', 'is_active' => false]);
        PaymentProvider::query()->firstOrCreate(['slug' => 'cashfree'], ['name' => 'Cashfree', 'is_active' => false]);
    }
}
