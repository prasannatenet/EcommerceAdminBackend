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
        Schema::table('combos', function (Blueprint $table) {
            if (! Schema::hasColumn('combos', 'name')) {
                $table->string('name')->nullable();
            }
            if (! Schema::hasColumn('combos', 'slug')) {
                $table->string('slug')->nullable();
            }
            if (! Schema::hasColumn('combos', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('combos', 'discount_type')) {
                $table->string('discount_type')->nullable();
            }
            if (! Schema::hasColumn('combos', 'discount_value')) {
                $table->decimal('discount_value', 12, 2)->default(0);
            }
            if (! Schema::hasColumn('combos', 'starts_at')) {
                $table->timestamp('starts_at')->nullable();
            }
            if (! Schema::hasColumn('combos', 'expires_at')) {
                $table->timestamp('expires_at')->nullable();
            }
            if (! Schema::hasColumn('combos', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
        });

        if (! Schema::hasTable('combo_product')) {
            Schema::create('combo_product', function (Blueprint $table) {
                $table->foreignId('combo_id')->constrained()->cascadeOnDelete();
                $table->foreignId('product_id')->constrained()->cascadeOnDelete();
                $table->unsignedInteger('position')->default(0);

                $table->primary(['combo_id', 'product_id']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('combo_product');
    }
};
