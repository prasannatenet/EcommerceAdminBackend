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
            $table->json('billing_address')->nullable();
            $table->decimal('combo_discount', 12, 2)->default(0);
            $table->decimal('coupon_discount', 12, 2)->default(0);
            $table->decimal('coins_discount', 12, 2)->default(0);
            $table->decimal('shipping_charge', 12, 2)->default(0);
            $table->string('coupon_code')->nullable();
            $table->unsignedBigInteger('coins_redeemed')->default(0);
            $table->text('cancellation_reason')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamp('delivered_at')->nullable();
            $table->timestamp('invoice_queued_at')->nullable();
        });

        Schema::create('shipments', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->string('partner');
            $table->string('tracking_number')->nullable();
            $table->text('tracking_url')->nullable();
            $table->string('status', 30)->default('pending');
            $table->string('awb')->nullable();
            $table->string('provider_shipment_id')->nullable();
            $table->text('label_url')->nullable();
            $table->timestamps();
            $table->index(['order_id', 'status']);
        });

        Schema::create('shipment_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('shipment_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30);
            $table->string('description')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();
        });

        Schema::create('return_requests', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('status', 30)->default('requested');
            $table->string('payout_method', 30);
            $table->text('payout_details')->nullable();
            $table->text('reason');
            $table->timestamps();
            $table->index(['order_id', 'status']);
        });

        Schema::create('return_request_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('return_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_item_id')->constrained()->cascadeOnDelete();
            $table->unsignedInteger('quantity');
            $table->unique(['return_request_id', 'order_item_id']);
        });

        Schema::table('refunds', function (Blueprint $table): void {
            $table->foreignId('return_request_id')->nullable()->constrained()->nullOnDelete();
        });

        Schema::create('order_coin_redemptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->unsignedBigInteger('coins');
            $table->timestamp('restored_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_coin_redemptions');
        Schema::table('refunds', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('return_request_id');
        });
        Schema::dropIfExists('return_request_items');
        Schema::dropIfExists('return_requests');
        Schema::dropIfExists('shipment_events');
        Schema::dropIfExists('shipments');
        Schema::table('orders', function (Blueprint $table): void {
            $table->dropColumn([
                'billing_address', 'combo_discount', 'coupon_discount', 'coins_discount',
                'shipping_charge', 'coupon_code', 'coins_redeemed', 'cancellation_reason',
                'cancelled_at', 'delivered_at', 'invoice_queued_at',
            ]);
        });
    }
};
