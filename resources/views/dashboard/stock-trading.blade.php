@extends('layouts.dashboard')

@section('title', 'Stock Trading - Profit Mass Trade Pro')
@section('breadcrumb', 'Stock Trading')

@php
    $kycVerified = (bool) ($kycVerified ?? (session('profitmasstradepro_kyc.status') === 'verified'));
    $selectedSymbol = strtoupper((string) request('s', $markets[0]['symbol'] ?? 'AAPL'));
    $selected = collect($markets)->firstWhere('symbol', $selectedSymbol) ?? ($markets[0] ?? null);
    $selectedSymbol = $selected['symbol'] ?? 'AAPL';
    $heldBySymbol = collect($holdings)->groupBy('symbol')->map(fn ($rows) => round($rows->sum('quantity'), 8));
    $heldForSelected = (float) ($heldBySymbol[$selectedSymbol] ?? 0);
    $gainers = collect($markets)->sortByDesc('change_percent')->take(4);
    $losers = collect($markets)->sortBy('change_percent')->take(4);
@endphp

@push('styles')
    <style>
        .stock-panel {
            border: 1px solid #e5e7eb;
            border-radius: 14px;
            background: #fff;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.04);
        }

        .stock-item {
            display: flex;
            width: 100%;
            align-items: center;
            gap: 10px;
            border-radius: 10px;
            padding: 9px 8px;
            text-align: left;
            transition: background 140ms ease;
        }

        .stock-item:hover {
            background: #f6f8f6;
        }

        .stock-item.is-active {
            background: rgba(37, 106, 70, 0.07);
        }

        .stock-item.is-active .stock-symbol {
            color: #256A46;
        }

        .stock-tab,
        .seg-btn {
            transition: background 140ms ease, color 140ms ease;
        }

        .stock-tab.is-active {
            background: #eef2ef;
            color: #256A46;
        }

        .seg-btn.is-active-buy {
            background: #256A46;
            color: #fff;
        }

        .seg-btn.is-active-sell {
            background: #dc2626;
            color: #fff;
        }

        .seg-btn.is-active-type {
            background: #fff;
            color: #111827;
            box-shadow: 0 1px 2px rgba(16, 24, 40, 0.12);
        }

        .stock-scroll {
            scrollbar-width: thin;
            scrollbar-color: #d1d5db transparent;
        }

        .stock-scroll::-webkit-scrollbar {
            width: 6px;
        }

        .stock-scroll::-webkit-scrollbar-thumb {
            border-radius: 999px;
            background: #d1d5db;
        }

        .up {
            color: #059669;
        }

        .down {
            color: #dc2626;
        }

        .num {
            font-variant-numeric: tabular-nums;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-4">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Stocks</h1>
                <p class="mt-1 text-sm text-gray-500">Buy and sell US stocks with your trading balance. Positions settle instantly.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span id="marketStatusChip" class="inline-flex items-center gap-2 rounded-full border px-3 py-1.5 text-xs font-semibold {{ $marketOpen ? 'border-emerald-200 bg-emerald-50 text-emerald-700' : 'border-amber-200 bg-amber-50 text-amber-700' }}">
                    <span class="h-1.5 w-1.5 rounded-full {{ $marketOpen ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                    {{ $marketOpen ? 'Market open' : 'Market closed' }}
                </span>
                <span class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-xs font-semibold text-gray-600">
                    <i data-lucide="wallet" class="h-3.5 w-3.5 text-[#256A46]"></i>
                    ${{ number_format($available, 2) }} available
                </span>
            </div>
        </div>

        @include('partials.kyc-trade-notice')

        <div class="flex items-start gap-2.5 rounded-xl border border-amber-200 bg-amber-50 px-3.5 py-3 text-xs leading-relaxed text-amber-800">
            <i data-lucide="info" class="mt-0.5 h-4 w-4 shrink-0 text-amber-600"></i>
            <p><span class="font-semibold">Price-tracking contract.</span> Positions follow the US stock price and settle in USD from your trading balance. Orders fill at the latest available quote.</p>
        </div>

        @unless ($marketOpen)
            <div class="flex items-start gap-2.5 rounded-xl border border-gray-200 bg-white px-3.5 py-3 text-xs leading-relaxed text-gray-600">
                <i data-lucide="clock" class="mt-0.5 h-4 w-4 shrink-0 text-amber-500"></i>
                <p>The US market is closed. Quotes reflect the last available price; orders still settle at the latest quote from your trading balance.</p>
            </div>
        @endunless

        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
            <div class="stock-panel p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-gray-400">Portfolio value</p>
                <p class="mt-1.5 font-mono text-xl font-semibold text-gray-900">${{ number_format($portfolioValue, 2) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">{{ count($holdings) }} open position{{ count($holdings) === 1 ? '' : 's' }}</p>
            </div>
            <div class="stock-panel p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-gray-400">Invested</p>
                <p class="mt-1.5 font-mono text-xl font-semibold text-gray-900">${{ number_format($investedValue, 2) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Cost basis of open positions</p>
            </div>
            <div class="stock-panel p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-gray-400">Unrealized P&amp;L</p>
                <p class="mt-1.5 font-mono text-xl font-semibold {{ $unrealizedPnl >= 0 ? 'text-emerald-600' : 'text-red-500' }}">{{ $unrealizedPnl >= 0 ? '+' : '-' }}${{ number_format(abs($unrealizedPnl), 2) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Marked to the latest quote</p>
            </div>
            <div class="stock-panel p-4">
                <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-gray-400">Realized P&amp;L</p>
                <p class="mt-1.5 font-mono text-xl font-semibold {{ $realizedPnl >= 0 ? 'text-emerald-600' : 'text-red-500' }}">{{ $realizedPnl >= 0 ? '+' : '-' }}${{ number_format(abs($realizedPnl), 2) }}</p>
                <p class="mt-0.5 text-[11px] text-gray-500">Lifetime stock trading result</p>
            </div>
        </div>

        <div class="grid gap-3 lg:grid-cols-[250px_minmax(0,1fr)_330px]">
            <aside class="stock-panel hidden self-start p-3 lg:block">
                <div class="relative">
                    <i data-lucide="search" class="absolute left-3 top-1/2 h-3.5 w-3.5 -translate-y-1/2 text-gray-400"></i>
                    <input id="stockSearch" type="search" placeholder="Search stocks" aria-label="Search stocks"
                        class="h-9 w-full rounded-lg border border-gray-200 bg-gray-50 pl-9 pr-3 text-xs text-gray-700 outline-none transition focus:border-[#256A46]/40 focus:bg-white">
                </div>
                <div id="stockList" class="stock-scroll mt-2 max-h-[620px] space-y-0.5 overflow-y-auto pr-0.5">
                    @foreach ($markets as $market)
                        <button type="button" class="stock-item {{ $market['symbol'] === $selectedSymbol ? 'is-active' : '' }}" data-symbol="{{ $market['symbol'] }}" data-search="{{ strtolower($market['symbol'].' '.$market['name']) }}">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-bold text-white" style="background-color: {{ $market['color'] }}">{{ $market['monogram'] }}</span>
                            <span class="min-w-0 flex-1">
                                <span class="stock-symbol block text-[13px] font-semibold text-gray-900">{{ $market['symbol'] }}</span>
                                <span class="block truncate text-[11px] text-gray-500">{{ $market['name'] }}</span>
                            </span>
                            <span class="shrink-0 text-right">
                                <span class="num block text-[12px] font-semibold text-gray-900">${{ number_format($market['price'], 2) }}</span>
                                <span class="num block text-[10.5px] {{ $market['direction'] === 'up' ? 'up' : 'down' }}">{{ $market['change'] >= 0 ? '+' : '' }}{{ number_format($market['change_percent'], 2) }}%</span>
                            </span>
                        </button>
                    @endforeach
                    <p id="stockListEmpty" class="hidden py-8 text-center text-xs text-gray-400">No stocks match your search.</p>
                </div>
            </aside>

            <div class="min-w-0 space-y-3">
                <div class="stock-panel px-4 py-3">
                    <div class="flex flex-wrap items-center gap-3 md:gap-6">
                        <div class="flex min-w-0 items-center gap-2.5">
                            <span id="quoteMonogram" class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-[11px] font-bold text-white" style="background-color: {{ $selected['color'] ?? '#256A46' }}">{{ $selected['monogram'] ?? substr($selectedSymbol, 0, 2) }}</span>
                            <div class="min-w-0">
                                <div class="flex items-center gap-1.5">
                                    <span id="quoteSymbol" class="text-[15px] font-bold text-gray-900 md:text-[17px]">{{ $selectedSymbol }}</span>
                                    <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[9px] font-semibold uppercase tracking-wide text-gray-500">{{ $selected['exchange'] ?? 'NASDAQ' }}</span>
                                </div>
                                <p id="quoteName" class="truncate text-[11px] text-gray-500">{{ $selected['name'] ?? '' }}</p>
                            </div>
                        </div>
                        <div>
                            <p id="quotePrice" class="num text-lg font-semibold text-gray-900 md:text-xl">${{ number_format($selected['price'] ?? 0, 2) }}</p>
                            <p id="quoteChange" class="num text-[11px] {{ ($selected['direction'] ?? 'up') === 'up' ? 'up' : 'down' }}">{{ ($selected['change'] ?? 0) >= 0 ? '+' : '' }}${{ number_format(abs($selected['change'] ?? 0), 2) }} ({{ ($selected['change_percent'] ?? 0) >= 0 ? '+' : '' }}{{ number_format($selected['change_percent'] ?? 0, 2) }}%)</p>
                        </div>
                        <div class="hidden gap-6 text-[11px] sm:flex">
                            <div>
                                <p class="text-gray-400">Day high</p>
                                <p id="quoteHigh" class="num mt-0.5 font-semibold text-gray-800">${{ number_format($selected['range_high'] ?? 0, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400">Day low</p>
                                <p id="quoteLow" class="num mt-0.5 font-semibold text-gray-800">${{ number_format($selected['range_low'] ?? 0, 2) }}</p>
                            </div>
                            <div>
                                <p class="text-gray-400">Volume</p>
                                <p id="quoteVolume" class="num mt-0.5 font-semibold text-gray-800">{{ number_format(($selected['volume'] ?? 0) / 1000000, 1) }}M</p>
                            </div>
                        </div>
                        <div class="ml-auto hidden text-right text-[10.5px] text-gray-400 md:block">
                            <p>Market cap</p>
                            <p id="quoteMarketCap" class="num mt-0.5 font-semibold text-gray-600">{{ $selected['market_cap'] ?? '--' }}</p>
                        </div>
                    </div>
                </div>

                <div class="stock-panel flex h-[440px] flex-col overflow-hidden">
                    <div class="flex items-center justify-between border-b border-gray-200 px-3 py-1.5">
                        <div id="chartTabs" class="flex items-center gap-0.5">
                            @foreach (['1' => '1m', '15' => '15m', '60' => '1H', '240' => '4H', 'D' => '1D'] as $interval => $label)
                                <button type="button" class="stock-tab {{ $interval === '60' ? 'is-active' : '' }} num h-7 rounded-md px-2 text-[11px] font-semibold text-gray-500" data-interval="{{ $interval }}">{{ $label }}</button>
                            @endforeach
                        </div>
                        <a href="https://www.tradingview.com/symbols/{{ str_replace(':', '-', $selected['tv'] ?? ('NASDAQ:'.$selectedSymbol)) }}/" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-1 text-[11px] font-semibold text-[#256A46] hover:underline">
                            Full chart <i data-lucide="arrow-up-right" class="h-3 w-3"></i>
                        </a>
                    </div>
                    <div id="stockChart" class="min-h-0 flex-1 bg-gray-50"></div>
                </div>

                <div class="stock-panel overflow-hidden">
                    <div class="flex items-center gap-2 border-b border-gray-200 px-3.5 py-2.5">
                        <i data-lucide="briefcase-business" class="h-3.5 w-3.5 text-[#256A46]"></i>
                        <span class="text-[13px] font-semibold text-gray-900">Stock positions</span>
                        <span class="num text-[11px] text-gray-400">{{ count($holdings) }}</span>
                        @if (! $marketOpen && count($holdings) > 0)
                            <span class="ml-auto flex items-center gap-1 text-[11px] text-amber-600"><i data-lucide="clock" class="h-3 w-3"></i> Closing uses the last quote</span>
                        @endif
                    </div>
                    @forelse ($holdings as $holding)
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-1.5 border-b border-gray-100 px-3.5 py-2.5 last:border-0">
                            <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-bold text-white" style="background-color: {{ $holding['color'] }}">{{ substr($holding['symbol'], 0, 2) }}</span>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-1.5 text-[13px] font-semibold text-gray-900">
                                    {{ $holding['symbol'] }}
                                    <span class="text-[10px] font-bold uppercase text-emerald-600">Long</span>
                                </div>
                                <p class="num truncate text-[11px] text-gray-500">{{ rtrim(rtrim(number_format($holding['quantity'], 8, '.', ''), '0'), '.') }} shares @ ${{ number_format($holding['entry_price'], 2) }} &middot; Mark ${{ number_format($holding['price'], 2) }}</p>
                            </div>
                            <div class="text-right">
                                <p class="num text-[12.5px] font-semibold {{ $holding['unrealized_pnl'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">{{ $holding['unrealized_pnl'] >= 0 ? '+' : '-' }}${{ number_format(abs($holding['unrealized_pnl']), 2) }}</p>
                                <p class="num text-[10.5px] {{ $holding['unrealized_percent'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">{{ $holding['unrealized_percent'] >= 0 ? '+' : '' }}{{ number_format($holding['unrealized_percent'], 2) }}%</p>
                            </div>
                            <form action="{{ route('stock.close') }}" method="POST" onsubmit="return confirm('Close this {{ $holding['symbol'] }} position at the market price?');">
                                @csrf
                                <input type="hidden" name="position_id" value="{{ $holding['id'] }}">
                                <button type="submit" @disabled(! $kycVerified) class="rounded-lg border border-gray-200 px-2.5 py-1 text-[11px] font-semibold text-gray-600 transition hover:border-[#256A46]/30 hover:text-[#256A46] disabled:cursor-not-allowed disabled:opacity-50">Close</button>
                            </form>
                        </div>
                    @empty
                        <p class="px-5 py-8 text-center text-xs text-gray-400">No open stock positions. Place your first order from the ticket.</p>
                    @endforelse
                </div>
            </div>

            <div class="space-y-3">
                <div class="stock-panel p-3.5">
                    <div class="flex items-center justify-between">
                        <h2 class="text-[13px] font-semibold text-gray-900">Order ticket</h2>
                        <span id="orderTicker" class="rounded bg-[#256A46]/[0.08] px-2 py-0.5 text-[10px] font-bold text-[#256A46]">{{ $selectedSymbol }}</span>
                    </div>

                    <form action="{{ route('stock.trade') }}" method="POST" id="stockOrderForm" class="mt-3 space-y-3">
                        @csrf
                        <input type="hidden" name="symbol" id="orderSymbol" value="{{ $selectedSymbol }}">
                        <input type="hidden" name="side" id="orderSide" value="buy">
                        <input type="hidden" name="type" id="orderType" value="market">

                        <div class="grid grid-cols-2 gap-1 rounded-xl bg-gray-100 p-1 ring-1 ring-gray-200">
                            <button type="button" class="seg-btn is-active-buy h-8 rounded-lg text-[12.5px] font-bold text-gray-500" data-side="buy">Buy</button>
                            <button type="button" class="seg-btn h-8 rounded-lg text-[12.5px] font-bold text-gray-500" data-side="sell">Sell</button>
                        </div>

                        <div class="flex items-center justify-between text-[11.5px]">
                            <span class="text-gray-400">Available balance</span>
                            <span id="orderAvailable" class="num font-semibold text-gray-800">${{ number_format($available, 2) }}</span>
                        </div>
                        <div class="flex items-center justify-between text-[11.5px]">
                            <span class="text-gray-400">{{ $selectedSymbol }} shares held</span>
                            <span id="orderHeld" class="num font-semibold text-gray-800">{{ rtrim(rtrim(number_format($heldForSelected, 8, '.', ''), '0'), '.') }}</span>
                        </div>

                        <div class="grid grid-cols-2 gap-1 rounded-xl bg-gray-100 p-1 ring-1 ring-gray-200">
                            <button type="button" class="seg-btn is-active-type h-7 rounded-lg text-[11px] font-semibold text-gray-500" data-type="market">Market</button>
                            <button type="button" class="seg-btn h-7 rounded-lg text-[11px] font-semibold text-gray-500" data-type="limit">Limit</button>
                        </div>

                        <div>
                            <label for="orderQuantity" class="text-[10px] font-bold uppercase tracking-[0.12em] text-gray-400">Quantity (shares)</label>
                            <input id="orderQuantity" name="quantity" type="number" min="0" step="0.00000001" inputmode="decimal" placeholder="0"
                                class="num mt-1.5 h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 text-right text-sm font-semibold text-gray-900 outline-none focus:border-[#256A46]/50 focus:bg-white">
                        </div>

                        <div id="limitPriceWrap" class="hidden">
                            <label for="orderLimitPrice" class="text-[10px] font-bold uppercase tracking-[0.12em] text-gray-400">Limit price (USD)</label>
                            <input id="orderLimitPrice" name="limit_price" type="number" min="0" step="0.01" inputmode="decimal" placeholder="{{ number_format($selected['price'] ?? 0, 2) }}"
                                class="num mt-1.5 h-10 w-full rounded-xl border border-gray-200 bg-gray-50 px-3 text-right text-sm font-semibold text-gray-900 outline-none focus:border-[#256A46]/50 focus:bg-white">
                        </div>

                        <div class="flex gap-1.5">
                            @foreach ([25, 50, 75, 100] as $pct)
                                <button type="button" class="quick-qty num h-7 flex-1 rounded-md border border-gray-200 text-[11px] text-gray-500 transition hover:text-gray-900" data-pct="{{ $pct }}">{{ $pct }}%</button>
                            @endforeach
                        </div>

                        <div class="space-y-1 rounded-xl border border-gray-200 bg-gray-50 p-2.5 text-[11.5px]">
                            <div class="flex justify-between"><span class="text-gray-400">Est. price</span><span id="orderPrice" class="num text-gray-800">${{ number_format($selected['price'] ?? 0, 2) }}</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">Est. fee</span><span id="orderFee" class="num text-gray-800">$0.00</span></div>
                            <div class="flex justify-between"><span class="text-gray-400" id="orderEstimateLabel">Est. cost</span><span id="orderEstimate" class="num font-semibold text-gray-900">$0.00</span></div>
                        </div>

                        <p id="orderWarning" class="hidden rounded-lg bg-red-50 px-2.5 py-1.5 text-[11px] font-medium text-red-600"></p>

                        <div id="reviewBox" class="hidden space-y-3 rounded-xl border border-[#256A46]/20 bg-[#256A46]/[0.04] p-3">
                            <p id="reviewTitle" class="text-[12.5px] font-semibold text-gray-900">Confirm order</p>
                            <div class="space-y-1 text-[11.5px]">
                                <div class="flex justify-between"><span class="text-gray-400">Side</span><span id="reviewSide" class="font-semibold text-gray-800">Buy</span></div>
                                <div class="flex justify-between"><span class="text-gray-400">Quantity</span><span id="reviewQty" class="num text-gray-800">0</span></div>
                                <div class="flex justify-between"><span class="text-gray-400">Order type</span><span id="reviewType" class="text-gray-800">Market</span></div>
                                <div class="flex justify-between"><span class="text-gray-400">Estimated total</span><span id="reviewTotal" class="num font-semibold text-gray-900">$0.00</span></div>
                            </div>
                            <div class="grid grid-cols-2 gap-2">
                                <button type="button" id="reviewBack" class="h-9 rounded-lg border border-gray-200 bg-white text-[11.5px] font-semibold text-gray-600 transition hover:bg-gray-50">Back</button>
                                <button type="submit" @disabled(! $kycVerified) class="h-9 rounded-lg bg-[#256A46] text-[11.5px] font-semibold text-white transition hover:bg-[#1d5738] disabled:cursor-not-allowed disabled:opacity-50">Confirm</button>
                            </div>
                        </div>

                        <button type="button" id="reviewBtn" class="h-10 w-full rounded-xl bg-[#256A46] text-[12px] font-semibold text-white transition hover:bg-[#1d5738]">Review buy {{ $selectedSymbol }}</button>

                        <p class="text-[10.5px] leading-relaxed text-gray-400">Orders are filled at the latest quote. Stock trades settle in USD from your available balance.</p>
                    </form>
                </div>

                <div class="stock-panel overflow-hidden">
                    <div class="flex items-center gap-2 border-b border-gray-200 px-3.5 py-2.5">
                        <i data-lucide="radio" class="h-3.5 w-3.5 text-[#256A46]"></i>
                        <span class="text-[13px] font-semibold text-gray-900">Signals</span>
                        <span class="num ml-auto text-[11px] text-gray-400">{{ $gainers->count() + $losers->count() }} ideas</span>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach ($gainers as $signal)
                            <button type="button" class="signal-row flex w-full items-center gap-2.5 px-3.5 py-2.5 text-left transition hover:bg-gray-50" data-signal-symbol="{{ $signal['symbol'] }}">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-bold text-white" style="background-color: {{ $signal['color'] }}">{{ $signal['monogram'] }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[12.5px] font-semibold text-gray-900">{{ $signal['symbol'] }}</span>
                                    <span class="block text-[10.5px] text-gray-500">Top gainer &middot; {{ $signal['sector'] }}</span>
                                </span>
                                <span class="text-right">
                                    <span class="num block text-[11.5px] font-semibold text-emerald-600">+{{ number_format($signal['change_percent'], 2) }}%</span>
                                    <span class="block text-[10px] text-gray-400">Select</span>
                                </span>
                            </button>
                        @endforeach
                        @foreach ($losers as $signal)
                            <button type="button" class="signal-row flex w-full items-center gap-2.5 px-3.5 py-2.5 text-left transition hover:bg-gray-50" data-signal-symbol="{{ $signal['symbol'] }}">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full text-[10px] font-bold text-white" style="background-color: {{ $signal['color'] }}">{{ $signal['monogram'] }}</span>
                                <span class="min-w-0 flex-1">
                                    <span class="block text-[12.5px] font-semibold text-gray-900">{{ $signal['symbol'] }}</span>
                                    <span class="block text-[10.5px] text-gray-500">Top decliner &middot; {{ $signal['sector'] }}</span>
                                </span>
                                <span class="text-right">
                                    <span class="num block text-[11.5px] font-semibold text-red-500">{{ number_format($signal['change_percent'], 2) }}%</span>
                                    <span class="block text-[10px] text-gray-400">Select</span>
                                </span>
                            </button>
                        @endforeach
                    </div>
                    <p class="border-t border-gray-100 px-3.5 py-2 text-[10.5px] leading-relaxed text-gray-400">Signals are ideas, not advice. Every order still needs your confirmation.</p>
                </div>
            </div>
        </div>

        <div class="stock-panel overflow-hidden">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-3.5">
                <div>
                    <h2 class="text-[13px] font-semibold text-gray-900">Recent stock orders</h2>
                    <p class="mt-0.5 text-[10.5px] text-gray-500">Your latest fills and position closes.</p>
                </div>
                <a href="{{ route('transactions.earnings') }}" class="text-[11px] font-semibold text-[#256A46] hover:underline">View earnings</a>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full text-left text-[11.5px]">
                    <thead class="bg-gray-50 text-[9px] font-bold uppercase tracking-[0.12em] text-gray-400">
                        <tr>
                            <th class="whitespace-nowrap px-5 py-3">Time</th>
                            <th class="px-3 py-3">Stock</th>
                            <th class="px-3 py-3">Side</th>
                            <th class="px-3 py-3">Type</th>
                            <th class="px-3 py-3">Quantity</th>
                            <th class="px-3 py-3">Price</th>
                            <th class="px-3 py-3">Value</th>
                            <th class="px-3 py-3">Fee</th>
                            <th class="px-3 py-3">Realized P&amp;L</th>
                            <th class="px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($orders as $order)
                            <tr class="text-gray-600">
                                <td class="whitespace-nowrap px-5 py-3 text-[10.5px] text-gray-400">{{ \Illuminate\Support\Carbon::parse($order['date'])->format('M j, H:i') }}</td>
                                <td class="px-3 py-3 font-semibold text-gray-900">{{ $order['symbol'] }}</td>
                                <td class="px-3 py-3"><span class="rounded-full px-2 py-0.5 text-[9px] font-bold uppercase {{ $order['side'] === 'buy' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">{{ $order['side'] }}</span></td>
                                <td class="px-3 py-3 capitalize">{{ $order['type'] }}</td>
                                <td class="num px-3 py-3">{{ rtrim(rtrim(number_format($order['quantity'], 8, '.', ''), '0'), '.') }}</td>
                                <td class="num px-3 py-3">${{ number_format($order['price'], 2) }}</td>
                                <td class="num px-3 py-3">${{ number_format($order['notional'], 2) }}</td>
                                <td class="num px-3 py-3">${{ number_format($order['fee'], 2) }}</td>
                                <td class="num px-3 py-3 {{ $order['realized_pnl'] === null ? 'text-gray-400' : ($order['realized_pnl'] >= 0 ? 'text-emerald-600' : 'text-red-500') }}">{{ $order['realized_pnl'] === null ? '-' : (($order['realized_pnl'] >= 0 ? '+' : '-').'$'.number_format(abs($order['realized_pnl']), 2)) }}</td>
                                <td class="px-5 py-3"><span class="rounded-full bg-emerald-50 px-2 py-0.5 text-[9px] font-bold uppercase text-emerald-700">{{ $order['status'] }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="px-5 py-10 text-center text-xs text-gray-400">No stock orders yet. Your first fill will appear here.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const markets = @json(collect($markets)->keyBy('symbol'));
            const holdings = @json($heldBySymbol);
            const available = {{ (float) $available }};
            const kycVerified = @json($kycVerified);
            const kycUrl = @json(route('kyc.status'));
            let selected = @json($selectedSymbol);
            let side = 'buy';
            let orderType = 'market';
            let interval = '60';

            const money = (value) => '$' + Number(value || 0).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const qty = (value) => Number(value || 0).toLocaleString('en-US', { maximumFractionDigits: 8 });
            const market = () => markets[selected] || Object.values(markets)[0];

            const el = (id) => document.getElementById(id);

            function renderChart() {
                const row = market();
                const container = el('stockChart');
                if (!row || !container) return;

                container.innerHTML = '';
                const iframe = document.createElement('iframe');
                iframe.src = 'https://s.tradingview.com/widgetembed/?symbol=' + encodeURIComponent(row.tv)
                    + '&interval=' + interval + '&theme=light&style=1&locale=en&timezone=Etc%2FUTC'
                    + '&withdateranges=1&hidesidetoolbar=0&symboledit=1&saveimage=0&toolbarbg=F1F3F6&studies=%5B%5D';
                iframe.style.width = '100%';
                iframe.style.height = '100%';
                iframe.style.border = '0';
                iframe.setAttribute('allowfullscreen', 'true');
                iframe.setAttribute('loading', 'lazy');
                iframe.setAttribute('title', row.symbol + ' live chart');
                container.appendChild(iframe);
            }

            function updateQuote() {
                const row = market();
                if (!row) return;

                el('quoteSymbol').textContent = row.symbol;
                el('quoteName').textContent = row.name;
                el('quotePrice').textContent = money(row.price);
                el('quoteChange').textContent = (row.change >= 0 ? '+' : '-') + money(Math.abs(row.change)) + ' (' + (row.change_percent >= 0 ? '+' : '') + Number(row.change_percent).toFixed(2) + '%)';
                el('quoteChange').className = 'num text-[11px] ' + (row.direction === 'up' ? 'up' : 'down');
                el('quoteHigh').textContent = money(row.range_high);
                el('quoteLow').textContent = money(row.range_low);
                el('quoteVolume').textContent = Number(row.volume / 1000000).toFixed(1) + 'M';
                el('quoteMarketCap').textContent = row.market_cap || '--';
                el('quoteMonogram').textContent = row.monogram;
                el('quoteMonogram').style.backgroundColor = row.color;

                el('orderTicker').textContent = row.symbol;
                el('orderSymbol').value = row.symbol;
                el('orderLimitPrice').placeholder = Number(row.price).toFixed(2);
                el('orderHeld').textContent = qty(holdings[row.symbol] || 0);
                el('reviewBtn').textContent = 'Review ' + side + ' ' + row.symbol;
                el('orderPrice').textContent = money(currentPrice());
                document.querySelectorAll('[data-symbol]').forEach(function (button) {
                    button.classList.toggle('is-active', button.dataset.symbol === row.symbol);
                });
            }

            function selectSymbol(symbol) {
                if (!markets[symbol]) return;
                selected = symbol;
                el('orderQuantity').value = '';
                hideReview();
                updateQuote();
                updateEstimate();
                renderChart();

                const url = new URL(window.location.href);
                url.searchParams.set('s', symbol);
                window.history.replaceState({}, '', url);
            }

            function currentPrice() {
                const row = market();
                if (!row) return 0;
                if (orderType === 'limit') {
                    const limit = parseFloat(el('orderLimitPrice').value);
                    if (limit > 0) return limit;
                }
                return Number(row.price) || 0;
            }

            function updateEstimate() {
                const quantity = parseFloat(el('orderQuantity').value) || 0;
                const price = currentPrice();
                const notional = quantity * price;
                const fee = notional * 0.0006;
                const total = side === 'buy' ? notional + fee : Math.max(0, notional - fee);
                const held = Number(holdings[selected] || 0);

                el('orderPrice').textContent = money(price);
                el('orderFee').textContent = money(fee);
                el('orderEstimateLabel').textContent = side === 'buy' ? 'Est. cost' : 'Est. proceeds';
                el('orderEstimate').textContent = money(total);

                let warning = '';
                if (side === 'buy' && total > available) {
                    warning = 'Insufficient funds. This order needs ' + money(total) + ' but you have ' + money(available) + '.';
                }
                if (side === 'sell' && quantity > held) {
                    warning = 'You only hold ' + qty(held) + ' ' + selected + ' shares.';
                }
                if (quantity <= 0) {
                    warning = '';
                }

                const warningEl = el('orderWarning');
                warningEl.textContent = warning;
                warningEl.classList.toggle('hidden', warning === '');
                el('reviewBtn').textContent = ! kycVerified ? 'Verify KYC to trade' : (quantity > 0 ? 'Review ' + side + ' ' + selected : 'Enter a quantity');
                el('reviewBtn').disabled = ! kycVerified || quantity <= 0 || warning !== '';
                el('reviewBtn').classList.toggle('opacity-60', el('reviewBtn').disabled);
            }

            function updateSideButtons() {
                document.querySelectorAll('[data-side]').forEach(function (button) {
                    button.classList.remove('is-active-buy', 'is-active-sell');
                    if (button.dataset.side === side) {
                        button.classList.add(side === 'buy' ? 'is-active-buy' : 'is-active-sell');
                    }
                });
                el('orderSide').value = side;
                el('reviewBtn').textContent = 'Review ' + side + ' ' + selected;
            }

            function updateTypeButtons() {
                document.querySelectorAll('[data-type]').forEach(function (button) {
                    button.classList.toggle('is-active-type', button.dataset.type === orderType);
                });
                el('orderType').value = orderType;
                el('limitPriceWrap').classList.toggle('hidden', orderType !== 'limit');
                el('orderLimitPrice').required = orderType === 'limit';
                updateEstimate();
            }

            function hideReview() {
                el('reviewBox').classList.add('hidden');
                el('reviewBtn').classList.remove('hidden');
            }

            function showReview() {
                if (! kycVerified) {
                    window.location.href = kycUrl;
                    return;
                }

                const quantity = parseFloat(el('orderQuantity').value) || 0;
                const price = currentPrice();
                const notional = quantity * price;
                const fee = notional * 0.0006;
                const total = side === 'buy' ? notional + fee : Math.max(0, notional - fee);

                el('reviewTitle').textContent = 'Confirm ' + side + ' ' + selected;
                el('reviewSide').textContent = side === 'buy' ? 'Buy' : 'Sell';
                el('reviewQty').textContent = qty(quantity) + ' shares';
                el('reviewType').textContent = orderType === 'limit' ? 'Limit @ ' + money(price) : 'Market';
                el('reviewTotal').textContent = money(total);
                el('reviewBox').classList.remove('hidden');
                el('reviewBtn').classList.add('hidden');
            }

            document.querySelectorAll('[data-symbol]').forEach(function (button) {
                button.addEventListener('click', function () { selectSymbol(button.dataset.symbol); });
            });

            document.querySelectorAll('[data-signal-symbol]').forEach(function (button) {
                button.addEventListener('click', function () {
                    selectSymbol(button.dataset.signalSymbol);
                    el('orderQuantity').focus();
                });
            });

            document.querySelectorAll('[data-side]').forEach(function (button) {
                button.addEventListener('click', function () {
                    side = button.dataset.side;
                    el('orderQuantity').value = '';
                    hideReview();
                    updateSideButtons();
                    updateEstimate();
                });
            });

            document.querySelectorAll('[data-type]').forEach(function (button) {
                button.addEventListener('click', function () {
                    orderType = button.dataset.type;
                    hideReview();
                    updateTypeButtons();
                });
            });

            document.querySelectorAll('[data-interval]').forEach(function (button) {
                button.addEventListener('click', function () {
                    interval = button.dataset.interval;
                    document.querySelectorAll('[data-interval]').forEach(function (tab) {
                        tab.classList.toggle('is-active', tab === button);
                    });
                    renderChart();
                });
            });

            document.querySelectorAll('.quick-qty').forEach(function (button) {
                button.addEventListener('click', function () {
                    const pct = Number(button.dataset.pct) / 100;
                    const price = currentPrice() || 1;
                    let quantity = 0;

                    if (side === 'sell') {
                        quantity = Number(holdings[selected] || 0) * pct;
                    } else {
                        quantity = Math.floor((available * pct * 0.999) / price * 100) / 100;
                    }

                    el('orderQuantity').value = quantity > 0 ? String(quantity) : '';
                    updateEstimate();
                });
            });

            el('orderQuantity').addEventListener('input', updateEstimate);
            el('orderLimitPrice').addEventListener('input', updateEstimate);

            el('reviewBtn').addEventListener('click', showReview);
            el('reviewBack').addEventListener('click', hideReview);

            el('stockSearch').addEventListener('input', function () {
                const term = this.value.trim().toLowerCase();
                let visible = 0;

                document.querySelectorAll('[data-search]').forEach(function (button) {
                    const match = button.dataset.search.includes(term);
                    button.classList.toggle('hidden', !match);
                    if (match) visible++;
                });

                el('stockListEmpty').classList.toggle('hidden', visible > 0);
            });

            updateQuote();
            updateSideButtons();
            updateTypeButtons();
            updateEstimate();
            renderChart();
        });
    </script>
@endpush
