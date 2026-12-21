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
        Schema::table('products', function (Blueprint $table): void {
            $table->foreignId('product_attribute_id')->nullable()->after('variant_option')
                ->constrained('product_attributes')->nullOnDelete();
        });

        DB::table('products')->whereNotNull('variant_option')->orderBy('id')->get(['id', 'variant_option'])->each(function (object $product): void {
            $attributeId = DB::table('product_attributes')->whereRaw('LOWER(name) = ?', [mb_strtolower(trim($product->variant_option))])->value('id');

            if ($attributeId !== null) {
                DB::table('products')->where('id', $product->id)->update(['product_attribute_id' => $attributeId]);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('product_attribute_id');
        });
    }
};
