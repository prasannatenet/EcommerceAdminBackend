<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('product_attributes') || ! Schema::hasTable('attribute_values')) {
            return;
        }

        foreach (DB::table('product_attributes')->orderBy('id')->get(['id', 'options']) as $attribute) {
            $options = DB::table('attribute_values')->where('attribute_id', $attribute->id)->orderBy('position')->pluck('value')
                ->flatMap(fn (mixed $value): array => explode(',', (string) $value))
                ->map(fn (string $value): string => trim($value))
                ->filter()
                ->unique(fn (string $value): string => mb_strtolower($value))
                ->values()
                ->all();

            if ($options !== []) {
                DB::table('product_attributes')->where('id', $attribute->id)->update([
                    'options' => json_encode($options, JSON_THROW_ON_ERROR),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep normalized options so the catalog remains usable after rollback.
    }
};
