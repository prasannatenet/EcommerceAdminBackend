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
        Schema::table('orders', function (Blueprint $table): void {
            $table->unsignedBigInteger('coupon_reward_coins')->default(0);
            $table->timestamp('coupon_reward_credited_at')->nullable();
        });
        Schema::create('order_coin_rewards', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('coins');
            $table->unsignedBigInteger('balance_after');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_coin_rewards');
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['coupon_reward_coins', 'coupon_reward_credited_at']);
        });
    }
};
