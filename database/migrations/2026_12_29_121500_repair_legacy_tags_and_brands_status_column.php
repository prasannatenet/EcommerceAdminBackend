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
        if (Schema::hasTable('tags') && ! Schema::hasColumn('tags', 'status')) {
            Schema::table('tags', function (Blueprint $table): void {
                $table->string('status')->default('published')->index();
            });
        }

        if (Schema::hasTable('brands') && ! Schema::hasColumn('brands', 'status')) {
            Schema::table('brands', function (Blueprint $table): void {
                $table->string('status')->default('published')->index();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('tags') && Schema::hasColumn('tags', 'status')) {
            Schema::table('tags', function (Blueprint $table): void {
                $table->dropIndex(['status']);
                $table->dropColumn('status');
            });
        }

        if (Schema::hasTable('brands') && Schema::hasColumn('brands', 'status')) {
            Schema::table('brands', function (Blueprint $table): void {
                $table->dropIndex(['status']);
                $table->dropColumn('status');
            });
        }
    }
};
