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
        if (! Schema::hasColumn('coupons', 'title')) {
            Schema::table('coupons', function (Blueprint $table): void {
                $table->string('title')->nullable()->after('id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('coupons', 'title')) {
            Schema::table('coupons', function (Blueprint $table): void {
                $table->dropColumn('title');
            });
        }
    }
};
