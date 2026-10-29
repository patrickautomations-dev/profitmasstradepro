<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('deposits')
            ->where('status', 'Credited')
            ->update(['status' => 'Approved']);
    }

    public function down(): void
    {
        DB::table('deposits')
            ->where('status', 'Approved')
            ->update(['status' => 'Credited']);
    }
};
