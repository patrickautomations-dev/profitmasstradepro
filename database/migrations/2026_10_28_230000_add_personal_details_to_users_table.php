<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('legal_name')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('nationality', 100)->nullable();
            $table->string('occupation', 100)->nullable();
            $table->string('source_of_funds', 100)->nullable();
            $table->string('address_line1')->nullable();
            $table->string('address_line2')->nullable();
            $table->string('city', 100)->nullable();
            $table->string('state', 100)->nullable();
            $table->string('postal_code', 20)->nullable();
            $table->string('kyc_country', 100)->nullable();
            $table->string('document_number', 100)->nullable();
            $table->date('document_expiry')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'legal_name',
                'date_of_birth',
                'nationality',
                'occupation',
                'source_of_funds',
                'address_line1',
                'address_line2',
                'city',
                'state',
                'postal_code',
                'kyc_country',
                'document_number',
                'document_expiry',
            ]);
        });
    }
};
