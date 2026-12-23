<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('payment_providers', function (Blueprint $table): void {
            $table->string('environment', 10)->default('test');
        });

        DB::table('payment_providers')->insertOrIgnore([
            ['name' => 'Stripe', 'slug' => 'stripe', 'is_active' => false, 'environment' => 'test', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Cashfree', 'slug' => 'cashfree', 'is_active' => false, 'environment' => 'test', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('payment_providers', function (Blueprint $table): void {
            $table->dropColumn('environment');
        });
    }
};
