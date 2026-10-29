<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('symbol');
            $table->string('side');
            $table->string('action')->default('open');
            $table->string('type')->default('market');
            $table->decimal('quantity', 20, 8);
            $table->decimal('price', 20, 8);
            $table->decimal('notional', 15, 2);
            $table->decimal('fee', 15, 2)->default(0);
            $table->decimal('realized_pnl', 15, 2)->nullable();
            $table->string('position_id')->nullable();
            $table->string('status')->default('Filled');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        Schema::create('stock_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('position_id');
            $table->string('symbol');
            $table->decimal('quantity', 20, 8);
            $table->decimal('entry_price', 20, 8);
            $table->decimal('fee', 15, 2)->default(0);
            $table->timestamp('opened_at');
            $table->timestamps();

            $table->unique(['user_id', 'position_id']);
            $table->index(['user_id', 'opened_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_positions');
        Schema::dropIfExists('stock_orders');
    }
};
