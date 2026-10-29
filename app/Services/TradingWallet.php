<?php

namespace App\Services;

use Illuminate\Support\Str;

class TradingWallet
{
    private const BALANCE_KEY = 'orbitx_wallet_balance';

    private const POSITIONS_KEY = 'orbitx_positions';

    private const OPTION_POSITIONS_KEY = 'orbitx_option_positions';

    private const REALIZED_KEY = 'orbitx_realized_pnl';

    public function balance(): float
    {
        if (! session()->has(self::BALANCE_KEY)) {
            session()->put(self::BALANCE_KEY, round((float) session('orbitx_user.balance', 0), 2));
        }

        return round((float) session(self::BALANCE_KEY, 0), 2);
    }

    public function has(float $amount): bool
    {
        return $this->balance() + 0.00001 >= $amount;
    }

    public function credit(float $amount): void
    {
        if ($amount <= 0) {
            return;
        }

        session()->put(self::BALANCE_KEY, round($this->balance() + $amount, 2));
    }

    public function debit(float $amount): bool
    {
        if (! $this->has($amount)) {
            return false;
        }

        session()->put(self::BALANCE_KEY, round($this->balance() - $amount, 2));

        return true;
    }

    public function realizedPnl(): float
    {
        return round((float) session(self::REALIZED_KEY, 0), 2);
    }

    public function recordRealized(float $amount): void
    {
        session()->put(self::REALIZED_KEY, round($this->realizedPnl() + $amount, 2));
    }

    public function positions(): array
    {
        return array_values(session(self::POSITIONS_KEY, []));
    }

    public function optionPositions(): array
    {
        return array_values(session(self::OPTION_POSITIONS_KEY, []));
    }

    public function openQuantity(string $symbol, string $market = 'spot'): float
    {
        return collect($this->positions())
            ->where('symbol', $symbol)
            ->where('market', $market)
            ->sum(fn (array $position) => (float) $position['quantity']);
    }

    public function openCryptoPosition(array $attributes): array
    {
        $positions = $this->positions();
        $position = [
            'id' => 'crypto_'.Str::lower(Str::random(12)),
            'symbol' => $attributes['symbol'],
            'market' => $attributes['market'],
            'direction' => $attributes['direction'],
            'quantity' => round((float) $attributes['quantity'], 8),
            'entry_price' => round((float) $attributes['entry_price'], 8),
            'leverage' => (int) $attributes['leverage'],
            'margin' => round((float) $attributes['margin'], 2),
            'fee' => round((float) $attributes['fee'], 2),
            'opened_at' => now()->format('Y-m-d H:i:s'),
        ];

        $positions[] = $position;
        session()->put(self::POSITIONS_KEY, array_slice($positions, 0, 100));

        return $position;
    }

    public function closeCryptoPosition(string $id, float $exitPrice, ?float $quantity = null): ?array
    {
        $positions = $this->positions();
        $index = collect($positions)->search(fn (array $position) => $position['id'] === $id);

        if ($index === false) {
            return null;
        }

        $result = $this->closeCryptoAt($positions, $index, $exitPrice, $quantity ?? (float) $positions[$index]['quantity']);
        session()->put(self::POSITIONS_KEY, array_values($positions));
        $this->credit($result['payout']);
        $this->recordRealized($result['realized']);

        return $result;
    }

    public function closeCryptoBySymbol(string $symbol, string $market, float $quantity, float $exitPrice): array
    {
        $positions = $this->positions();
        $remaining = $quantity;
        $closed = 0.0;
        $payout = 0.0;
        $realized = 0.0;

        foreach ($positions as $index => $position) {
            if ($remaining <= 0.00000001) {
                break;
            }

            if ($position['symbol'] !== $symbol || $position['market'] !== $market) {
                continue;
            }

            $closeQuantity = min($remaining, (float) $position['quantity']);
            $result = $this->closeCryptoAt($positions, $index, $exitPrice, $closeQuantity);

            $remaining -= $closeQuantity;
            $closed += $closeQuantity;
            $payout += $result['payout'];
            $realized += $result['realized'];
        }

        session()->put(self::POSITIONS_KEY, array_values($positions));
        $this->credit($payout);
        $this->recordRealized($realized);

        return [
            'quantity' => $closed,
            'payout' => round($payout, 2),
            'realized' => round($realized, 2),
            'remaining' => round($remaining, 8),
        ];
    }

    public function openOptionPosition(array $attributes): array
    {
        $positions = $this->optionPositions();
        $position = [
            'id' => 'option_'.Str::lower(Str::random(12)),
            'underlying' => $attributes['underlying'],
            'type' => $attributes['type'],
            'strike' => round((float) $attributes['strike'], 2),
            'expiry' => $attributes['expiry'],
            'quantity' => (int) $attributes['quantity'],
            'entry_premium' => round((float) $attributes['entry_premium'], 2),
            'multiplier' => (int) ($attributes['multiplier'] ?? 100),
            'fee' => round((float) $attributes['fee'], 2),
            'opened_at' => now()->format('Y-m-d H:i:s'),
        ];

        $positions[] = $position;
        session()->put(self::OPTION_POSITIONS_KEY, array_slice($positions, 0, 100));

        return $position;
    }

    public function closeOptionPosition(string $id, float $mark, ?int $quantity = null): ?array
    {
        $positions = $this->optionPositions();
        $index = collect($positions)->search(fn (array $position) => $position['id'] === $id);

        if ($index === false) {
            return null;
        }

        $position = $positions[$index];
        $positionQuantity = (int) $position['quantity'];
        $closeQuantity = min($quantity ?? $positionQuantity, $positionQuantity);
        $ratio = $closeQuantity / $positionQuantity;
        $multiplier = (int) $position['multiplier'];
        $entryFeeShare = round((float) $position['fee'] * $ratio, 2);
        $closeFee = round(max(0.65 * $closeQuantity, $mark * $multiplier * $closeQuantity * 0.0006), 2);
        $gross = ($mark - (float) $position['entry_premium']) * $multiplier * $closeQuantity;
        $payout = max(0, round($mark * $multiplier * $closeQuantity - $closeFee, 2));
        $realized = round($gross - $entryFeeShare - $closeFee, 2);

        if ($closeQuantity >= $positionQuantity) {
            array_splice($positions, $index, 1);
        } else {
            $positions[$index]['quantity'] = $positionQuantity - $closeQuantity;
            $positions[$index]['fee'] = round((float) $position['fee'] - $entryFeeShare, 2);
        }

        session()->put(self::OPTION_POSITIONS_KEY, array_values($positions));
        $this->credit($payout);
        $this->recordRealized($realized);

        return [
            'position' => $position,
            'quantity' => $closeQuantity,
            'mark' => $mark,
            'payout' => round($payout, 2),
            'realized' => $realized,
        ];
    }

    private function closeCryptoAt(array &$positions, int $index, float $exitPrice, float $closeQuantity): array
    {
        $position = $positions[$index];
        $positionQuantity = (float) $position['quantity'];
        $closeQuantity = min($closeQuantity, $positionQuantity);
        $ratio = $closeQuantity / $positionQuantity;
        $direction = $position['direction'] === 'short' ? -1 : 1;
        $entryPrice = (float) $position['entry_price'];
        $releasedMargin = round((float) $position['margin'] * $ratio, 2);
        $entryFeeShare = round((float) $position['fee'] * $ratio, 2);
        $closeFee = round($closeQuantity * $exitPrice * 0.0006, 2);
        $gross = ($exitPrice - $entryPrice) * $closeQuantity * $direction;
        $payout = max(0, round($releasedMargin + $gross - $closeFee, 2));
        $realized = round($gross - $entryFeeShare - $closeFee, 2);

        if ($closeQuantity >= $positionQuantity) {
            unset($positions[$index]);
        } else {
            $positions[$index]['quantity'] = round($positionQuantity - $closeQuantity, 8);
            $positions[$index]['margin'] = round((float) $position['margin'] - $releasedMargin, 2);
            $positions[$index]['fee'] = round((float) $position['fee'] - $entryFeeShare, 2);
        }

        return [
            'position' => $position,
            'quantity' => round($closeQuantity, 8),
            'exit_price' => $exitPrice,
            'payout' => $payout,
            'realized' => $realized,
        ];
    }
}
