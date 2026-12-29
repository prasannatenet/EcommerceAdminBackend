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
                $table->string('scope', 80)->default('shop');
            });
        }

        if (! Schema::hasColumn('settings', 'key')) {
            Schema::table('settings', function (Blueprint $table): void {
                $table->string('key', 100)->nullable();
            });
        }

        if (! Schema::hasColumn('settings', 'value')) {
            Schema::table('settings', function (Blueprint $table): void {
                $table->text('value')->nullable();
            });
        }

        if (! Schema::hasColumn('settings', 'created_at')) {
            Schema::table('settings', function (Blueprint $table): void {
                $table->timestamp('created_at')->nullable();
            });
        }

        if (! Schema::hasColumn('settings', 'updated_at')) {
            Schema::table('settings', function (Blueprint $table): void {
                $table->timestamp('updated_at')->nullable();
            });
        }

        $legacySettings = [
            'site_name' => ['shop', 'shop_name'],
            'email' => ['shop', 'shop_email'],
            'phone' => ['shop', 'shop_phone'],
            'logo_path' => ['shop', 'logo_path'],
            'favicon_path' => ['shop', 'favicon_path'],
            'description' => ['shop', 'shop_description'],
            'address' => ['shop', 'address'],
            'city' => ['shop', 'shop_city'],
            'state' => ['shop', 'shop_state'],
            'country' => ['shop', 'shop_country'],
            'zip' => ['shop', 'shop_zip'],
            'facebook_url' => ['shop', 'facebook_url'],
            'instagram_url' => ['shop', 'instagram_url'],
            'twitter_url' => ['shop', 'twitter_url'],
            'youtube_url' => ['shop', 'youtube_url'],
            'linkedin_url' => ['shop', 'linkedin_url'],
            'smtp_host' => ['email', 'smtp_host'],
            'smtp_port' => ['email', 'smtp_port'],
            'smtp_username' => ['email', 'smtp_username'],
            'smtp_password' => ['email', 'smtp_password'],
            'smtp_encryption' => ['email', 'smtp_encryption'],
            'smtp_from_email' => ['email', 'smtp_from_email'],
            'smtp_from_name' => ['email', 'smtp_from_name'],
            'mail_driver' => ['email', 'mail_driver'],
            'resend_api_key' => ['email', 'resend_api_key'],
            'shipping_policy' => ['shop', 'shipping_policy'],
            'return_policy' => ['shop', 'return_policy'],
            'free_shipping_minimum' => ['shop', 'free_shipping_minimum'],
            'cod_shipping_minimum' => ['shop', 'cod_shipping_minimum'],
            'cod_shipping_charge' => ['shop', 'cod_shipping_charge'],
            'online_shipping_minimum' => ['shop', 'online_shipping_minimum'],
            'online_shipping_charge' => ['shop', 'online_shipping_charge'],
        ];

        $availableColumns = array_intersect(array_keys($legacySettings), Schema::getColumnListing('settings'));

        if ($availableColumns !== []) {
            DB::table('settings')->orderBy('id')->chunkById(100, function ($rows) use ($availableColumns, $legacySettings): void {
                foreach ($rows as $row) {
                    foreach ($availableColumns as $column) {
                        $value = $row->{$column};

                        if ($value === null) {
                            continue;
                        }

                        [$scope, $key] = $legacySettings[$column];

                        DB::table('settings')->insertOrIgnore([
                            'scope' => $scope,
                            'key' => $key,
                            'value' => (string) $value,
                            'created_at' => $row->created_at ?? now(),
                            'updated_at' => $row->updated_at ?? now(),
                        ]);
                    }
                }
            });
        }

        $indexes = Schema::getIndexes('settings');
        $hasScopedUniqueIndex = collect($indexes)->contains(fn (array $index): bool => $index['unique'] && $index['columns'] === ['scope', 'key']
        );

        if (! $hasScopedUniqueIndex) {
            Schema::table('settings', function (Blueprint $table): void {
                $table->unique(['scope', 'key']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Keep copied settings so rollback does not discard configuration data.
    }
};
