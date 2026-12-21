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
        Schema::create('products', function (Blueprint $table): void {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->nullable()->index();
            $table->string('product_type')->default('simple');
            $table->string('brand')->nullable()->index();
            $table->string('seller')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('description')->nullable();
            $table->string('primary_image')->nullable();
            $table->json('additional_images')->nullable();
            $table->json('videos')->nullable();
            $table->string('variant_option')->nullable();
            $table->string('variant_value')->nullable();
            $table->json('tags')->nullable();
            $table->decimal('regular_price', 12, 2);
            $table->string('discount_type')->default('none');
            $table->decimal('discount_value', 12, 2)->default(0);
            $table->decimal('sale_price', 12, 2);
            $table->string('price_change_reason')->nullable();
            $table->string('sku')->nullable()->unique();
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
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
