<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Trade extends Model
{
    protected $fillable = [
        'user_id',
        'symbol',
        'market',
        'side',
        'action',
        'type',
        'amount',
        'price',
        'leverage',
        'fee',
        'margin',
        'realized_pnl',
        'position_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:8',
            'price' => 'decimal:8',
            'leverage' => 'integer',
            'fee' => 'decimal:2',
            'margin' => 'decimal:2',
            'realized_pnl' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
