<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('country_code', 5)->nullable();
        });
        Schema::table('customer_otp_challenges', function (Blueprint $table): void {
            $table->string('country_code', 5)->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('customer_otp_challenges', function (Blueprint $table): void {
            $table->dropColumn('country_code');
        });
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('country_code');
        });
    }
};
