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
        if (! Schema::hasTable('orders')) {
            return;
        }

        $subtotalWasMissing = ! Schema::hasColumn('orders', 'subtotal');

        Schema::table('orders', function (Blueprint $table): void {
            if (! Schema::hasColumn('orders', 'currency')) {
                $table->string('currency', 3)->default('INR');
            }
            if (! Schema::hasColumn('orders', 'subtotal')) {
                $table->decimal('subtotal', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'combo_discount')) {
                $table->decimal('combo_discount', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'coupon_discount')) {
                $table->decimal('coupon_discount', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'coins_discount')) {
                $table->decimal('coins_discount', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'shipping_charge')) {
                $table->decimal('shipping_charge', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('orders', 'coupon_code')) {
                $table->string('coupon_code')->nullable();
            }
            if (! Schema::hasColumn('orders', 'coins_redeemed')) {
                $table->unsignedBigInteger('coins_redeemed')->default(0);
            }
            if (! Schema::hasColumn('orders', 'coupon_reward_coins')) {
                $table->unsignedBigInteger('coupon_reward_coins')->default(0);
            }
            if (! Schema::hasColumn('orders', 'coupon_reward_credited_at')) {
                $table->timestamp('coupon_reward_credited_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'customer_name')) {
                $table->string('customer_name')->nullable();
            }
            if (! Schema::hasColumn('orders', 'customer_email')) {
                $table->string('customer_email')->nullable();
            }
            if (! Schema::hasColumn('orders', 'customer_phone')) {
                $table->string('customer_phone', 32)->nullable();
            }
            if (! Schema::hasColumn('orders', 'gateway_session_id')) {
                $table->string('gateway_session_id')->nullable();
            }
            if (! Schema::hasColumn('orders', 'gateway_payment_id')) {
                $table->string('gateway_payment_id')->nullable();
            }
            if (! Schema::hasColumn('orders', 'cancellation_reason')) {
                $table->text('cancellation_reason')->nullable();
            }
            if (! Schema::hasColumn('orders', 'delivered_at')) {
                $table->timestamp('delivered_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'invoice_queued_at')) {
                $table->timestamp('invoice_queued_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'stock_deducted_at')) {
                $table->timestamp('stock_deducted_at')->nullable();
            }
            if (! Schema::hasColumn('orders', 'inventory_restocked_at')) {
                $table->timestamp('inventory_restocked_at')->nullable();
            }
        });

        if ($subtotalWasMissing) {
            DB::table('orders')->where('subtotal', 0)->where('total', '>', 0)->update(['subtotal' => DB::raw('total')]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep repaired order columns to avoid removing existing order data.
    }
};
