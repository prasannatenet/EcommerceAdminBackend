<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * @var array<int, string>
     */
    private const LEGACY_MIGRATIONS = [
        '2026_12_19_072757_create_products_table',
        '2026_12_19_074521_add_variants_to_products_table',
        '2026_12_19_091817_create_categories_table',
        '2026_12_19_091818_add_category_id_to_products_table',
        '2026_12_19_104248_create_product_attributes_table',
        '2026_12_19_104402_add_product_attribute_id_to_products_table',
        '2026_12_19_105902_create_tags_table',
        '2026_12_19_105905_create_product_tag_table',
        '2026_12_19_111218_create_brands_table',
        '2026_12_19_111250_add_brand_id_to_products_table',
        '2026_12_21_042944_create_product_reviews_table',
        '2026_12_21_123700_add_variant_groups_to_products_table',
        '2026_12_23_043106_create_coupons_table',
        '2026_12_23_060000_create_combos_and_combo_product_tables',
        '2026_12_23_072558_add_customer_fields_and_activity_tables',
        '2026_12_23_082842_create_payment_providers_table',
        '2026_12_23_084702_create_orders_table',
        '2026_12_23_084704_create_payment_transactions_table',
        '2026_12_23_084705_create_order_items_table',
        '2026_12_23_092621_add_refund_support_to_orders_and_users_tables',
        '2026_12_23_101148_add_payout_integration_fields_to_payment_providers_users_and_refunds',
        '2026_12_23_122528_create_settings_table',
        '2026_12_24_061311_add_order_fulfillment_fields_and_returns',
        '2026_12_24_065557_add_coupon_reward_to_orders_table',
        '2026_12_24_113302_add_seo_fields_to_products_table',
        '2026_12_24_113818_create_product_seo_slug_redirects_table',
        '2026_12_25_043743_create_delivery_partners_table',
        '2026_12_25_081405_add_title_name_to_products_table',
        '2026_12_25_105414_create_faqs_table',
        '2026_12_25_105415_create_testimonials_table',
        '2026_12_26_070438_create_admin_roles_and_assign_admins',
    ];

    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('shipment_events')) {
            Schema::create('shipment_events', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('shipment_id')->constrained()->cascadeOnDelete();
                $table->string('status', 30);
                $table->string('description')->nullable();
                $table->timestamp('occurred_at');
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_coin_redemptions')) {
            Schema::create('order_coin_redemptions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('coins');
                $table->timestamp('restored_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('order_coin_rewards')) {
            Schema::create('order_coin_rewards', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('order_id')->unique()->constrained()->cascadeOnDelete();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('coins');
                $table->unsignedBigInteger('balance_after');
                $table->timestamps();
            });
        }

        $existing = DB::table('migrations')->pluck('migration')->all();
        $missing = array_values(array_diff(self::LEGACY_MIGRATIONS, $existing));

        if ($missing !== []) {
            $nextBatch = ((int) DB::table('migrations')->max('batch')) + 1;

            DB::table('migrations')->insert(array_map(
                fn (string $migration): array => [
                    'migration' => $migration,
                    'batch' => $nextBatch,
                ],
                $missing
            ));
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Intentionally left as a no-op to protect existing legacy schema and data.
    }
};
