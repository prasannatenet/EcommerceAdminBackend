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
        Schema::table('payment_providers', function (Blueprint $table): void {
            $table->boolean('payouts_active')->default(false);
            $table->string('payout_environment', 10)->default('test');
            $table->string('payout_public_key')->nullable();
            $table->text('payout_secret_key')->nullable();
            $table->text('payout_webhook_secret')->nullable();
            $table->text('payout_account_number')->nullable();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('stripe_connect_account_id')->nullable()->unique();
        });

        Schema::table('refunds', function (Blueprint $table): void {
            $table->foreignId('payout_provider_id')->nullable()->constrained('payment_providers')->nullOnDelete();
            $table->string('gateway_payout_id')->nullable()->unique();
            $table->string('gateway_transfer_id')->nullable()->unique();
            $table->string('payout_reference_id')->nullable()->unique();
            $table->string('payout_contact_id')->nullable();
            $table->string('payout_fund_account_id')->nullable();
            $table->string('payout_destination_type', 20)->nullable();
            $table->text('payout_destination')->nullable();
            $table->unsignedSmallInteger('payout_attempt')->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('refunds', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('payout_provider_id');
            $table->dropUnique(['gateway_payout_id']);
            $table->dropUnique(['gateway_transfer_id']);
            $table->dropUnique(['payout_reference_id']);
            $table->dropColumn(['gateway_payout_id', 'gateway_transfer_id', 'payout_reference_id', 'payout_contact_id', 'payout_fund_account_id', 'payout_destination_type', 'payout_destination', 'payout_attempt']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropUnique(['stripe_connect_account_id']);
            $table->dropColumn('stripe_connect_account_id');
        });

        Schema::table('payment_providers', function (Blueprint $table): void {
            $table->dropColumn(['payouts_active', 'payout_environment', 'payout_public_key', 'payout_secret_key', 'payout_webhook_secret', 'payout_account_number']);
        });
    }
};
