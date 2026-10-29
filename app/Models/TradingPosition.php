<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TradingPosition extends Model
{
    protected $fillable = [
        'user_id',
        'position_id',
        'symbol',
        'market',
        'direction',
        'quantity',
        'entry_price',
        'leverage',
        'margin',
        'fee',
        'opened_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:8',
            'entry_price' => 'decimal:8',
            'leverage' => 'integer',
            'margin' => 'decimal:2',
            'fee' => 'decimal:2',
            'opened_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
