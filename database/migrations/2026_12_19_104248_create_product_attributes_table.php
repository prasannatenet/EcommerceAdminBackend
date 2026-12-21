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
        Schema::create('product_attributes', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 100)->unique();
            $table->json('options');
            $table->text('description')->nullable();
            $table->string('status')->default('published')->index();
            $table->foreignId('created_by')->nullable()->constrained('admins')->nullOnDelete();
            $table->timestamps();
        });

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'variant_option')) {
            $optionNames = DB::table('products')->whereNotNull('variant_option')->distinct()->pluck('variant_option');
            $seenNames = [];
            $defaultAdminId = Schema::hasTable('admins') ? DB::table('admins')->orderBy('id')->value('id') : null;

            foreach ($optionNames as $optionName) {
                $name = trim((string) $optionName);
                $normalizedName = mb_strtolower($name);

                if ($name === '' || isset($seenNames[$normalizedName])) {
                    continue;
                }

                $seenNames[$normalizedName] = true;
                $options = DB::table('products')->whereRaw('LOWER(TRIM(variant_option)) = ?', [$normalizedName])->pluck('variant_value')
                    ->map(fn (?string $value): string => trim((string) $value))
                    ->filter()
                    ->unique(fn (string $value): string => mb_strtolower($value))
                    ->values()
                    ->all();

                if ($options === []) {
                    continue;
                }

                DB::table('product_attributes')->insert([
                    'name' => $name,
                    'options' => json_encode($options, JSON_THROW_ON_ERROR),
                    'status' => 'published',
                    'created_by' => $defaultAdminId,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_attributes');
    }
};
