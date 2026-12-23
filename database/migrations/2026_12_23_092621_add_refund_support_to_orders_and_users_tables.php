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
            $table->decimal('refunded_total', 12, 2)->default(0);
            $table->string('refund_status', 30)->default('none');
            $table->timestamp('inventory_restocked_at')->nullable();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->unsignedBigInteger('gehna_coins')->default(0);
        });

        Schema::create('refunds', function (Blueprint $table): void {
            $table->id();
            $table->uuid('uuid')->unique();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('payment_transaction_id')->nullable()->constrained('payment_transactions')->nullOnDelete();
            $table->foreignId('requested_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->foreignId('processed_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->string('method', 20);
            $table->string('status', 20)->index();
            $table->decimal('amount', 12, 2);
            $table->string('currency', 3)->default('INR');
            $table->string('gateway_payment_id')->nullable();
            $table->string('gateway_refund_id')->nullable()->unique();
            $table->string('receipt')->nullable()->unique();
            $table->json('payload')->nullable();
            $table->text('reason');
            $table->unsignedBigInteger('coins_credited')->default(0);
            $table->timestamp('processed_at')->nullable();
            $table->timestamp('credit_note_sent_at')->nullable();
            $table->timestamps();

            $table->index(['order_id', 'status']);
        });

        Schema::create('gehna_coin_transactions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('refund_id')->unique()->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('coins');
            $table->unsignedBigInteger('balance_after');
            $table->string('type', 20)->default('credit');
            $table->string('description');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('gehna_coin_transactions');
        Schema::dropIfExists('refunds');

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('gehna_coins');
        });

        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn(['refunded_total', 'refund_status', 'inventory_restocked_at']);
        });
    }
};
