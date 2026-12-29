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
        if (! Schema::hasTable('sliders')) {
            return;
        }

        $hasLegacySchema = Schema::hasColumn('sliders', 'image_path');

        Schema::table('sliders', function (Blueprint $table): void {
            if (! Schema::hasColumn('sliders', 'slider_name')) {
                $table->string('slider_name')->default('Slider');
            }
            if (! Schema::hasColumn('sliders', 'desktop_image')) {
                $table->string('desktop_image')->nullable();
            }
            if (! Schema::hasColumn('sliders', 'mobile_image')) {
                $table->string('mobile_image')->nullable();
            }
            if (! Schema::hasColumn('sliders', 'image_link')) {
                $table->string('image_link', 2048)->nullable();
            }
            if (! Schema::hasColumn('sliders', 'subtitle')) {
                $table->string('subtitle')->nullable();
            }
            if (! Schema::hasColumn('sliders', 'description')) {
                $table->text('description')->nullable();
            }
            if (! Schema::hasColumn('sliders', 'button_1')) {
                $table->string('button_1')->nullable();
            }
            if (! Schema::hasColumn('sliders', 'button_1_link')) {
                $table->string('button_1_link', 2048)->nullable();
            }
            if (! Schema::hasColumn('sliders', 'button_2')) {
                $table->string('button_2')->nullable();
            }
            if (! Schema::hasColumn('sliders', 'button_2_link')) {
                $table->string('button_2_link', 2048)->nullable();
            }
            if (! Schema::hasColumn('sliders', 'status')) {
                $table->string('status', 20)->default('inactive');
            }
        });

        DB::table('sliders')->whereNull('slider_name')->update(['slider_name' => 'Slider']);

        if ($hasLegacySchema) {
            DB::table('sliders')->update([
                'slider_name' => DB::raw("CONCAT('Slider ', id)"),
                'desktop_image' => DB::raw('image_path'),
                'mobile_image' => DB::raw('image_path'),
                'subtitle' => DB::raw('subheading'),
                'button_1' => DB::raw('button_text'),
                'button_1_link' => DB::raw('button_link'),
                'status' => DB::raw("CASE WHEN is_active = 1 THEN 'active' ELSE 'inactive' END"),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasColumn('sliders', 'image_path')) {
            return;
        }

        DB::table('sliders')->update([
            'image_path' => DB::raw('COALESCE(desktop_image, mobile_image, image_path)'),
            'subheading' => DB::raw('subtitle'),
            'button_text' => DB::raw('button_1'),
            'button_link' => DB::raw('button_1_link'),
            'is_active' => DB::raw("CASE WHEN status = 'active' THEN 1 ELSE 0 END"),
        ]);

        Schema::table('sliders', function (Blueprint $table): void {
            $table->dropColumn([
                'slider_name', 'desktop_image', 'mobile_image', 'image_link', 'subtitle', 'description',
                'button_1', 'button_1_link', 'button_2', 'button_2_link', 'status',
            ]);
        });
    }
};
