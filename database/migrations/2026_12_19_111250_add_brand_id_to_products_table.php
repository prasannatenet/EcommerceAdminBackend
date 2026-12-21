<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->foreignId('brand_id')->nullable()->after('brand')->constrained('brands')->nullOnDelete();
        });

        $brandIds = [];
        $products = DB::table('products')->whereNotNull('brand')->where('brand', '!=', '')->orderBy('id')->get(['id', 'brand']);
        foreach ($products as $product) {
            $name = trim($product->brand);
            if ($name === '') {
                continue;
            }

            $key = mb_strtolower($name);
            if (! isset($brandIds[$key])) {
                $existingBrandId = DB::table('brands')->whereRaw('LOWER(name) = ?', [$key])->value('id');
                if ($existingBrandId !== null) {
                    $brandIds[$key] = $existingBrandId;
                } else {
                    $baseSlug = Str::slug($name) ?: "brand-{$product->id}";
                    $slug = $baseSlug;
                    $suffix = 2;
                    while (DB::table('brands')->where('slug', $slug)->exists()) {
                        $slug = "{$baseSlug}-{$suffix}";
                        $suffix++;
                    }
                    $brandIds[$key] = DB::table('brands')->insertGetId([
                        'name' => $name,
                        'slug' => $slug,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            DB::table('products')->where('id', $product->id)->update(['brand_id' => $brandIds[$key]]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('brand_id');
        });
    }
};
