<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('method');
            $table->decimal('amount', 15, 2);
            $table->string('status')->default('Pending');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        Schema::create('withdrawals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('method');
            $table->string('wallet_address');
            $table->string('network')->nullable();
            $table->decimal('amount', 15, 2);
            $table->string('status')->default('Pending');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('symbol');
            $table->string('market')->nullable();
            $table->string('side');
            $table->string('action')->default('open');
            $table->string('type')->default('market');
            $table->decimal('amount', 20, 8);
            $table->decimal('price', 20, 8);
            $table->unsignedSmallInteger('leverage')->default(1);
            $table->decimal('fee', 15, 2)->default(0);
            $table->decimal('margin', 15, 2)->nullable();
            $table->decimal('realized_pnl', 15, 2)->nullable();
            $table->string('position_id')->nullable();
            $table->string('status')->default('Filled');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });

        Schema::create('option_orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('underlying');
            $table->string('side');
            $table->string('type');
            $table->string('action')->default('open');
            $table->decimal('strike', 12, 2);
            $table->date('expiry');
            $table->decimal('premium', 12, 4);
            $table->unsignedInteger('quantity');
            $table->unsignedSmallInteger('multiplier')->default(100);
            $table->decimal('cost', 15, 2);
            $table->decimal('fee', 15, 2)->default(0);
            $table->decimal('total', 15, 2);
            $table->decimal('realized_pnl', 15, 2)->nullable();
            $table->string('position_id')->nullable();
            $table->string('status')->default('Filled');
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('option_orders');
        Schema::dropIfExists('trades');
        Schema::dropIfExists('withdrawals');
        Schema::dropIfExists('deposits');
    }
};
