<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('trading_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('position_id');
            $table->string('symbol');
            $table->string('market');
            $table->string('direction');
            $table->decimal('quantity', 24, 8);
            $table->decimal('entry_price', 24, 8);
            $table->unsignedSmallInteger('leverage')->default(1);
            $table->decimal('margin', 15, 2);
            $table->decimal('fee', 15, 2)->default(0);
            $table->timestamp('opened_at');
            $table->timestamps();

            $table->unique(['user_id', 'position_id']);
            $table->index(['user_id', 'opened_at']);
        });

        Schema::create('option_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('position_id');
            $table->string('underlying');
            $table->string('type');
            $table->decimal('strike', 12, 2);
            $table->date('expiry');
            $table->unsignedInteger('quantity');
            $table->decimal('entry_premium', 12, 4);
            $table->unsignedSmallInteger('multiplier')->default(100);
            $table->decimal('fee', 15, 2)->default(0);
            $table->timestamp('opened_at');
            $table->timestamps();

            $table->unique(['user_id', 'position_id']);
            $table->index(['user_id', 'opened_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_positions');
        Schema::dropIfExists('trading_positions');
    }
};
