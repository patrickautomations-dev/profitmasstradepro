<?php

namespace App\Services;

use Illuminate\Support\Carbon;
use Illuminate\Support\Collection;

class StockMarket
{
    private const MARKETS = [
        ['symbol' => 'AAPL', 'name' => 'Apple Inc.', 'exchange' => 'NASDAQ', 'sector' => 'Technology', 'price' => 231.65, 'previous_close' => 228.90, 'volume' => 48250000, 'market_cap' => '3.52T', 'color' => '#9aa7b8'],
        ['symbol' => 'MSFT', 'name' => 'Microsoft Corp.', 'exchange' => 'NASDAQ', 'sector' => 'Technology', 'price' => 428.75, 'previous_close' => 425.10, 'volume' => 21400000, 'market_cap' => '3.19T', 'color' => '#5b9bd5'],
        ['symbol' => 'NVDA', 'name' => 'NVIDIA Corp.', 'exchange' => 'NASDAQ', 'sector' => 'Semiconductors', 'price' => 138.42, 'previous_close' => 140.02, 'volume' => 312600000, 'market_cap' => '3.39T', 'color' => '#76b900'],
        ['symbol' => 'TSLA', 'name' => 'Tesla Inc.', 'exchange' => 'NASDAQ', 'sector' => 'Automotive', 'price' => 262.18, 'previous_close' => 258.40, 'volume' => 98500000, 'market_cap' => '836B', 'color' => '#e82127'],
        ['symbol' => 'AMZN', 'name' => 'Amazon.com Inc.', 'exchange' => 'NASDAQ', 'sector' => 'Consumer', 'price' => 198.34, 'previous_close' => 196.80, 'volume' => 39800000, 'market_cap' => '2.08T', 'color' => '#ff9900'],
        ['symbol' => 'META', 'name' => 'Meta Platforms Inc.', 'exchange' => 'NASDAQ', 'sector' => 'Communication', 'price' => 592.10, 'previous_close' => 588.25, 'volume' => 14200000, 'market_cap' => '1.50T', 'color' => '#0866ff'],
        ['symbol' => 'GOOGL', 'name' => 'Alphabet Inc.', 'exchange' => 'NASDAQ', 'sector' => 'Communication', 'price' => 176.55, 'previous_close' => 175.10, 'volume' => 27800000, 'market_cap' => '2.17T', 'color' => '#4285f4'],
        ['symbol' => 'SPY', 'name' => 'SPDR S&P 500 ETF', 'exchange' => 'AMEX', 'sector' => 'Index ETF', 'price' => 572.40, 'previous_close' => 570.15, 'volume' => 62100000, 'market_cap' => '600B', 'color' => '#2f6b4f'],
        ['symbol' => 'QQQ', 'name' => 'Invesco QQQ Trust', 'exchange' => 'NASDAQ', 'sector' => 'Index ETF', 'price' => 496.32, 'previous_close' => 494.80, 'volume' => 33400000, 'market_cap' => '305B', 'color' => '#7c5cff'],
        ['symbol' => 'AMD', 'name' => 'Advanced Micro Devices', 'exchange' => 'NASDAQ', 'sector' => 'Semiconductors', 'price' => 158.90, 'previous_close' => 156.20, 'volume' => 45200000, 'market_cap' => '257B', 'color' => '#ed1c24'],
        ['symbol' => 'NFLX', 'name' => 'Netflix Inc.', 'exchange' => 'NASDAQ', 'sector' => 'Communication', 'price' => 712.45, 'previous_close' => 705.30, 'volume' => 4300000, 'market_cap' => '306B', 'color' => '#e50914'],
        ['symbol' => 'JPM', 'name' => 'JPMorgan Chase & Co.', 'exchange' => 'NYSE', 'sector' => 'Financials', 'price' => 221.80, 'previous_close' => 219.95, 'volume' => 9200000, 'market_cap' => '636B', 'color' => '#5a86b5'],
        ['symbol' => 'V', 'name' => 'Visa Inc.', 'exchange' => 'NYSE', 'sector' => 'Financials', 'price' => 289.15, 'previous_close' => 287.60, 'volume' => 6100000, 'market_cap' => '562B', 'color' => '#1a1f71'],
        ['symbol' => 'JNJ', 'name' => 'Johnson & Johnson', 'exchange' => 'NYSE', 'sector' => 'Healthcare', 'price' => 164.70, 'previous_close' => 165.40, 'volume' => 7300000, 'market_cap' => '396B', 'color' => '#d7141a'],
        ['symbol' => 'WMT', 'name' => 'Walmart Inc.', 'exchange' => 'NYSE', 'sector' => 'Consumer', 'price' => 81.25, 'previous_close' => 80.60, 'volume' => 16800000, 'market_cap' => '653B', 'color' => '#0071ce'],
        ['symbol' => 'XOM', 'name' => 'Exxon Mobil Corp.', 'exchange' => 'NYSE', 'sector' => 'Energy', 'price' => 118.40, 'previous_close' => 117.10, 'volume' => 15400000, 'market_cap' => '521B', 'color' => '#e21b22'],
        ['symbol' => 'DIS', 'name' => 'The Walt Disney Co.', 'exchange' => 'NYSE', 'sector' => 'Communication', 'price' => 96.85, 'previous_close' => 95.90, 'volume' => 12300000, 'market_cap' => '176B', 'color' => '#113ccf'],
        ['symbol' => 'BA', 'name' => 'The Boeing Co.', 'exchange' => 'NYSE', 'sector' => 'Industrials', 'price' => 154.30, 'previous_close' => 152.75, 'volume' => 8100000, 'market_cap' => '95B', 'color' => '#1f4f9c'],
        ['symbol' => 'INTC', 'name' => 'Intel Corp.', 'exchange' => 'NASDAQ', 'sector' => 'Semiconductors', 'price' => 24.65, 'previous_close' => 25.10, 'volume' => 54200000, 'market_cap' => '105B', 'color' => '#0071c5'],
        ['symbol' => 'COIN', 'name' => 'Coinbase Global Inc.', 'exchange' => 'NASDAQ', 'sector' => 'Financials', 'price' => 245.80, 'previous_close' => 240.15, 'volume' => 9700000, 'market_cap' => '61B', 'color' => '#0052ff'],
        ['symbol' => 'PLTR', 'name' => 'Palantir Technologies', 'exchange' => 'NASDAQ', 'sector' => 'Technology', 'price' => 42.10, 'previous_close' => 41.35, 'volume' => 62300000, 'market_cap' => '95B', 'color' => '#101113'],
        ['symbol' => 'UBER', 'name' => 'Uber Technologies Inc.', 'exchange' => 'NYSE', 'sector' => 'Technology', 'price' => 72.30, 'previous_close' => 71.55, 'volume' => 18700000, 'market_cap' => '151B', 'color' => '#0f0f0f'],
        ['symbol' => 'KO', 'name' => 'The Coca-Cola Co.', 'exchange' => 'NYSE', 'sector' => 'Consumer', 'price' => 62.95, 'previous_close' => 63.30, 'volume' => 13500000, 'market_cap' => '271B', 'color' => '#f40009'],
        ['symbol' => 'PFE', 'name' => 'Pfizer Inc.', 'exchange' => 'NYSE', 'sector' => 'Healthcare', 'price' => 25.60, 'previous_close' => 25.85, 'volume' => 28400000, 'market_cap' => '145B', 'color' => '#0093d0'],
    ];

    public function markets(): array
    {
        return collect(self::MARKETS)
            ->map(fn (array $market) => $this->decorate($market))
            ->values()
            ->all();
    }

    public function symbols(): array
    {
        return collect(self::MARKETS)->pluck('symbol')->all();
    }

    public function find(string $symbol): ?array
    {
        $market = collect(self::MARKETS)->firstWhere('symbol', strtoupper($symbol));

        return $market ? $this->decorate($market) : null;
    }

    public function price(string $symbol): ?float
    {
        return $this->find($symbol)['price'] ?? null;
    }

    public function quotes(): Collection
    {
        return collect($this->markets())
            ->mapWithKeys(fn (array $market) => [
                $market['symbol'] => collect($market)->only([
                    'symbol',
                    'price',
                    'change',
                    'change_percent',
                    'direction',
                    'volume',
                ])->all(),
            ]);
    }

    public function isMarketOpen(): bool
    {
        $now = Carbon::now('America/New_York');

        return $now->isWeekday() && $now->between(
            $now->copy()->setTime(9, 30),
            $now->copy()->setTime(16, 0),
        );
    }

    private function decorate(array $market): array
    {
        $change = round($market['price'] - $market['previous_close'], 2);
        $percent = $market['previous_close'] > 0
            ? round(($change / $market['previous_close']) * 100, 2)
            : 0.0;

        return [
            ...$market,
            'change' => $change,
            'change_percent' => $percent,
            'direction' => $change >= 0 ? 'up' : 'down',
            'tv' => $market['exchange'].':'.$market['symbol'],
            'monogram' => substr($market['symbol'], 0, 2),
            'range_low' => round($market['price'] * 0.991, 2),
            'range_high' => round($market['price'] * 1.012, 2),
            'open' => round(($market['previous_close'] + $market['price']) / 2, 2),
        ];
    }
}
