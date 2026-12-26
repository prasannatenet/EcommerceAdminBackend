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
            $table->timestamp('phone_verified_at')->nullable();
            $table->string('country', 100)->nullable();
            $table->string('customer_role', 30)->default('Customer');
        });

        Schema::create('customer_otp_challenges', function (Blueprint $table): void {
            $table->id();
            $table->string('phone', 32)->index();
            $table->string('token_hash', 64)->unique();
            $table->string('code_hash');
            $table->string('name')->nullable();
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('expires_at');
            $table->timestamp('consumed_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_otp_challenges');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['phone_verified_at', 'country', 'customer_role']);
        });
    }
};
