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
        if (Schema::hasTable('users') && ! Schema::hasColumn('users', 'stripe_connect_account_id')) {
            Schema::table('users', function (Blueprint $table): void {
                $table->string('stripe_connect_account_id')->nullable()->unique();
            });
        }

        if (Schema::hasTable('payment_providers')) {
            Schema::table('payment_providers', function (Blueprint $table): void {
                if (! Schema::hasColumn('payment_providers', 'payouts_active')) {
                    $table->boolean('payouts_active')->default(false);
                }
                if (! Schema::hasColumn('payment_providers', 'payout_environment')) {
                    $table->string('payout_environment', 10)->default('test');
                }
                if (! Schema::hasColumn('payment_providers', 'payout_public_key')) {
                    $table->string('payout_public_key')->nullable();
                }
                if (! Schema::hasColumn('payment_providers', 'payout_secret_key')) {
                    $table->text('payout_secret_key')->nullable();
                }
                if (! Schema::hasColumn('payment_providers', 'payout_webhook_secret')) {
                    $table->text('payout_webhook_secret')->nullable();
                }
                if (! Schema::hasColumn('payment_providers', 'payout_account_number')) {
                    $table->text('payout_account_number')->nullable();
                }
            });
        }

        if (! Schema::hasTable('refunds')) {
            Schema::create('refunds', function (Blueprint $table): void {
                $table->id();
                $table->uuid('uuid')->unique();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('payment_transaction_id')->nullable()->constrained('payment_transactions')->nullOnDelete();
                $table->foreignId('requested_by')->nullable()->constrained('admins')->nullOnDelete();
                $table->foreignId('processed_by')->nullable()->constrained('admins')->nullOnDelete();
                $table->string('method', 20);
                $table->string('status', 20)->index();
                $table->decimal('amount', 12, 2);
                $table->string('currency', 3)->default('INR');
                $table->string('gateway_payment_id')->nullable();
                $table->string('gateway_refund_id')->nullable()->unique();
                $table->string('receipt')->nullable()->unique();
                $table->json('payload')->nullable();
                $table->text('reason');
                $table->unsignedBigInteger('coins_credited')->default(0);
                $table->foreignId('payout_provider_id')->nullable()->constrained('payment_providers')->nullOnDelete();
                $table->string('gateway_payout_id')->nullable()->unique();
                $table->string('gateway_transfer_id')->nullable()->unique();
                $table->string('payout_reference_id')->nullable()->unique();
                $table->string('payout_contact_id')->nullable();
                $table->string('payout_fund_account_id')->nullable();
                $table->string('payout_destination_type', 20)->nullable();
                $table->text('payout_destination')->nullable();
                $table->unsignedSmallInteger('payout_attempt')->default(1);
                $table->foreignId('return_request_id')->nullable()->constrained()->nullOnDelete();
                $table->timestamp('processed_at')->nullable();
                $table->timestamp('credit_note_sent_at')->nullable();
                $table->timestamps();
                $table->index(['order_id', 'status']);
            });
        } else {
            Schema::table('refunds', function (Blueprint $table): void {
                if (! Schema::hasColumn('refunds', 'payout_provider_id')) {
                    $table->foreignId('payout_provider_id')->nullable()->constrained('payment_providers')->nullOnDelete();
                }
                if (! Schema::hasColumn('refunds', 'gateway_payout_id')) {
                    $table->string('gateway_payout_id')->nullable()->unique();
                }
                if (! Schema::hasColumn('refunds', 'gateway_transfer_id')) {
                    $table->string('gateway_transfer_id')->nullable()->unique();
                }
                if (! Schema::hasColumn('refunds', 'payout_reference_id')) {
                    $table->string('payout_reference_id')->nullable()->unique();
                }
                if (! Schema::hasColumn('refunds', 'payout_contact_id')) {
                    $table->string('payout_contact_id')->nullable();
                }
                if (! Schema::hasColumn('refunds', 'payout_fund_account_id')) {
                    $table->string('payout_fund_account_id')->nullable();
                }
                if (! Schema::hasColumn('refunds', 'payout_destination_type')) {
                    $table->string('payout_destination_type', 20)->nullable();
                }
                if (! Schema::hasColumn('refunds', 'payout_destination')) {
                    $table->text('payout_destination')->nullable();
                }
                if (! Schema::hasColumn('refunds', 'payout_attempt')) {
                    $table->unsignedSmallInteger('payout_attempt')->default(1);
                }
                if (! Schema::hasColumn('refunds', 'return_request_id') && Schema::hasTable('return_requests')) {
                    $table->foreignId('return_request_id')->nullable()->constrained()->nullOnDelete();
                }
                if (! Schema::hasColumn('refunds', 'credit_note_sent_at')) {
                    $table->timestamp('credit_note_sent_at')->nullable();
                }
            });
        }

        if (! Schema::hasTable('gehna_coin_transactions')) {
            Schema::create('gehna_coin_transactions', function (Blueprint $table): void {
                $table->id();
                $table->foreignId('user_id')->constrained()->cascadeOnDelete();
                $table->foreignId('order_id')->constrained()->cascadeOnDelete();
                $table->foreignId('refund_id')->unique()->constrained()->cascadeOnDelete();
                $table->unsignedBigInteger('coins');
                $table->unsignedBigInteger('balance_after');
                $table->string('type', 20)->default('credit');
                $table->string('description');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep payout and refund records so rollback cannot delete financial history.
    }
};
