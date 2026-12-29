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
        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table): void {
                $table->id();
                $table->string('scope', 80);
                $table->string('key', 100);
                $table->text('value')->nullable();
                $table->timestamps();
                $table->unique(['scope', 'key']);
            });

            return;
        }

        if (! Schema::hasColumn('settings', 'scope')) {
            Schema::table('settings', function (Blueprint $table): void {
                $table->string('scope', 80)->default('shop')->after('id');
            });
        }

        if (Schema::hasColumn('settings', 'key')) {
            DB::table('settings')->whereNull('scope')->update(['scope' => 'shop']);
        }

        Schema::table('settings', function (Blueprint $table): void {
            $table->string('scope', 80)->default('shop')->change();
        });

        if (Schema::hasColumn('settings', 'key')) {
            $indexes = Schema::getIndexes('settings');
            $hasScopedUniqueIndex = collect($indexes)->contains(fn (array $index): bool => $index['unique'] && $index['columns'] === ['scope', 'key']
            );

            if (! $hasScopedUniqueIndex) {
                foreach ($indexes as $index) {
                    if ($index['unique'] && $index['columns'] === ['key']) {
                        Schema::table('settings', function (Blueprint $table) use ($index): void {
                            $table->dropUnique($index['name']);
                        });
                    }
                }

                Schema::table('settings', function (Blueprint $table): void {
                    $table->unique(['scope', 'key']);
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // The repaired schema may contain settings from the legacy table.
    }
};
