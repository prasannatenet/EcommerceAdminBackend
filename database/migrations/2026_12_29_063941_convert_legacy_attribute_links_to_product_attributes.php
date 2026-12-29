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
        if (Schema::hasTable('product_attributes') && ! Schema::hasColumn('product_attributes', 'name')) {
            $productAttributeForeignKey = collect(Schema::getForeignKeys('products'))
                ->first(fn (array $foreignKey): bool => $foreignKey['columns'] === ['product_attribute_id']);

            if ($productAttributeForeignKey !== null) {
                Schema::table('products', function (Blueprint $table) use ($productAttributeForeignKey): void {
                    $table->dropForeign($productAttributeForeignKey['name']);
                });
            }

            Schema::rename('product_attributes', 'legacy_product_attribute_links');
        }

        if (! Schema::hasTable('product_attributes')) {
            Schema::create('product_attributes', function (Blueprint $table): void {
                $table->id();
                $table->string('name', 100)->unique();
                $table->json('options');
                $table->text('description')->nullable();
                $table->string('status')->default('published')->index();
                $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
                $table->timestamps();
            });
        }

        if (! Schema::hasColumn('products', 'product_attribute_id')) {
            Schema::table('products', function (Blueprint $table): void {
                $table->foreignId('product_attribute_id')->nullable()->constrained('product_attributes')->nullOnDelete();
            });
        } elseif (collect(Schema::getForeignKeys('products'))->doesntContain(
            fn (array $foreignKey): bool => $foreignKey['columns'] === ['product_attribute_id']
        )) {
            Schema::table('products', function (Blueprint $table): void {
                $table->foreign('product_attribute_id')->references('id')->on('product_attributes')->nullOnDelete();
            });
        }

        if (Schema::hasTable('attributes') && Schema::hasColumn('attributes', 'name')) {
            foreach (DB::table('attributes')->orderBy('id')->get() as $attribute) {
                $options = Schema::hasTable('attribute_values')
                    ? DB::table('attribute_values')->where('attribute_id', $attribute->id)->orderBy('position')->pluck('value')
                        ->map(fn (mixed $value): string => trim((string) $value))
                        ->filter()
                        ->unique(fn (string $value): string => mb_strtolower($value))
                        ->values()
                        ->all()
                    : [];

                DB::table('product_attributes')->insertOrIgnore([
                    'id' => $attribute->id,
                    'name' => $attribute->name,
                    'options' => json_encode($options, JSON_THROW_ON_ERROR),
                    'description' => null,
                    'status' => ($attribute->is_active ?? true) ? 'published' : 'draft',
                    'created_by' => null,
                    'created_at' => $attribute->created_at ?? now(),
                    'updated_at' => $attribute->updated_at ?? now(),
                ]);
            }
        }

        if (Schema::hasColumn('products', 'variant_option')) {
            DB::table('products')->whereNull('product_attribute_id')->whereNotNull('variant_option')
                ->orderBy('id')->chunkById(100, function ($products): void {
                    foreach ($products as $product) {
                        $name = trim((string) $product->variant_option);

                        if ($name === '') {
                            continue;
                        }

                        $attributeId = DB::table('product_attributes')
                            ->whereRaw('LOWER(name) = ?', [mb_strtolower($name)])
                            ->value('id');

                        if ($attributeId !== null) {
                            DB::table('products')->where('id', $product->id)->update(['product_attribute_id' => $attributeId]);
                        }
                    }
                });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep copied attribute definitions and legacy links to avoid losing catalog data.
    }
};
