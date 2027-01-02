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
        if (Schema::hasColumn('categories', 'slug')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table): void {
            $table->string('slug')->nullable()->unique();
        });

        foreach (DB::table('categories')->select('id', 'name')->orderBy('id')->cursor() as $category) {
            $baseSlug = Str::slug($category->name) ?: 'category-'.$category->id;
            $slug = $baseSlug;
            $suffix = 2;
            while (DB::table('categories')->where('slug', $slug)->exists()) {
                $slug = $baseSlug.'-'.$suffix++;
            }
            DB::table('categories')->where('id', $category->id)->update(['slug' => $slug]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Existing databases may have had this column before the migration ran.
    }
};
