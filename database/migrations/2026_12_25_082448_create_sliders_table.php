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
        if (Schema::hasTable('sliders')) {
            return;
        }

        Schema::create('sliders', function (Blueprint $table): void {
            $table->id();
            $table->string('slider_name');
            $table->string('desktop_image');
            $table->string('mobile_image');
            $table->string('image_link', 2048)->nullable();
            $table->string('title')->nullable();
            $table->string('subtitle')->nullable();
            $table->text('description')->nullable();
            $table->string('button_1')->nullable();
            $table->string('button_1_link', 2048)->nullable();
            $table->string('button_2')->nullable();
            $table->string('button_2_link', 2048)->nullable();
            $table->unsignedInteger('sort_order')->default(0);
            $table->string('status', 20)->default('inactive');
            $table->timestamps();
            $table->index(['status', 'sort_order', 'id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('sliders', 'desktop_image')) {
            Schema::dropIfExists('sliders');
        }
    }
};
