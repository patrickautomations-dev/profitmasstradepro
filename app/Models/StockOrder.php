<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockOrder extends Model
{
    protected $fillable = [
        'user_id',
        'symbol',
        'side',
        'action',
        'type',
        'quantity',
        'price',
        'notional',
        'fee',
        'realized_pnl',
        'position_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:8',
            'price' => 'decimal:8',
            'notional' => 'decimal:2',
            'fee' => 'decimal:2',
            'realized_pnl' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
