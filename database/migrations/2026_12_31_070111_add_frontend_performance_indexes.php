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
        $this->addIndexIfMissing('products', ['status', 'category_id'], 'products_status_category_idx');
        $this->addIndexIfMissing('products', ['status', 'created_at'], 'products_status_created_idx');
        $this->addIndexIfMissing('categories', ['position', 'name'], 'categories_position_name_idx');
        $this->addIndexIfMissing('sliders', ['status', 'sort_order'], 'sliders_status_sort_idx');
        $this->addIndexIfMissing('product_reviews', ['product_id', 'created_at'], 'product_reviews_product_created_idx');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $this->dropIndexIfExists('products', 'products_status_category_idx');
        $this->dropIndexIfExists('products', 'products_status_created_idx');
        $this->dropIndexIfExists('categories', 'categories_position_name_idx');
        $this->dropIndexIfExists('sliders', 'sliders_status_sort_idx');
        $this->dropIndexIfExists('product_reviews', 'product_reviews_product_created_idx');
    }

    /**
     * @param  array<int, string>  $columns
     */
    private function addIndexIfMissing(string $table, array $columns, string $indexName): void
    {
        if (! Schema::hasTable($table)) {
            return;
        }

        foreach ($columns as $column) {
            if (! Schema::hasColumn($table, $column)) {
                return;
            }
        }

        if (Schema::hasIndex($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($columns, $indexName): void {
            $blueprint->index($columns, $indexName);
        });
    }

    private function dropIndexIfExists(string $table, string $indexName): void
    {
        if (! Schema::hasTable($table) || ! Schema::hasIndex($table, $indexName)) {
            return;
        }

        Schema::table($table, function (Blueprint $blueprint) use ($indexName): void {
            $blueprint->dropIndex($indexName);
        });
    }
};
