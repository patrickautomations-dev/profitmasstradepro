<?php

namespace App\Services;

use App\Models\OptionPosition;
use App\Models\StockPosition;
use App\Models\TradingPosition;
use App\Models\User;
use Illuminate\Support\Str;

class TradingWallet
{
    private const BALANCE_KEY = 'profitmasstradepro_wallet_balance';

    private const POSITIONS_KEY = 'profitmasstradepro_positions';

    private const OPTION_POSITIONS_KEY = 'profitmasstradepro_option_positions';

    private const STOCK_POSITIONS_KEY = 'profitmasstradepro_stock_positions';

    private const REALIZED_KEY = 'profitmasstradepro_realized_pnl';

    public function balance(): float
    {
        $user = $this->currentUser();

        if ($user) {
            $balance = round((float) $user->trading_balance, 2);
            session()->put(self::BALANCE_KEY, $balance);

            return $balance;
        }

        if (! session()->has(self::BALANCE_KEY)) {
            session()->put(self::BALANCE_KEY, round((float) session('profitmasstradepro_user.balance', 0), 2));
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

        $user = $this->currentUser();

        if ($user) {
            $balance = round((float) $user->trading_balance + $amount, 2);
            $user->forceFill(['trading_balance' => $balance])->save();
            session()->put(self::BALANCE_KEY, $balance);

            return;
        }

        session()->put(self::BALANCE_KEY, round($this->balance() + $amount, 2));
    }

    public function debit(float $amount): bool
    {
        if (! $this->has($amount)) {
            return false;
        }

        $user = $this->currentUser();

        if ($user) {
            $balance = round((float) $user->trading_balance - $amount, 2);
            $user->forceFill(['trading_balance' => $balance])->save();
            session()->put(self::BALANCE_KEY, $balance);

            return true;
        }

        session()->put(self::BALANCE_KEY, round($this->balance() - $amount, 2));

        return true;
    }

    public function realizedPnl(): float
    {
        $user = $this->currentUser();

        if ($user) {
            return round((float) $user->realized_pnl, 2);
        }

        return round((float) session(self::REALIZED_KEY, 0), 2);
    }

    public function recordRealized(float $amount): void
    {
        $user = $this->currentUser();

        if ($user) {
            $realized = round((float) $user->realized_pnl + $amount, 2);
            $user->forceFill(['realized_pnl' => $realized])->save();
            session()->put(self::REALIZED_KEY, $realized);

            return;
        }

        session()->put(self::REALIZED_KEY, round($this->realizedPnl() + $amount, 2));
    }

    public function positions(): array
    {
        $user = $this->currentUser();

        if (! $user) {
            return array_values(session(self::POSITIONS_KEY, []));
        }

        $positions = $user->tradingPositions()
            ->orderBy('opened_at')
            ->orderBy('id')
            ->get()
            ->map(fn (TradingPosition $position) => $this->positionToArray($position))
            ->all();

        if ($positions !== [] || session('profitmasstradepro_positions_restored')) {
            return $positions;
        }

        session(['profitmasstradepro_positions_restored' => true]);

        $positions = $this->rebuildCryptoPositions($user);

        if ($positions !== []) {
            $this->persistCryptoPositions($positions);
        }

        return $positions;
    }

    public function optionPositions(): array
    {
        $user = $this->currentUser();

        if (! $user) {
            return array_values(session(self::OPTION_POSITIONS_KEY, []));
        }

        $positions = $user->optionPositions()
            ->orderBy('opened_at')
            ->orderBy('id')
            ->get()
            ->map(fn (OptionPosition $position) => $this->optionPositionToArray($position))
            ->all();

        if ($positions !== [] || session('profitmasstradepro_option_positions_restored')) {
            return $positions;
        }

        session(['profitmasstradepro_option_positions_restored' => true]);

        $positions = $this->rebuildOptionPositions($user);

        if ($positions !== []) {
            $this->persistOptionPositions($positions);
        }

        return $positions;
    }

    public function stockPositions(): array
    {
        $user = $this->currentUser();

        if (! $user) {
            return array_values(session(self::STOCK_POSITIONS_KEY, []));
        }

        $positions = $user->stockPositions()
            ->orderBy('opened_at')
            ->orderBy('id')
            ->get()
            ->map(fn (StockPosition $position) => $this->stockPositionToArray($position))
            ->all();

        if ($positions !== [] || session('profitmasstradepro_stock_positions_restored')) {
            return $positions;
        }

        session(['profitmasstradepro_stock_positions_restored' => true]);

        $positions = $this->rebuildStockPositions($user);

        if ($positions !== []) {
            $this->persistStockPositions($positions);
        }

        return $positions;
    }

    public function openStockQuantity(string $symbol): float
    {
        return collect($this->stockPositions())
            ->where('symbol', $symbol)
            ->sum(fn (array $position) => (float) $position['quantity']);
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
        $this->persistCryptoPositions(array_slice($positions, 0, 100));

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
        $this->persistCryptoPositions(array_values($positions));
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

        $this->persistCryptoPositions(array_values($positions));
        $this->credit($payout);
        $this->recordRealized($realized);

        return [
            'quantity' => $closed,
            'payout' => round($payout, 2),
            'realized' => round($realized, 2),
            'remaining' => round($remaining, 8),
        ];
    }

    public function openStockPosition(array $attributes): array
    {
        $positions = $this->stockPositions();
        $position = [
            'id' => 'stock_'.Str::lower(Str::random(12)),
            'symbol' => $attributes['symbol'],
            'quantity' => round((float) $attributes['quantity'], 8),
            'entry_price' => round((float) $attributes['entry_price'], 8),
            'fee' => round((float) $attributes['fee'], 2),
            'opened_at' => now()->format('Y-m-d H:i:s'),
        ];

        $positions[] = $position;
        $this->persistStockPositions(array_slice($positions, 0, 100));

        return $position;
    }

    public function closeStockPosition(string $id, float $exitPrice, ?float $quantity = null): ?array
    {
        $positions = $this->stockPositions();
        $index = collect($positions)->search(fn (array $position) => $position['id'] === $id);

        if ($index === false) {
            return null;
        }

        $result = $this->closeStockAt($positions, $index, $exitPrice, $quantity ?? (float) $positions[$index]['quantity']);
        $this->persistStockPositions(array_values($positions));
        $this->credit($result['payout']);
        $this->recordRealized($result['realized']);

        return $result;
    }

    public function closeStockBySymbol(string $symbol, float $quantity, float $exitPrice): array
    {
        $positions = $this->stockPositions();
        $remaining = $quantity;
        $closed = 0.0;
        $payout = 0.0;
        $realized = 0.0;

        foreach ($positions as $index => $position) {
            if ($remaining <= 0.00000001) {
                break;
            }

            if ($position['symbol'] !== $symbol) {
                continue;
            }

            $closeQuantity = min($remaining, (float) $position['quantity']);
            $result = $this->closeStockAt($positions, $index, $exitPrice, $closeQuantity);

            $remaining -= $closeQuantity;
            $closed += $closeQuantity;
            $payout += $result['payout'];
            $realized += $result['realized'];
        }

        $this->persistStockPositions(array_values($positions));
        $this->credit($payout);
        $this->recordRealized($realized);

        return [
            'quantity' => round($closed, 8),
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
        $this->persistOptionPositions(array_slice($positions, 0, 100));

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

        $this->persistOptionPositions(array_values($positions));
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

    private function currentUser(): ?User
    {
        $email = session('profitmasstradepro_user.email');

        return $email ? User::where('email', $email)->first() : null;
    }

    private function persistCryptoPositions(array $positions): void
    {
        $user = $this->currentUser();

        if (! $user) {
            session()->put(self::POSITIONS_KEY, array_values($positions));

            return;
        }

        $ids = collect($positions)->pluck('id')->all();

        $user->tradingPositions()->whereNotIn('position_id', $ids)->delete();

        foreach ($positions as $position) {
            $user->tradingPositions()->updateOrCreate(
                ['position_id' => $position['id']],
                [
                    'symbol' => $position['symbol'],
                    'market' => $position['market'],
                    'direction' => $position['direction'],
                    'quantity' => $position['quantity'],
                    'entry_price' => $position['entry_price'],
                    'leverage' => $position['leverage'],
                    'margin' => $position['margin'],
                    'fee' => $position['fee'],
                    'opened_at' => $position['opened_at'],
                ],
            );
        }
    }

    private function persistOptionPositions(array $positions): void
    {
        $user = $this->currentUser();

        if (! $user) {
            session()->put(self::OPTION_POSITIONS_KEY, array_values($positions));

            return;
        }

        $ids = collect($positions)->pluck('id')->all();

        $user->optionPositions()->whereNotIn('position_id', $ids)->delete();

        foreach ($positions as $position) {
            $user->optionPositions()->updateOrCreate(
                ['position_id' => $position['id']],
                [
                    'underlying' => $position['underlying'],
                    'type' => $position['type'],
                    'strike' => $position['strike'],
                    'expiry' => $position['expiry'],
                    'quantity' => $position['quantity'],
                    'entry_premium' => $position['entry_premium'],
                    'multiplier' => $position['multiplier'],
                    'fee' => $position['fee'],
                    'opened_at' => $position['opened_at'],
                ],
            );
        }
    }

    private function persistStockPositions(array $positions): void
    {
        $user = $this->currentUser();

        if (! $user) {
            session()->put(self::STOCK_POSITIONS_KEY, array_values($positions));

            return;
        }

        $ids = collect($positions)->pluck('id')->all();

        $user->stockPositions()->whereNotIn('position_id', $ids)->delete();

        foreach ($positions as $position) {
            $user->stockPositions()->updateOrCreate(
                ['position_id' => $position['id']],
                [
                    'symbol' => $position['symbol'],
                    'quantity' => $position['quantity'],
                    'entry_price' => $position['entry_price'],
                    'fee' => $position['fee'],
                    'opened_at' => $position['opened_at'],
                ],
            );
        }
    }

    private function positionToArray(TradingPosition $position): array
    {
        return [
            'id' => $position->position_id,
            'symbol' => $position->symbol,
            'market' => $position->market,
            'direction' => $position->direction,
            'quantity' => (float) $position->quantity,
            'entry_price' => (float) $position->entry_price,
            'leverage' => (int) $position->leverage,
            'margin' => (float) $position->margin,
            'fee' => (float) $position->fee,
            'opened_at' => $position->opened_at->format('Y-m-d H:i:s'),
        ];
    }

    private function optionPositionToArray(OptionPosition $position): array
    {
        return [
            'id' => $position->position_id,
            'underlying' => $position->underlying,
            'type' => $position->type,
            'strike' => (float) $position->strike,
            'expiry' => $position->expiry->format('Y-m-d'),
            'quantity' => (int) $position->quantity,
            'entry_premium' => (float) $position->entry_premium,
            'multiplier' => (int) $position->multiplier,
            'fee' => (float) $position->fee,
            'opened_at' => $position->opened_at->format('Y-m-d H:i:s'),
        ];
    }

    private function stockPositionToArray(StockPosition $position): array
    {
        return [
            'id' => $position->position_id,
            'symbol' => $position->symbol,
            'quantity' => (float) $position->quantity,
            'entry_price' => (float) $position->entry_price,
            'fee' => (float) $position->fee,
            'opened_at' => $position->opened_at->format('Y-m-d H:i:s'),
        ];
    }

    private function rebuildCryptoPositions(User $user): array
    {
        $positions = [];

        foreach ($user->trades()->orderBy('created_at')->orderBy('id')->get() as $trade) {
            if ($trade->action === 'open') {
                $id = $trade->position_id ?: 'crypto_legacy_'.$trade->id;

                $positions[$id] = [
                    'id' => $id,
                    'symbol' => $trade->symbol,
                    'market' => $trade->market ?: 'spot',
                    'direction' => $trade->market === 'futures' && $trade->side === 'sell' ? 'short' : 'long',
                    'quantity' => (float) $trade->amount,
                    'entry_price' => (float) $trade->price,
                    'leverage' => max(1, (int) $trade->leverage),
                    'margin' => (float) $trade->margin,
                    'fee' => (float) $trade->fee,
                    'opened_at' => $trade->created_at->format('Y-m-d H:i:s'),
                ];

                continue;
            }

            if ($trade->action !== 'close') {
                continue;
            }

            $remaining = (float) $trade->amount;

            if ($trade->position_id) {
                $this->reduceCryptoState($positions, $trade->position_id, $remaining);

                continue;
            }

            foreach (array_keys($positions) as $id) {
                if ($remaining <= 0.00000001) {
                    break;
                }

                if ($positions[$id]['symbol'] !== $trade->symbol || $positions[$id]['market'] !== $trade->market) {
                    continue;
                }

                $closed = min($remaining, (float) $positions[$id]['quantity']);
                $this->reduceCryptoState($positions, $id, $closed);
                $remaining -= $closed;
            }
        }

        return array_values($positions);
    }

    private function reduceCryptoState(array &$positions, string $id, float $quantity): void
    {
        if (! isset($positions[$id]) || $quantity <= 0) {
            return;
        }

        $positionQuantity = (float) $positions[$id]['quantity'];
        $closeQuantity = min($quantity, $positionQuantity);

        if ($closeQuantity >= $positionQuantity) {
            unset($positions[$id]);

            return;
        }

        $ratio = $closeQuantity / $positionQuantity;
        $positions[$id]['quantity'] = round($positionQuantity - $closeQuantity, 8);
        $positions[$id]['margin'] = round((float) $positions[$id]['margin'] * (1 - $ratio), 2);
        $positions[$id]['fee'] = round((float) $positions[$id]['fee'] * (1 - $ratio), 2);
    }

    private function rebuildOptionPositions(User $user): array
    {
        $positions = [];

        foreach ($user->optionOrders()->orderBy('created_at')->orderBy('id')->get() as $order) {
            if ($order->action === 'open') {
                $id = $order->position_id ?: 'option_legacy_'.$order->id;

                $positions[$id] = [
                    'id' => $id,
                    'underlying' => $order->underlying,
                    'type' => $order->type,
                    'strike' => (float) $order->strike,
                    'expiry' => $order->expiry->format('Y-m-d'),
                    'quantity' => (int) $order->quantity,
                    'entry_premium' => (float) $order->premium,
                    'multiplier' => (int) $order->multiplier,
                    'fee' => (float) $order->fee,
                    'opened_at' => $order->created_at->format('Y-m-d H:i:s'),
                ];

                continue;
            }

            if ($order->action !== 'close' || ! $order->position_id || ! isset($positions[$order->position_id])) {
                continue;
            }

            $id = $order->position_id;
            $positionQuantity = (int) $positions[$id]['quantity'];
            $closeQuantity = min((int) $order->quantity, $positionQuantity);

            if ($closeQuantity >= $positionQuantity) {
                unset($positions[$id]);

                continue;
            }

            $ratio = $closeQuantity / $positionQuantity;
            $positions[$id]['quantity'] = $positionQuantity - $closeQuantity;
            $positions[$id]['fee'] = round((float) $positions[$id]['fee'] * (1 - $ratio), 2);
        }

        return array_values($positions);
    }

    private function rebuildStockPositions(User $user): array
    {
        $positions = [];

        foreach ($user->stockOrders()->orderBy('created_at')->orderBy('id')->get() as $order) {
            if ($order->action === 'open') {
                $id = $order->position_id ?: 'stock_legacy_'.$order->id;

                $positions[$id] = [
                    'id' => $id,
                    'symbol' => $order->symbol,
                    'quantity' => (float) $order->quantity,
                    'entry_price' => (float) $order->price,
                    'fee' => (float) $order->fee,
                    'opened_at' => $order->created_at->format('Y-m-d H:i:s'),
                ];

                continue;
            }

            if ($order->action !== 'close') {
                continue;
            }

            $remaining = (float) $order->quantity;

            if ($order->position_id) {
                $this->reduceStockState($positions, $order->position_id, $remaining);

                continue;
            }

            foreach (array_keys($positions) as $id) {
                if ($remaining <= 0.00000001) {
                    break;
                }

                if ($positions[$id]['symbol'] !== $order->symbol) {
                    continue;
                }

                $closed = min($remaining, (float) $positions[$id]['quantity']);
                $this->reduceStockState($positions, $id, $closed);
                $remaining -= $closed;
            }
        }

        return array_values($positions);
    }

    private function reduceStockState(array &$positions, string $id, float $quantity): void
    {
        if (! isset($positions[$id]) || $quantity <= 0) {
            return;
        }

        $positionQuantity = (float) $positions[$id]['quantity'];
        $closeQuantity = min($quantity, $positionQuantity);

        if ($closeQuantity >= $positionQuantity) {
            unset($positions[$id]);

            return;
        }

        $ratio = $closeQuantity / $positionQuantity;
        $positions[$id]['quantity'] = round($positionQuantity - $closeQuantity, 8);
        $positions[$id]['fee'] = round((float) $positions[$id]['fee'] * (1 - $ratio), 2);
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

    private function closeStockAt(array &$positions, int $index, float $exitPrice, float $closeQuantity): array
    {
        $position = $positions[$index];
        $positionQuantity = (float) $position['quantity'];
        $closeQuantity = min($closeQuantity, $positionQuantity);
        $ratio = $closeQuantity / $positionQuantity;
        $entryPrice = (float) $position['entry_price'];
        $entryFeeShare = round((float) $position['fee'] * $ratio, 2);
        $closeFee = round($closeQuantity * $exitPrice * 0.0006, 2);
        $gross = ($exitPrice - $entryPrice) * $closeQuantity;
        $payout = max(0, round($closeQuantity * $exitPrice - $closeFee, 2));
        $realized = round($gross - $entryFeeShare - $closeFee, 2);

        if ($closeQuantity >= $positionQuantity) {
            unset($positions[$index]);
        } else {
            $positions[$index]['quantity'] = round($positionQuantity - $closeQuantity, 8);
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
