<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('trading_balance', 15, 2)->default(0)->after('is_admin');
            $table->decimal('realized_pnl', 15, 2)->default(0)->after('trading_balance');
            $table->timestamp('kyc_celebrated_at')->nullable()->after('kyc_approved_at');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['trading_balance', 'realized_pnl', 'kyc_celebrated_at']);
        });
    }
};
