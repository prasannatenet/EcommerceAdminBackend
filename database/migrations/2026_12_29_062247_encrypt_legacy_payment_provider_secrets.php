<?php

use Illuminate\Contracts\Encryption\DecryptException;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('payment_providers')) {
            return;
        }

        Schema::table('payment_providers', function (Blueprint $table): void {
            if (Schema::hasColumn('payment_providers', 'secret_key')) {
                $table->text('secret_key')->nullable()->change();
            }
            if (Schema::hasColumn('payment_providers', 'webhook_secret')) {
                $table->text('webhook_secret')->nullable()->change();
            }
        });

        $secretColumns = array_values(array_filter([
            'secret_key',
            'webhook_secret',
            'payout_secret_key',
            'payout_webhook_secret',
            'payout_account_number',
        ], fn (string $column): bool => Schema::hasColumn('payment_providers', $column)));

        foreach (DB::table('payment_providers')->select(['id', ...$secretColumns])->orderBy('id')->get() as $provider) {
            $updates = [];

            foreach ($secretColumns as $column) {
                $value = $provider->{$column};

                if (! is_string($value) || $value === '') {
                    continue;
                }

                try {
                    Crypt::decryptString($value);
                } catch (DecryptException) {
                    $updates[$column] = Crypt::encryptString($value);
                }
            }

            if ($updates !== []) {
                DB::table('payment_providers')->where('id', $provider->id)->update($updates);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep provider credentials encrypted; reverting them would expose secrets.
    }
};
