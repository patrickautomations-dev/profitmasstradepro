<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OptionPosition extends Model
{
    protected $fillable = [
        'user_id',
        'position_id',
        'underlying',
        'type',
        'strike',
        'expiry',
        'quantity',
        'entry_premium',
        'multiplier',
        'fee',
        'opened_at',
    ];

    protected function casts(): array
    {
        return [
            'strike' => 'decimal:2',
            'expiry' => 'date',
            'quantity' => 'integer',
            'entry_premium' => 'decimal:4',
            'multiplier' => 'integer',
            'fee' => 'decimal:2',
            'opened_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
