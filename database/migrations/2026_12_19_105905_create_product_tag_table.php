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
        Schema::create('product_tag', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tag_id')->constrained('tags')->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['product_id', 'tag_id']);
        });

        if (Schema::hasTable('products') && Schema::hasColumn('products', 'tags')) {
            $products = DB::table('products')->orderBy('id')->get(['id', 'tags']);
            $tagIds = [];
            $adminId = Schema::hasTable('admins') ? DB::table('admins')->orderBy('id')->value('id') : null;

            foreach ($products as $product) {
                $names = json_decode((string) $product->tags, true);
                if (! is_array($names)) {
                    continue;
                }

                foreach ($names as $name) {
                    if (! is_string($name) || trim($name) === '') {
                        continue;
                    }

                    $name = trim($name);
                    $key = mb_strtolower($name);
                    if (! isset($tagIds[$key])) {
                        $existingTag = DB::table('tags')->whereRaw('LOWER(name) = ?', [$key])->value('id');
                        $tagIds[$key] = $existingTag ?? DB::table('tags')->insertGetId([
                            'name' => $name,
                            'status' => 'published',
                            'created_by' => $adminId,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);
                    }

                    DB::table('product_tag')->insertOrIgnore([
                        'product_id' => $product->id,
                        'tag_id' => $tagIds[$key],
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_tag');
    }
};
