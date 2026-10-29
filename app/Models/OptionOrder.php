<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OptionOrder extends Model
{
    protected $fillable = [
        'user_id',
        'underlying',
        'side',
        'type',
        'action',
        'strike',
        'expiry',
        'premium',
        'quantity',
        'multiplier',
        'cost',
        'fee',
        'total',
        'realized_pnl',
        'position_id',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'strike' => 'decimal:2',
            'expiry' => 'date',
            'premium' => 'decimal:4',
            'quantity' => 'integer',
            'multiplier' => 'integer',
            'cost' => 'decimal:2',
            'fee' => 'decimal:2',
            'total' => 'decimal:2',
            'realized_pnl' => 'decimal:2',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
