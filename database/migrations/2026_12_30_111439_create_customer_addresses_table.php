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
        Schema::create('customer_addresses', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('label', 80)->default('Home');
            $table->string('phone', 32)->nullable();
            $table->string('line1');
            $table->string('line2')->nullable();
            $table->string('city', 120);
            $table->string('state', 120);
            $table->string('postal_code', 20);
            $table->boolean('is_primary')->default(false);
            $table->timestamps();
            $table->index(['user_id', 'is_primary']);
        });

        $addressesByUser = [];
        foreach (DB::table('orders')->select(['id', 'user_id', 'shipping_address'])->orderByDesc('id')->cursor() as $order) {
            $address = is_array($order->shipping_address)
                ? $order->shipping_address
                : json_decode((string) $order->shipping_address, true);
            if (! is_array($address) || ! filled($address['line1'] ?? null)) {
                continue;
            }

            $userId = (int) $order->user_id;
            $addressesByUser[$userId] ??= [];
            $signature = implode('|', array_map('strval', [
                $address['line1'] ?? '',
                $address['line2'] ?? '',
                $address['city'] ?? '',
                $address['state'] ?? '',
                $address['postal_code'] ?? '',
            ]));
            if (count($addressesByUser[$userId]) >= 6 || isset($addressesByUser[$userId][$signature])) {
                continue;
            }

            $addressesByUser[$userId][$signature] = true;
            DB::table('customer_addresses')->insert([
                'user_id' => $userId,
                'label' => count($addressesByUser[$userId]) === 1 ? 'Home' : 'Address '.count($addressesByUser[$userId]),
                'phone' => (string) ($address['phone'] ?? ''),
                'line1' => (string) $address['line1'],
                'line2' => $address['line2'] ?? null,
                'city' => (string) ($address['city'] ?? ''),
                'state' => (string) ($address['state'] ?? ''),
                'postal_code' => (string) ($address['postal_code'] ?? ''),
                'is_primary' => count($addressesByUser[$userId]) === 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_addresses');
    }
};
