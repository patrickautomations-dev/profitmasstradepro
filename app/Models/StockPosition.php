<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StockPosition extends Model
{
    protected $fillable = [
        'user_id',
        'position_id',
        'symbol',
        'quantity',
        'entry_price',
        'fee',
        'opened_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:8',
            'entry_price' => 'decimal:8',
            'fee' => 'decimal:2',
            'opened_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
