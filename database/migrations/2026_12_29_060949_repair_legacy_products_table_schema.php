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
        if (! Schema::hasTable('products')) {
            Schema::create('products', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('title_name')->nullable();
                $table->string('slug')->unique();
                $table->string('category')->nullable()->index();
                $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete();
                $table->string('product_type')->default('simple');
                $table->string('brand')->nullable()->index();
                $table->foreignId('brand_id')->nullable()->constrained('brands')->nullOnDelete();
                $table->string('seller')->nullable();
                $table->text('short_description')->nullable();
                $table->longText('description')->nullable();
                $table->string('primary_image')->nullable();
                $table->json('additional_images')->nullable();
                $table->json('videos')->nullable();
                $table->string('variant_option')->nullable();
                $table->foreignId('product_attribute_id')->nullable()->constrained('product_attributes')->nullOnDelete();
                $table->string('variant_value')->nullable();
                $table->json('variants')->nullable();
                $table->json('variant_groups')->nullable();
                $table->json('tags')->nullable();
                $table->decimal('regular_price', 12, 2)->default(0);
                $table->string('discount_type')->default('none');
                $table->decimal('discount_value', 12, 2)->default(0);
                $table->decimal('sale_price', 12, 2)->default(0);
                $table->string('price_change_reason')->nullable();
                $table->string('sku')->nullable();
                $table->unsignedInteger('stock_quantity')->default(0);
                $table->boolean('manage_stock')->default(false);
                $table->decimal('weight', 10, 2)->nullable();
                $table->unsignedSmallInteger('return_days')->nullable();
                $table->unsignedSmallInteger('exchange_days')->nullable();
                $table->string('upsell_search')->nullable();
                $table->string('cross_sell_category')->nullable();
                $table->string('cross_sell_search')->nullable();
                $table->string('discount_title')->nullable();
                $table->decimal('promotional_discount_price', 12, 2)->nullable();
                $table->string('discount_duration')->nullable();
                $table->string('status')->default('published')->index();
                $table->string('meta_title')->nullable();
                $table->text('meta_description')->nullable();
                $table->text('meta_keywords')->nullable();
                $table->string('seo_slug')->nullable();
                $table->string('canonical_url', 2048)->nullable();
                $table->string('meta_robots')->default('index, follow');
                $table->string('focus_keyword')->nullable();
                $table->text('secondary_keywords')->nullable();
                $table->string('og_title')->nullable();
                $table->text('og_description')->nullable();
                $table->string('og_image')->nullable();
                $table->string('twitter_title')->nullable();
                $table->text('twitter_description')->nullable();
                $table->string('twitter_image')->nullable();
                $table->string('image_alt_text')->nullable();
                $table->timestamps();
            });

            return;
        }

        $stockQuantityWasMissing = ! Schema::hasColumn('products', 'stock_quantity');
        $regularPriceWasMissing = ! Schema::hasColumn('products', 'regular_price');
        $statusWasMissing = ! Schema::hasColumn('products', 'status');

        Schema::table('products', function (Blueprint $table): void {
            if (! Schema::hasColumn('products', 'title_name')) {
                $table->string('title_name')->nullable();
            }
            if (! Schema::hasColumn('products', 'category')) {
                $table->string('category')->nullable();
            }
            if (! Schema::hasColumn('products', 'brand')) {
                $table->string('brand')->nullable();
            }
            if (! Schema::hasColumn('products', 'seller')) {
                $table->string('seller')->nullable();
            }
            if (! Schema::hasColumn('products', 'additional_images')) {
                $table->json('additional_images')->nullable();
            }
            if (! Schema::hasColumn('products', 'videos')) {
                $table->json('videos')->nullable();
            }
            if (! Schema::hasColumn('products', 'variant_option')) {
                $table->string('variant_option')->nullable();
            }
            if (! Schema::hasColumn('products', 'product_attribute_id')) {
                $table->foreignId('product_attribute_id')->nullable()->constrained('product_attributes')->nullOnDelete();
            }
            if (! Schema::hasColumn('products', 'variant_value')) {
                $table->string('variant_value')->nullable();
            }
            if (! Schema::hasColumn('products', 'variants')) {
                $table->json('variants')->nullable();
            }
            if (! Schema::hasColumn('products', 'variant_groups')) {
                $table->json('variant_groups')->nullable();
            }
            if (! Schema::hasColumn('products', 'tags')) {
                $table->json('tags')->nullable();
            }
            if (! Schema::hasColumn('products', 'regular_price')) {
                $table->decimal('regular_price', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('products', 'price_change_reason')) {
                $table->string('price_change_reason')->nullable();
            }
            if (! Schema::hasColumn('products', 'stock_quantity')) {
                $table->unsignedInteger('stock_quantity')->default(0);
            }
            if (! Schema::hasColumn('products', 'return_days')) {
                $table->unsignedSmallInteger('return_days')->nullable();
            }
            if (! Schema::hasColumn('products', 'exchange_days')) {
                $table->unsignedSmallInteger('exchange_days')->nullable();
            }
            if (! Schema::hasColumn('products', 'upsell_search')) {
                $table->string('upsell_search')->nullable();
            }
            if (! Schema::hasColumn('products', 'cross_sell_category')) {
                $table->string('cross_sell_category')->nullable();
            }
            if (! Schema::hasColumn('products', 'cross_sell_search')) {
                $table->string('cross_sell_search')->nullable();
            }
            if (! Schema::hasColumn('products', 'discount_title')) {
                $table->string('discount_title')->nullable();
            }
            if (! Schema::hasColumn('products', 'promotional_discount_price')) {
                $table->decimal('promotional_discount_price', 12, 2)->nullable();
            }
            if (! Schema::hasColumn('products', 'discount_duration')) {
                $table->string('discount_duration')->nullable();
            }
            if (! Schema::hasColumn('products', 'status')) {
                $table->string('status')->default('published')->index();
            }
            if (! Schema::hasColumn('products', 'meta_title')) {
                $table->string('meta_title')->nullable();
            }
            if (! Schema::hasColumn('products', 'meta_description')) {
                $table->text('meta_description')->nullable();
            }
            if (! Schema::hasColumn('products', 'meta_keywords')) {
                $table->text('meta_keywords')->nullable();
            }
            if (! Schema::hasColumn('products', 'seo_slug')) {
                $table->string('seo_slug')->nullable();
            }
            if (! Schema::hasColumn('products', 'canonical_url')) {
                $table->string('canonical_url', 2048)->nullable();
            }
            if (! Schema::hasColumn('products', 'meta_robots')) {
                $table->string('meta_robots')->default('index, follow');
            }
            if (! Schema::hasColumn('products', 'focus_keyword')) {
                $table->string('focus_keyword')->nullable();
            }
            if (! Schema::hasColumn('products', 'secondary_keywords')) {
                $table->text('secondary_keywords')->nullable();
            }
            if (! Schema::hasColumn('products', 'og_title')) {
                $table->string('og_title')->nullable();
            }
            if (! Schema::hasColumn('products', 'og_description')) {
                $table->text('og_description')->nullable();
            }
            if (! Schema::hasColumn('products', 'og_image')) {
                $table->string('og_image')->nullable();
            }
            if (! Schema::hasColumn('products', 'twitter_title')) {
                $table->string('twitter_title')->nullable();
            }
            if (! Schema::hasColumn('products', 'twitter_description')) {
                $table->text('twitter_description')->nullable();
            }
            if (! Schema::hasColumn('products', 'twitter_image')) {
                $table->string('twitter_image')->nullable();
            }
            if (! Schema::hasColumn('products', 'image_alt_text')) {
                $table->string('image_alt_text')->nullable();
            }
        });

        if ($stockQuantityWasMissing && Schema::hasColumn('products', 'stock')) {
            DB::table('products')->update(['stock_quantity' => DB::raw('COALESCE(stock, 0)')]);
        }

        if ($regularPriceWasMissing && Schema::hasColumn('products', 'base_price')) {
            DB::table('products')->update(['regular_price' => DB::raw('COALESCE(base_price, 0)')]);
        }

        if ($statusWasMissing && Schema::hasColumn('products', 'is_active')) {
            DB::table('products')->update([
                'status' => DB::raw("CASE WHEN is_active = 1 THEN 'published' ELSE 'draft' END"),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep repaired columns and copied legacy values to avoid data loss.
    }
};
