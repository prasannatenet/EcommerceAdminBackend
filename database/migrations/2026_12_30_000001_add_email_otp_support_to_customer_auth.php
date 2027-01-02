<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customer_otp_challenges', function (Blueprint $table): void {
            $table->string('phone', 32)->nullable()->change();
            $table->string('channel', 20)->default('whatsapp')->after('id');
            $table->string('email')->nullable()->after('phone')->index();
        });
    }

    public function down(): void
    {
        DB::table('customer_otp_challenges')->where('channel', 'email')->delete();
        Schema::table('customer_otp_challenges', function (Blueprint $table): void {
            $table->string('phone', 32)->nullable(false)->change();
            $table->dropIndex(['email']);
            $table->dropColumn(['channel', 'email']);
        });
    }
};
