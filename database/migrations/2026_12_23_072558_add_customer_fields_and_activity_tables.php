<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('phone', 32)->nullable()->unique();
            $table->boolean('is_active')->default(true);
            $table->string('registration_source', 20)->nullable();
            $table->timestamp('last_login_at')->nullable();
        });

        Schema::create('cart_sessions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_id')->nullable()->index();
            $table->string('status', 20)->default('active')->index();
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->decimal('discount', 12, 2)->default(0);
            $table->decimal('total', 12, 2)->default(0);
            $table->timestamp('started_at')->nullable();
            $table->timestamp('last_activity_at')->nullable();
            $table->timestamp('checkout_started_at')->nullable();
            $table->timestamp('abandoned_at')->nullable();
            $table->timestamp('converted_at')->nullable();
            $table->string('order_reference')->nullable();
            $table->timestamps();
        });

        Schema::create('cart_session_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('cart_session_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('combo_id')->nullable()->constrained()->nullOnDelete();
            $table->string('variation')->nullable();
            $table->string('product_name');
            $table->string('sku')->nullable();
            $table->unsignedInteger('quantity');
            $table->decimal('unit_price', 12, 2);
            $table->decimal('line_total', 12, 2);
            $table->timestamp('added_at');
            $table->timestamp('removed_at')->nullable();
            $table->timestamps();
        });

        Schema::create('customer_events', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('cart_session_id')->nullable()->constrained()->nullOnDelete();
            $table->string('order_reference')->nullable();
            $table->string('event_type', 50);
            $table->unsignedInteger('quantity')->nullable();
            $table->decimal('price', 12, 2)->nullable();
            $table->decimal('total', 12, 2)->nullable();
            $table->json('properties')->nullable();
            $table->string('session_id')->nullable();
            $table->timestamp('occurred_at');
            $table->timestamps();
            $table->index(['user_id', 'occurred_at']);
            $table->index(['event_type', 'occurred_at']);
        });

        Schema::create('customer_cart_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->string('variation_key')->default('');
            $table->unsignedInteger('quantity');
            $table->timestamps();
            $table->unique(['user_id', 'product_id', 'variation_key']);
        });

        Schema::create('customer_wishlist_items', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('product_id')->constrained()->cascadeOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'product_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customer_wishlist_items');
        Schema::dropIfExists('customer_cart_items');
        Schema::dropIfExists('customer_events');
        Schema::dropIfExists('cart_session_items');
        Schema::dropIfExists('cart_sessions');
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['phone', 'is_active', 'registration_source', 'last_login_at']);
        });
    }
};
