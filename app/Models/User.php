<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'legal_name',
    'email',
    'phone',
    'country',
    'password',
    'is_admin',
    'trading_balance',
    'realized_pnl',
    'date_of_birth',
    'nationality',
    'occupation',
    'source_of_funds',
    'address_line1',
    'address_line2',
    'city',
    'state',
    'postal_code',
    'kyc_country',
    'kyc_status',
    'kyc_document_type',
    'document_number',
    'document_expiry',
    'kyc_submitted_at',
    'kyc_approved_at',
    'suspended_at',
    'suspension_reason',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'trading_balance' => 'decimal:2',
            'realized_pnl' => 'decimal:2',
            'date_of_birth' => 'date',
            'document_expiry' => 'date',
            'kyc_submitted_at' => 'datetime',
            'kyc_approved_at' => 'datetime',
            'suspended_at' => 'datetime',
        ];
    }

    public function deposits(): HasMany
    {
        return $this->hasMany(Deposit::class);
    }

    public function withdrawals(): HasMany
    {
        return $this->hasMany(Withdrawal::class);
    }

    public function investments(): HasMany
    {
        return $this->hasMany(Investment::class);
    }

    public function trades(): HasMany
    {
        return $this->hasMany(Trade::class);
    }

    public function optionOrders(): HasMany
    {
        return $this->hasMany(OptionOrder::class);
    }

    public function tradingPositions(): HasMany
    {
        return $this->hasMany(TradingPosition::class);
    }

    public function optionPositions(): HasMany
    {
        return $this->hasMany(OptionPosition::class);
    }

    public function stockOrders(): HasMany
    {
        return $this->hasMany(StockOrder::class);
    }

    public function stockPositions(): HasMany
    {
        return $this->hasMany(StockPosition::class);
    }

    public function accountAdjustments(): HasMany
    {
        return $this->hasMany(AccountAdjustment::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(UserActivity::class);
    }

    public function kycSummary(): array
    {
        return [
            'status' => $this->kyc_status ?: 'not_submitted',
            'legal_name' => $this->legal_name,
            'date_of_birth' => $this->date_of_birth?->format('Y-m-d'),
            'nationality' => $this->nationality,
            'occupation' => $this->occupation,
            'source_of_funds' => $this->source_of_funds,
            'address_line1' => $this->address_line1,
            'address_line2' => $this->address_line2,
            'city' => $this->city,
            'state' => $this->state,
            'postal_code' => $this->postal_code,
            'kyc_country' => $this->kyc_country,
            'document_type' => $this->kyc_document_type,
            'document_number' => $this->document_number,
            'document_expiry' => $this->document_expiry?->format('Y-m-d'),
            'submitted_at' => $this->kyc_submitted_at?->format('Y-m-d H:i'),
            'approved_at' => $this->kyc_approved_at?->format('Y-m-d H:i'),
        ];
    }
}
