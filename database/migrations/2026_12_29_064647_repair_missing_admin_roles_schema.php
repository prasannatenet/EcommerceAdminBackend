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
        if (! Schema::hasTable('admin_roles')) {
            Schema::create('admin_roles', function (Blueprint $table): void {
                $table->id();
                $table->string('name')->unique();
                $table->json('permissions');
                $table->timestamps();
            });
        }

        if (Schema::hasTable('admins') && ! Schema::hasColumn('admins', 'admin_role_id')) {
            Schema::table('admins', function (Blueprint $table): void {
                $table->foreignId('admin_role_id')->nullable()->constrained('admin_roles')->restrictOnDelete();
            });
        } elseif (Schema::hasTable('admins') && collect(Schema::getForeignKeys('admins'))->doesntContain(
            fn (array $foreignKey): bool => $foreignKey['columns'] === ['admin_role_id']
        )) {
            Schema::table('admins', function (Blueprint $table): void {
                $table->foreign('admin_role_id')->references('id')->on('admin_roles')->restrictOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep role assignments and permissions so rollback cannot remove access data.
    }
};
