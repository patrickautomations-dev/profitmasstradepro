<?php

namespace App\Services;

use App\Models\AccountAdjustment;
use App\Models\User;

class AccountAdjustmentService
{
    public const TYPES = [
        'credit' => 'Credit balance',
        'debit' => 'Deduct balance',
        'profit' => 'Add profit',
        'loss' => 'Apply loss',
        'reverse_profit' => 'Reverse profit',
    ];

    public function apply(
        User $user,
        string $type,
        float $amount,
        ?User $admin = null,
        ?string $note = null,
    ): AccountAdjustment {
        $amount = round(abs($amount), 2);

        [$balanceDelta, $realizedDelta] = match ($type) {
            'credit', 'deposit', 'withdrawal_refund', 'investment_refund' => [$amount, 0.0],
            'debit' => [-$amount, 0.0],
            'profit' => [$amount, $amount],
            'loss', 'reverse_profit' => [-$amount, -$amount],
            default => [0.0, 0.0],
        };

        $balanceBefore = round((float) $user->trading_balance, 2);
        $realizedBefore = round((float) $user->realized_pnl, 2);
        $balanceAfter = round($balanceBefore + $balanceDelta, 2);
        $realizedAfter = round($realizedBefore + $realizedDelta, 2);

        $user->forceFill([
            'trading_balance' => $balanceAfter,
            'realized_pnl' => $realizedAfter,
        ])->save();

        return AccountAdjustment::create([
            'user_id' => $user->id,
            'admin_id' => $admin?->id,
            'type' => $type,
            'amount' => $amount,
            'balance_before' => $balanceBefore,
            'balance_after' => $balanceAfter,
            'realized_before' => $realizedBefore,
            'realized_after' => $realizedAfter,
            'note' => $note,
        ]);
    }
}
