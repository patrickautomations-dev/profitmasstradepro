@extends('layouts.dashboard')

@section('title', 'Trade - Profit Mass Trade Pro')
@section('breadcrumb', 'Trade')

@php
    $kycVerified = (bool) ($kycVerified ?? (session('profitmasstradepro_kyc.status') === 'verified'));
    $markets = [
        'BTC' => [
            'name' => 'Bitcoin',
            'pair' => 'BTC/USDT',
            'tv' => 'BINANCE:BTCUSDT',
            'binance' => 'BTCUSDT',
            'price' => 67432.50,
            'decimals' => 2,
            'amountDecimals' => 6,
            'logo' => asset('images/crypto/btc.png'),
            'color' => '#f7931a',
            'badge' => 'BTC',
        ],
        'ETH' => [
            'name' => 'Ethereum',
            'pair' => 'ETH/USDT',
            'tv' => 'BINANCE:ETHUSDT',
            'binance' => 'ETHUSDT',
            'price' => 3512.40,
            'decimals' => 2,
            'amountDecimals' => 5,
            'logo' => asset('images/crypto/eth.png'),
            'color' => '#627eea',
            'badge' => 'ETH',
        ],
        'SOL' => [
            'name' => 'Solana',
            'pair' => 'SOL/USDT',
            'tv' => 'BINANCE:SOLUSDT',
            'binance' => 'SOLUSDT',
            'price' => 172.35,
            'decimals' => 2,
            'amountDecimals' => 4,
            'logo' => asset('images/crypto/solana.jfif'),
            'color' => '#14f195',
            'badge' => 'SOL',
        ],
        'BNB' => [
            'name' => 'BNB',
            'pair' => 'BNB/USDT',
            'tv' => 'BINANCE:BNBUSDT',
            'binance' => 'BNBUSDT',
            'price' => 598.20,
            'decimals' => 2,
            'amountDecimals' => 4,
            'logo' => null,
            'color' => '#f3ba2f',
            'badge' => 'BNB',
        ],
        'XRP' => [
            'name' => 'XRP',
            'pair' => 'XRP/USDT',
            'tv' => 'BINANCE:XRPUSDT',
            'binance' => 'XRPUSDT',
            'price' => 0.5421,
            'decimals' => 4,
            'amountDecimals' => 2,
            'logo' => null,
            'color' => '#23292f',
            'badge' => 'XRP',
        ],
    ];
@endphp

@push('styles')
    <style>
        .trade-seg {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 3px;
            border-radius: 10px;
            background: #f3f4f6;
        }

        .trade-seg button {
            border-radius: 8px;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: 700;
            color: #6b7280;
            transition: all 140ms ease;
        }

        .trade-seg button:hover {
            color: #111827;
        }

        .trade-seg button.is-active {
            background: #fff;
            color: #256A46;
            box-shadow: 0 1px 3px rgba(17, 24, 39, 0.12);
        }

        .trade-seg button.is-active.is-sell {
            background: #dc2626;
            color: #fff;
        }

        .book-tab {
            position: relative;
            height: 38px;
            font-size: 12px;
            font-weight: 600;
            color: #9ca3af;
        }

        .book-tab.is-active {
            color: #111827;
        }

        .book-tab.is-active::after {
            content: '';
            position: absolute;
            left: 0;
            right: 0;
            bottom: 0;
            height: 2px;
            background: #256A46;
        }

        .trade-range {
            accent-color: #256A46;
            width: 100%;
            height: 4px;
        }

        .market-row:hover {
            background: #f9fafb;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Trading Terminal</h1>
                <p class="mt-1 text-sm text-gray-500">Live markets, order book, and execution in one place</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('stock-trading') }}" class="inline-flex items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                    <i data-lucide="line-chart" class="h-4 w-4"></i> Market overview
                </a>
                <a href="{{ route('deposit.show') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                    <i data-lucide="arrow-down-to-line" class="h-4 w-4"></i> Deposit funds
                </a>
            </div>
        </div>

        @include('partials.kyc-trade-notice')

        <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
            <div class="flex flex-wrap items-center gap-4 md:gap-6">
                <button type="button" id="marketPickerBtn" class="flex items-center gap-3 text-left">
                    <span id="marketLogo" class="flex h-9 w-9 flex-shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-50"></span>
                    <span>
                        <span class="flex items-center gap-1 text-[15px] font-bold text-gray-900">
                            <span id="marketSymbol">BTC/USDT</span>
                            <i data-lucide="chevron-down" class="h-4 w-4 text-gray-400"></i>
                        </span>
                        <span id="marketKind" class="block text-[11px] text-gray-500">Spot &middot; Bitcoin</span>
                    </span>
                </button>

                <div class="flex flex-col">
                    <span id="marketPrice" class="text-xl font-semibold tracking-tight text-gray-900">$0.00</span>
                    <span id="marketChange" class="text-right text-xs font-semibold text-gray-400 md:text-left">+0.00%</span>
                </div>

                <div class="hidden gap-6 text-[11px] lg:flex">
                    <div>
                        <span class="block text-gray-400">24h High</span>
                        <span id="statHigh" class="mt-0.5 block font-semibold text-gray-900">--</span>
                    </div>
                    <div>
                        <span class="block text-gray-400">24h Low</span>
                        <span id="statLow" class="mt-0.5 block font-semibold text-gray-900">--</span>
                    </div>
                    <div>
                        <span class="block text-gray-400">24h Volume</span>
                        <span id="statVolume" class="mt-0.5 block font-semibold text-gray-900">--</span>
                    </div>
                </div>

                <button type="button" id="watchBtn" aria-label="Toggle watchlist" class="ml-auto flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 text-gray-400 transition hover:bg-gray-50 hover:text-amber-500">
                    <span id="watchIcon" class="text-lg leading-none">&#9734;</span>
                </button>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-3">
            <div class="trade-seg" id="marketTabs">
                <button type="button" data-mode="spot" class="is-active">Spot</button>
                <button type="button" data-mode="futures">Futures</button>
            </div>
            <p id="modeHint" class="text-xs text-gray-500">Buy and own coins. No leverage.</p>
        </div>

        <div class="grid gap-4 lg:grid-cols-[minmax(0,1fr)_300px] xl:grid-cols-[minmax(0,1fr)_270px_320px]">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="flex items-center justify-between border-b border-gray-200 px-3 py-1.5">
                    <div class="flex items-center gap-0.5" id="timeframes">
                        <button type="button" data-interval="1" class="num h-7 rounded-md px-2 text-[11px] font-semibold text-gray-400 hover:text-gray-900">1m</button>
                        <button type="button" data-interval="15" class="num h-7 rounded-md px-2 text-[11px] font-semibold text-gray-400 hover:text-gray-900">15m</button>
                        <button type="button" data-interval="60" class="num h-7 rounded-md bg-gray-100 px-2 text-[11px] font-semibold text-[#256A46]">1H</button>
                        <button type="button" data-interval="240" class="num h-7 rounded-md px-2 text-[11px] font-semibold text-gray-400 hover:text-gray-900">4H</button>
                        <button type="button" data-interval="D" class="num h-7 rounded-md px-2 text-[11px] font-semibold text-gray-400 hover:text-gray-900">1D</button>
                    </div>
                    <div class="hidden items-center gap-3 text-[11px] text-gray-400 sm:flex">
                        <span>Price</span>
                        <span class="font-semibold text-[#256A46]">Candles</span>
                        <span>Depth</span>
                    </div>
                </div>
                <div id="tradingviewChart" class="h-[520px] w-full bg-gray-50"></div>
            </div>

            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="flex gap-4 border-b border-gray-200 px-3">
                    <button type="button" data-book-tab="book" class="book-tab is-active">Order book</button>
                    <button type="button" data-book-tab="trades" class="book-tab">Trades</button>
                </div>

                <div id="bookView" class="p-2">
                    <div class="grid grid-cols-3 gap-1 px-2 pb-1 text-[10px] font-semibold uppercase tracking-wide text-gray-400">
                        <span>Price</span>
                        <span class="text-right">Amount</span>
                        <span class="text-right">Total</span>
                    </div>
                    <div id="asks" class="space-y-px"></div>
                    <div id="spreadRow" class="my-1 flex items-center justify-between border-y border-gray-100 bg-gray-50 px-2 py-1.5">
                        <span class="text-[11px] font-semibold text-gray-900">--</span>
                        <span class="text-[10px] text-gray-400">Spread</span>
                    </div>
                    <div id="bids" class="space-y-px"></div>
                </div>

                <div id="tradesView" class="hidden p-2">
                    <div class="grid grid-cols-3 gap-1 px-2 pb-1 text-[10px] font-semibold uppercase tracking-wide text-gray-400">
                        <span>Price</span>
                        <span class="text-right">Amount</span>
                        <span class="text-right">Time</span>
                    </div>
                    <div id="prints" class="space-y-px"></div>
                </div>

                <div class="border-t border-gray-100 px-3 py-2.5">
                    <p class="text-[11px] leading-relaxed text-gray-400">Live depth and trades stream from Binance. Values update automatically.</p>
                </div>
            </div>

            <form id="tradeForm" method="POST" action="{{ route('trade.store') }}" class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                @csrf
                <input type="hidden" name="symbol" id="fSymbol" value="BTC">
                <input type="hidden" name="market" id="fMarket" value="spot">
                <input type="hidden" name="side" id="fSide" value="buy">
                <input type="hidden" name="type" id="fType" value="market">
                <input type="hidden" name="leverage" id="fLeverage" value="1">
                <input type="hidden" name="reference_price" id="fReference" value="">

                <div class="grid grid-cols-2 gap-1 rounded-lg bg-gray-100 p-1" id="sideTabs">
                    <button type="button" data-side="buy" class="is-active rounded-md bg-white py-2 text-[12.5px] font-bold text-[#256A46] shadow-sm transition">Buy</button>
                    <button type="button" data-side="sell" class="rounded-md py-2 text-[12.5px] font-bold text-gray-500 transition">Sell</button>
                </div>

                <div class="mt-3 flex items-center justify-between text-[11.5px]">
                    <span class="text-gray-400">Available</span>
                    <span class="flex items-center gap-1.5 font-semibold text-gray-900">
                        <span id="availableText">$0.00 USDT</span>
                        <a href="{{ route('deposit.show') }}" class="text-[10px] font-semibold text-[#256A46] hover:underline">Deposit</a>
                    </span>
                </div>

                <div class="trade-seg mt-3 w-full" id="typeTabs">
                    <button type="button" data-type="market" class="is-active flex-1">Market</button>
                    <button type="button" data-type="limit" class="flex-1">Limit</button>
                    <button type="button" data-type="stop" class="flex-1">Stop</button>
                </div>

                <div id="priceWrap" class="mt-3 hidden">
                    <div class="relative">
                        <span id="priceLabel" class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] text-gray-400">Price</span>
                        <input id="priceInput" name="price" type="text" inputmode="decimal" placeholder="0.00"
                            class="w-full rounded-lg border border-gray-300 py-2.5 pl-14 pr-16 text-right text-sm font-medium focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-gray-500">USDT</span>
                    </div>
                </div>

                <div class="mt-3">
                    <div class="relative">
                        <span class="absolute left-3 top-1/2 -translate-y-1/2 text-[11px] text-gray-400">Amount</span>
                        <input id="amountInput" name="amount" type="text" inputmode="decimal" placeholder="0.00" required
                            class="w-full rounded-lg border border-gray-300 py-2.5 pl-16 pr-16 text-right text-sm font-medium focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        <span id="amountSymbol" class="absolute right-3 top-1/2 -translate-y-1/2 text-[11px] font-semibold text-gray-500">BTC</span>
                    </div>
                    <div class="mt-1 flex justify-between">
                        <button type="button" data-percent="0" class="text-[10px] font-semibold text-gray-400 hover:text-[#256A46]">0%</button>
                        <button type="button" data-percent="25" class="text-[10px] font-semibold text-gray-400 hover:text-[#256A46]">25%</button>
                        <button type="button" data-percent="50" class="text-[10px] font-semibold text-gray-400 hover:text-[#256A46]">50%</button>
                        <button type="button" data-percent="75" class="text-[10px] font-semibold text-gray-400 hover:text-[#256A46]">75%</button>
                        <button type="button" data-percent="100" class="text-[10px] font-semibold text-gray-400 hover:text-[#256A46]">100%</button>
                    </div>
                </div>

                <div id="leverageWrap" class="mt-3 hidden">
                    <div class="flex items-center justify-between text-[11.5px]">
                        <span class="text-gray-400">Leverage</span>
                        <span id="leverageValue" class="font-semibold text-[#256A46]">3x</span>
                    </div>
                    <input id="leverageRange" type="range" min="1" max="20" step="1" value="3" class="trade-range mt-2">
                </div>

                <div id="tpSlWrap" class="mt-3 hidden">
                    <div class="flex items-center justify-between">
                        <span class="text-[12px] font-semibold text-gray-900">TP / SL</span>
                        <button type="button" id="tpSlToggle" class="rounded-full bg-gray-200 px-2.5 py-1 text-[10px] font-bold text-gray-500 transition">OFF</button>
                    </div>
                    <div id="tpSlInputs" class="mt-2 hidden grid-cols-2 gap-2">
                        <input id="tpInput" name="take_profit" type="text" inputmode="decimal" placeholder="Take profit" aria-label="Take profit"
                            class="w-full rounded-lg border border-gray-300 px-2.5 py-2 text-xs focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        <input id="slInput" name="stop_loss" type="text" inputmode="decimal" placeholder="Stop loss" aria-label="Stop loss"
                            class="w-full rounded-lg border border-gray-300 px-2.5 py-2 text-xs focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                    </div>
                    <p id="tpSlError" class="mt-1 hidden text-[11px] font-medium text-red-600"></p>
                </div>

                <div class="mt-3 space-y-1 rounded-lg bg-gray-50 p-3 text-[11.5px]">
                    <div class="flex justify-between">
                        <span id="summaryLabelOne" class="text-gray-400">Estimated cost</span>
                        <span id="summaryValueOne" class="font-medium text-gray-900">--</span>
                    </div>
                    <div class="flex justify-between">
                        <span id="summaryLabelTwo" class="text-gray-400">Fee (taker)</span>
                        <span id="summaryValueTwo" class="font-medium text-gray-900">--</span>
                    </div>
                    <div class="flex justify-between">
                        <span id="summaryLabelThree" class="text-gray-400">You hold</span>
                        <span id="summaryValueThree" class="font-medium text-gray-900">--</span>
                    </div>
                </div>

                <p id="formError" class="mt-2 hidden text-[11.5px] font-medium text-red-600"></p>

                <p class="mt-3 text-[11px] leading-relaxed text-gray-400" id="riskNote">Spot means you own the coin. No leverage and no liquidation.</p>

                <button type="submit" id="submitBtn" @disabled(! $kycVerified) class="mt-3 w-full rounded-lg bg-[#256A46] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738] disabled:cursor-not-allowed disabled:opacity-50">
                    Buy BTC
                </button>
            </form>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex flex-col gap-2 border-b border-gray-200 px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Open positions</h2>
                    <p class="mt-0.5 text-xs text-gray-500">Mark-to-market P&amp;L. Proceeds return to your balance when closed.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full border border-gray-200 bg-gray-50 px-2.5 py-1 text-[11px] font-semibold text-gray-600">
                        Unrealized <span id="positionsUnrealized" class="text-gray-900">$0.00</span>
                    </span>
                    <span class="rounded-full border border-emerald-100 bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                        Realized <span id="positionsRealized">${{ number_format((float) $realizedPnl, 2) }}</span>
                    </span>
                </div>
            </div>

            <div id="positionsEmpty" class="flex flex-col items-center justify-center px-6 py-10 text-center">
                <span class="flex h-11 w-11 items-center justify-center rounded-full bg-[#256A46]/10 text-[#256A46]">
                    <i data-lucide="layers" class="h-5 w-5"></i>
                </span>
                <h3 class="mt-3 text-sm font-semibold text-gray-900">No open positions</h3>
                <p class="mt-1 max-w-sm text-sm text-gray-500">Open a spot or futures position and it will appear here with live unrealized P&amp;L.</p>
            </div>

            <div id="positionsWrap" class="hidden overflow-x-auto">
                <table class="min-w-full text-left text-sm">
                    <thead class="bg-gray-50 text-[11px] uppercase tracking-wide text-gray-500">
                        <tr>
                            <th class="px-5 py-3 font-semibold">Market</th>
                            <th class="px-5 py-3 font-semibold">Side</th>
                            <th class="px-5 py-3 font-semibold">Size</th>
                            <th class="px-5 py-3 font-semibold">Entry</th>
                            <th class="px-5 py-3 font-semibold">Mark</th>
                            <th class="px-5 py-3 font-semibold">Unrealized P&amp;L</th>
                            <th class="px-5 py-3 font-semibold">Margin</th>
                            <th class="px-5 py-3 text-right font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody id="positionsBody" class="divide-y divide-gray-100"></tbody>
                </table>
            </div>
        </div>

        <form id="closePositionForm" method="POST" action="{{ route('trade.close') }}" class="hidden">
            @csrf
            <input type="hidden" name="position_id" id="closePositionId">
            <input type="hidden" name="exit_price" id="closeExitPrice">
        </form>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-200 px-5 py-4">
                <div>
                    <h2 class="text-sm font-semibold text-gray-900">Recent orders</h2>
                    <p class="mt-0.5 text-xs text-gray-500">Orders submitted from this terminal</p>
                </div>
                <span class="rounded-full bg-[#256A46]/10 px-2.5 py-1 text-[11px] font-semibold text-[#256A46]">{{ count($orders) }} total</span>
            </div>

            @if (count($orders))
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-gray-50 text-[11px] uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Date</th>
                                <th class="px-5 py-3 font-semibold">Pair</th>
                                <th class="px-5 py-3 font-semibold">Side</th>
                                <th class="px-5 py-3 font-semibold">Market</th>
                                <th class="px-5 py-3 font-semibold">Type</th>
                                <th class="px-5 py-3 font-semibold">Amount</th>
                                <th class="px-5 py-3 font-semibold">Price</th>
                                <th class="px-5 py-3 font-semibold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($orders as $order)
                                @php
                                    $orderDecimals = $order['symbol'] === 'XRP' ? 4 : 2;
                                @endphp
                                <tr class="transition hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-5 py-3.5 text-gray-600">{{ $order['date'] ?? '-' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 font-semibold text-gray-900">{{ $order['symbol'] }}/USDT</td>
                                    <td class="px-5 py-3.5">
                                        <span class="rounded-full px-2 py-0.5 text-[11px] font-semibold {{ $order['side'] === 'buy' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">
                                            {{ ucfirst($order['side']) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-3.5 capitalize text-gray-600">{{ $order['market'] ?? 'spot' }}</td>
                                    <td class="px-5 py-3.5 capitalize text-gray-600">{{ $order['type'] ?? 'market' }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-gray-600">{{ $order['amount'] }} {{ $order['symbol'] }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-gray-900">${{ number_format((float) ($order['price'] ?? 0), $orderDecimals) }}</td>
                                    <td class="px-5 py-3.5">
                                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-[11px] font-semibold text-amber-700">{{ $order['status'] ?? 'Open' }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center px-6 py-12 text-center">
                    <span class="flex h-12 w-12 items-center justify-center rounded-full bg-[#256A46]/10 text-[#256A46]">
                        <i data-lucide="candlestick-chart" class="h-5 w-5"></i>
                    </span>
                    <h3 class="mt-3 text-sm font-semibold text-gray-900">No orders yet</h3>
                    <p class="mt-1 max-w-sm text-sm text-gray-500">Place your first order above. Activity from this terminal will appear here.</p>
                </div>
            @endif
        </div>
    </div>

    <div id="marketModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-5 shadow-2xl">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-base font-semibold text-gray-900">Markets</h2>
                    <p class="text-xs text-gray-500">Choose a pair to trade</p>
                </div>
                <button type="button" id="closeMarketModal" class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600" aria-label="Close">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <div class="relative mt-4">
                <i data-lucide="search" class="absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"></i>
                <input id="marketSearch" type="text" placeholder="Search markets" aria-label="Search markets"
                    class="w-full rounded-lg border border-gray-300 py-2 pl-9 pr-3 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
            </div>

            <div id="marketList" class="mt-3 max-h-[360px] divide-y divide-gray-100 overflow-y-auto"></div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const markets = @json($markets);
            const positions = @json($positions);
            const available = {{ (float) $available }};
            const realizedPnl = {{ (float) $realizedPnl }};
            const kycVerified = @json($kycVerified);
            const kycUrl = @json(route('kyc.status'));
            const state = {
                symbol: 'BTC',
                mode: 'spot',
                side: 'buy',
                type: 'market',
                interval: '60',
                bookTab: 'book',
                price: markets.BTC.price,
                change: 0,
                high: 0,
                low: 0,
                volume: 0,
                book: null,
                prints: [],
                leverage: 3,
                tpSl: false,
                watch: JSON.parse(localStorage.getItem('profitmasstradepro_watchlist') || '["BTC"]'),
            };

            const $ = function (id) { return document.getElementById(id); };
            const marketLogo = $('marketLogo');
            const marketSymbol = $('marketSymbol');
            const marketKind = $('marketKind');
            const marketPrice = $('marketPrice');
            const marketChange = $('marketChange');
            const statHigh = $('statHigh');
            const statLow = $('statLow');
            const statVolume = $('statVolume');
            const watchIcon = $('watchIcon');
            const watchBtn = $('watchBtn');
            const modeHint = $('modeHint');
            const chart = $('tradingviewChart');
            const amountInput = $('amountInput');
            const priceInput = $('priceInput');
            const priceWrap = $('priceWrap');
            const priceLabel = $('priceLabel');
            const amountSymbol = $('amountSymbol');
            const leverageWrap = $('leverageWrap');
            const leverageRange = $('leverageRange');
            const leverageValue = $('leverageValue');
            const tpSlWrap = $('tpSlWrap');
            const tpSlToggle = $('tpSlToggle');
            const tpSlInputs = $('tpSlInputs');
            const tpInput = $('tpInput');
            const slInput = $('slInput');
            const tpSlError = $('tpSlError');
            const formError = $('formError');
            const submitBtn = $('submitBtn');
            const summaryLabelOne = $('summaryLabelOne');
            const summaryLabelTwo = $('summaryLabelTwo');
            const summaryLabelThree = $('summaryLabelThree');
            const summaryValueOne = $('summaryValueOne');
            const summaryValueTwo = $('summaryValueTwo');
            const summaryValueThree = $('summaryValueThree');
            const asksEl = $('asks');
            const bidsEl = $('bids');
            const spreadRow = $('spreadRow');
            const printsEl = $('prints');
            const bookView = $('bookView');
            const tradesView = $('tradesView');
            const marketModal = $('marketModal');
            const marketSearch = $('marketSearch');
            const marketList = $('marketList');
            const fSymbol = $('fSymbol');
            const fMarket = $('fMarket');
            const fSide = $('fSide');
            const fType = $('fType');
            const fLeverage = $('fLeverage');
            const fReference = $('fReference');
            const positionsEmpty = $('positionsEmpty');
            const positionsWrap = $('positionsWrap');
            const positionsBody = $('positionsBody');
            const positionsUnrealized = $('positionsUnrealized');
            const closePositionForm = $('closePositionForm');
            const closePositionId = $('closePositionId');
            const closeExitPrice = $('closeExitPrice');

            const marketTabs = Array.from(document.querySelectorAll('[data-mode]'));
            const sideTabs = Array.from(document.querySelectorAll('[data-side]'));
            const typeTabs = Array.from(document.querySelectorAll('[data-type]'));
            const timeframeButtons = Array.from(document.querySelectorAll('[data-interval]'));
            const bookTabs = Array.from(document.querySelectorAll('[data-book-tab]'));
            const percentButtons = Array.from(document.querySelectorAll('[data-percent]'));

            function marketMeta() {
                return markets[state.symbol];
            }

            function decimals() {
                return marketMeta().decimals;
            }

            function fmtPrice(value) {
                if (!isFinite(value) || value <= 0) return '--';
                return value.toLocaleString(undefined, {
                    minimumFractionDigits: decimals(),
                    maximumFractionDigits: decimals(),
                });
            }

            function fmtCompact(value) {
                if (!isFinite(value) || value <= 0) return '--';
                return Intl.NumberFormat(undefined, { notation: 'compact', maximumFractionDigits: 2 }).format(value);
            }

            function fmtMoney(value, places) {
                const digits = places === undefined ? 2 : places;
                return '$' + (Number(value) || 0).toLocaleString(undefined, {
                    minimumFractionDigits: digits,
                    maximumFractionDigits: digits,
                });
            }

            function fmtSymbolPrice(symbol, value) {
                const market = markets[symbol];
                const digits = market ? market.decimals : 2;
                return '$' + (Number(value) || 0).toLocaleString(undefined, {
                    minimumFractionDigits: digits,
                    maximumFractionDigits: digits,
                });
            }

            function positionMark(position) {
                if (position.symbol === state.symbol && state.price > 0) {
                    return state.price;
                }

                const market = markets[position.symbol];
                return market ? market.price : (parseFloat(position.entry_price) || 0);
            }

            function renderPositions() {
                if (!positionsBody) return;

                let total = 0;

                positionsBody.innerHTML = positions.map(function (position) {
                    const quantity = parseFloat(position.quantity) || 0;
                    const entry = parseFloat(position.entry_price) || 0;
                    const mark = positionMark(position);
                    const direction = position.direction === 'short' ? -1 : 1;
                    const pnl = (mark - entry) * quantity * direction;
                    const margin = parseFloat(position.margin) || 0;
                    const pnlPercent = margin > 0 ? (pnl / margin) * 100 : 0;
                    const positive = pnl >= 0;
                    const pnlClass = positive ? 'text-emerald-600' : 'text-red-600';
                    const sideLabel = position.direction === 'short' ? 'Short' : 'Long';

                    total += pnl;

                    return '<tr class="transition hover:bg-gray-50">'
                        + '<td class="whitespace-nowrap px-5 py-3.5">'
                            + '<div class="font-semibold text-gray-900">' + position.symbol + '/USDT</div>'
                            + '<div class="text-[11px] capitalize text-gray-400">' + position.market + '</div>'
                        + '</td>'
                        + '<td class="px-5 py-3.5"><span class="rounded-full px-2 py-0.5 text-[11px] font-semibold ' + (direction === 1 ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600') + '">' + sideLabel + '</span></td>'
                        + '<td class="whitespace-nowrap px-5 py-3.5 text-gray-600">' + Number(quantity.toPrecision(8)) + ' ' + position.symbol + '</td>'
                        + '<td class="whitespace-nowrap px-5 py-3.5 text-gray-900">' + fmtSymbolPrice(position.symbol, entry) + '</td>'
                        + '<td class="whitespace-nowrap px-5 py-3.5 text-gray-900">' + fmtSymbolPrice(position.symbol, mark) + '</td>'
                        + '<td class="whitespace-nowrap px-5 py-3.5"><span class="font-semibold ' + pnlClass + '">' + (positive ? '+' : '-') + fmtMoney(Math.abs(pnl)) + '</span><span class="ml-1 text-[11px] ' + pnlClass + '">' + (positive ? '+' : '') + pnlPercent.toFixed(2) + '%</span></td>'
                        + '<td class="whitespace-nowrap px-5 py-3.5 text-gray-600">' + fmtMoney(margin) + '</td>'
                        + '<td class="whitespace-nowrap px-5 py-3.5 text-right"><button type="button" data-close-position="' + position.id + '" class="rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-[11px] font-semibold text-gray-700 transition hover:border-[#256A46] hover:text-[#256A46]">Close</button></td>'
                        + '</tr>';
                }).join('');

                positionsUnrealized.textContent = (total >= 0 ? '+' : '-') + fmtMoney(Math.abs(total));
                positionsUnrealized.classList.toggle('text-emerald-600', total > 0);
                positionsUnrealized.classList.toggle('text-red-600', total < 0);
                positionsUnrealized.classList.toggle('text-gray-900', total === 0);
                positionsEmpty.classList.toggle('hidden', positions.length > 0);
                positionsWrap.classList.toggle('hidden', positions.length === 0);
            }

            function logoHtml(symbol, size) {
                const market = markets[symbol];
                const dimension = size || 32;

                if (market.logo) {
                    return '<img src="' + market.logo + '" alt="' + market.name + '" style="width:' + Math.round(dimension * 0.62) + 'px;height:' + Math.round(dimension * 0.62) + 'px" class="object-contain">';
                }

                return '<span style="background:' + market.color + '1a;color:' + market.color + ';width:' + dimension + 'px;height:' + dimension + 'px" class="flex items-center justify-center rounded-full text-[9px] font-bold">' + market.badge + '</span>';
            }

            function paintLogo() {
                marketLogo.innerHTML = logoHtml(state.symbol, 36);
            }

            function updateWatch() {
                const watched = state.watch.indexOf(state.symbol) !== -1;
                watchIcon.textContent = watched ? '\u2605' : '\u2606';
                watchBtn.classList.toggle('text-amber-500', watched);
                watchBtn.classList.toggle('text-gray-400', !watched);
            }

            function updateHeader() {
                const market = marketMeta();
                marketSymbol.textContent = market.pair;
                marketKind.textContent = (state.mode === 'spot' ? 'Spot' : 'Perpetual futures') + ' \u00b7 ' + market.name;
                marketPrice.textContent = '$' + fmtPrice(state.price);

                const positive = state.change >= 0;
                marketChange.textContent = (positive ? '+' : '') + state.change.toFixed(2) + '%';
                marketChange.classList.toggle('text-emerald-600', positive);
                marketChange.classList.toggle('text-red-600', !positive);
                marketChange.classList.toggle('text-gray-400', !state.change);

                statHigh.textContent = '$' + fmtPrice(state.high);
                statLow.textContent = '$' + fmtPrice(state.low);
                statVolume.textContent = fmtCompact(state.volume);
                amountSymbol.textContent = state.symbol;

                paintLogo();
                updateWatch();
            }

            function loadChart() {
                const market = marketMeta();
                chart.innerHTML = '';

                const iframe = document.createElement('iframe');
                iframe.src = 'https://s.tradingview.com/widgetembed/?symbol=' + encodeURIComponent(market.tv)
                    + '&interval=' + encodeURIComponent(state.interval)
                    + '&theme=light&style=1&locale=en&timezone=Etc%2FUTC'
                    + '&withdateranges=1&hidesidetoolbar=0&symboledit=1&saveimage=0&toolbarbg=F1F3F6'
                    + '&studies=%5B%5D';
                iframe.style.width = '100%';
                iframe.style.height = '100%';
                iframe.style.border = '0';
                iframe.setAttribute('allowfullscreen', 'true');
                iframe.setAttribute('loading', 'lazy');
                iframe.setAttribute('title', market.pair + ' live chart');
                chart.appendChild(iframe);
            }

            function loadTicker() {
                const symbol = state.symbol + 'USDT';

                fetch('https://api.binance.com/api/v3/ticker/24hr?symbol=' + symbol)
                    .then(function (response) {
                        if (!response.ok) throw new Error('ticker');
                        return response.json();
                    })
                    .then(function (data) {
                        state.price = parseFloat(data.lastPrice);
                        state.change = parseFloat(data.priceChangePercent);
                        state.high = parseFloat(data.highPrice);
                        state.low = parseFloat(data.lowPrice);
                        state.volume = parseFloat(data.quoteVolume);
                        updateHeader();
                        renderSummary();
                        renderPositions();
                    })
                    .catch(function () {
                        if (!(state.price > 0)) state.price = marketMeta().price;

                        const drift = (Math.random() - 0.5) * 0.0006;
                        state.price = state.price * (1 + drift);
                        state.high = Math.max(state.high || state.price, state.price);
                        state.low = state.low ? Math.min(state.low, state.price) : state.price;
                        state.change = state.change || ((Math.random() - 0.4) * 2);
                        updateHeader();
                        renderSummary();
                        renderPositions();
                    });
            }

            function mockBook() {
                const mid = state.price || marketMeta().price;
                const asks = [];
                const bids = [];

                for (let i = 0; i < 8; i++) {
                    const step = mid * 0.00015 * (i + 1);
                    asks.push([(mid + step).toFixed(decimals()), (Math.random() * 2 + 0.1).toFixed(4)]);
                    bids.push([(mid - step).toFixed(decimals()), (Math.random() * 2 + 0.1).toFixed(4)]);
                }

                state.book = { asks: asks, bids: bids };
                state.prints = Array.from({ length: 16 }).map(function () {
                    return {
                        price: String(mid * (1 + (Math.random() - 0.5) * 0.0008)),
                        qty: String(Math.random() * 1.5 + 0.01),
                        time: Date.now() - Math.floor(Math.random() * 120000),
                        isBuyerMaker: Math.random() > 0.5,
                    };
                });
                renderBook();
                renderTrades();
            }

            function loadBook() {
                const symbol = state.symbol + 'USDT';

                Promise.all([
                    fetch('https://api.binance.com/api/v3/depth?symbol=' + symbol + '&limit=20').then(function (response) {
                        if (!response.ok) throw new Error('depth');
                        return response.json();
                    }),
                    fetch('https://api.binance.com/api/v3/trades?symbol=' + symbol + '&limit=20').then(function (response) {
                        if (!response.ok) throw new Error('trades');
                        return response.json();
                    }),
                ])
                    .then(function (results) {
                        state.book = results[0];
                        state.prints = results[1];
                        renderBook();
                        renderTrades();
                    })
                    .catch(function () {
                        mockBook();
                    });
            }

            function buildLevels(levels, side) {
                let cumulative = 0;

                return (levels || []).slice(0, 8).map(function (level) {
                    const price = parseFloat(level[0]);
                    const amount = parseFloat(level[1]);
                    cumulative += amount;

                    return { price: price, amount: amount, total: cumulative, side: side };
                });
            }

            function levelRow(level, max) {
                const isAsk = level.side === 'ask';
                const width = Math.max(2, Math.min(100, (level.total / max) * 100));
                const color = isAsk ? 'bg-red-500/10' : 'bg-emerald-500/10';
                const text = isAsk ? 'text-red-600' : 'text-emerald-600';

                return '<div class="relative grid grid-cols-3 gap-1 px-2 py-1 text-[11px]">'
                    + '<span class="absolute inset-y-0 right-0 ' + color + '" style="width:' + width.toFixed(2) + '%"></span>'
                    + '<span class="num relative font-medium ' + text + '">' + fmtPrice(level.price) + '</span>'
                    + '<span class="num relative text-right text-gray-600">' + level.amount.toFixed(4) + '</span>'
                    + '<span class="num relative text-right text-gray-400">' + level.total.toFixed(4) + '</span>'
                    + '</div>';
            }

            function renderBook() {
                if (!state.book) {
                    asksEl.innerHTML = '<div class="h-[184px] animate-pulse rounded bg-gray-50"></div>';
                    bidsEl.innerHTML = '';
                    spreadRow.firstElementChild.textContent = '--';
                    return;
                }

                const asks = buildLevels(state.book.asks, 'ask');
                const bids = buildLevels(state.book.bids, 'bid');
                const totals = asks.map(function (level) { return level.total; }).concat(bids.map(function (level) { return level.total; }));
                const max = Math.max.apply(null, totals.concat([1]));

                asksEl.innerHTML = asks.slice().reverse().map(function (level) { return levelRow(level, max); }).join('');
                bidsEl.innerHTML = bids.map(function (level) { return levelRow(level, max); }).join('');

                const bestAsk = asks.length ? asks[0].price : 0;
                const bestBid = bids.length ? bids[0].price : 0;
                const spread = bestAsk > 0 && bestBid > 0 ? bestAsk - bestBid : 0;
                spreadRow.firstElementChild.textContent = fmtPrice(spread);
            }

            function renderTrades() {
                if (!state.prints || !state.prints.length) {
                    printsEl.innerHTML = '<div class="h-[220px] animate-pulse rounded bg-gray-50"></div>';
                    return;
                }

                printsEl.innerHTML = state.prints.slice(0, 14).map(function (trade) {
                    const price = parseFloat(trade.price);
                    const amount = parseFloat(trade.qty);
                    const date = new Date(trade.time);
                    const time = ('0' + date.getHours()).slice(-2) + ':' + ('0' + date.getMinutes()).slice(-2) + ':' + ('0' + date.getSeconds()).slice(-2);
                    const color = trade.isBuyerMaker ? 'text-red-600' : 'text-emerald-600';

                    return '<div class="grid grid-cols-3 gap-1 px-2 py-1 text-[11px]">'
                        + '<span class="num font-medium ' + color + '">' + fmtPrice(price) + '</span>'
                        + '<span class="num text-right text-gray-600">' + amount.toFixed(4) + '</span>'
                        + '<span class="num text-right text-gray-400">' + time + '</span>'
                        + '</div>';
                }).join('');
            }

            function renderSummary() {
                const price = state.type === 'market' ? state.price : (parseFloat(priceInput.value) || 0);
                const amount = parseFloat(amountInput.value) || 0;
                const notional = amount * price;
                const fee = notional * 0.0006;
                const leverage = state.mode === 'futures' ? state.leverage : 1;

                $('availableText').textContent = '$' + available.toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                }) + ' USDT';

                if (state.mode === 'spot') {
                    summaryLabelOne.textContent = state.side === 'buy' ? 'Estimated cost' : 'Estimated proceeds';
                    summaryLabelTwo.textContent = 'Fee (taker)';
                    summaryLabelThree.textContent = 'You ' + (state.side === 'buy' ? 'receive' : 'sell');
                    summaryValueOne.textContent = notional > 0 ? '$' + notional.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '--';
                    summaryValueTwo.textContent = notional > 0 ? '$' + fee.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 4 }) : '--';
                    summaryValueThree.textContent = amount > 0 ? Number(amount.toPrecision(8)) + ' ' + state.symbol : '--';
                    submitBtn.textContent = (state.side === 'buy' ? 'Buy ' : 'Sell ') + state.symbol;
                } else {
                    const margin = leverage > 0 ? notional / leverage : 0;
                    const liquidation = price > 0
                        ? (state.side === 'buy' ? price * (1 - 1 / leverage) : price * (1 + 1 / leverage))
                        : 0;

                    summaryLabelOne.textContent = 'Order value';
                    summaryLabelTwo.textContent = 'Margin required';
                    summaryLabelThree.textContent = 'Est. liq. price';
                    summaryValueOne.textContent = notional > 0 ? '$' + notional.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '--';
                    summaryValueTwo.textContent = margin > 0 ? '$' + margin.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) : '--';
                    summaryValueThree.textContent = liquidation > 0 ? '$' + fmtPrice(liquidation) : '--';
                    submitBtn.textContent = (state.side === 'buy' ? 'Long ' : 'Short ') + state.symbol;
                }

                submitBtn.classList.toggle('bg-[#256A46]', state.side === 'buy');
                submitBtn.classList.toggle('hover:bg-[#1d5738]', state.side === 'buy');
                submitBtn.classList.toggle('bg-red-600', state.side === 'sell');
                submitBtn.classList.toggle('hover:bg-red-700', state.side === 'sell');
            }

            function applyMode() {
                marketTabs.forEach(function (tab) {
                    tab.classList.toggle('is-active', tab.dataset.mode === state.mode);
                });

                const isFutures = state.mode === 'futures';
                leverageWrap.classList.toggle('hidden', !isFutures);
                tpSlWrap.classList.toggle('hidden', !isFutures);
                modeHint.textContent = isFutures
                    ? 'Go long or short with leverage. Positions can be liquidated.'
                    : 'Buy and own coins. No leverage.';
                $('riskNote').textContent = isFutures
                    ? 'Futures trading involves leverage. Losses can exceed your margin.'
                    : 'Spot means you own the coin. No leverage and no liquidation.';
                fMarket.value = state.mode;
                amountInput.placeholder = '0.00';

                if (!isFutures) {
                    state.tpSl = false;
                    tpInput.value = '';
                    slInput.value = '';
                    updateTpSl();
                }

                updateHeader();
                renderSummary();
            }

            function applySide() {
                sideTabs.forEach(function (tab) {
                    const active = tab.dataset.side === state.side;
                    tab.classList.toggle('is-active', active);
                    tab.classList.toggle('is-sell', active && state.side === 'sell');
                    tab.classList.toggle('bg-white', active && state.side === 'buy');
                    tab.classList.toggle('text-[#256A46]', active && state.side === 'buy');
                    tab.classList.toggle('shadow-sm', active);
                    tab.classList.toggle('text-white', active && state.side === 'sell');
                    tab.classList.toggle('text-gray-500', !active);
                });

                sideTabs[0].textContent = state.mode === 'spot' ? 'Buy' : 'Long';
                sideTabs[1].textContent = state.mode === 'spot' ? 'Sell' : 'Short';
                fSide.value = state.side;

                validateTpSl();
                renderSummary();
            }

            function applyType() {
                typeTabs.forEach(function (tab) {
                    tab.classList.toggle('is-active', tab.dataset.type === state.type);
                });

                const isMarket = state.type === 'market';
                priceWrap.classList.toggle('hidden', isMarket);
                priceLabel.textContent = state.type === 'limit' ? 'Limit' : 'Trigger';

                if (!isMarket && !priceInput.value) {
                    priceInput.value = state.type === 'limit' ? state.price.toFixed(decimals()) : state.price.toFixed(decimals());
                }

                if (isMarket) {
                    priceInput.value = '';
                }

                fType.value = state.type;
                validateTpSl();
                renderSummary();
            }

            function updateTpSl() {
                tpSlToggle.textContent = state.tpSl ? 'ON' : 'OFF';
                tpSlToggle.classList.toggle('bg-[#256A46]', state.tpSl);
                tpSlToggle.classList.toggle('text-white', state.tpSl);
                tpSlToggle.classList.toggle('bg-gray-200', !state.tpSl);
                tpSlToggle.classList.toggle('text-gray-500', !state.tpSl);
                tpSlInputs.classList.toggle('hidden', !state.tpSl);
                tpSlInputs.classList.toggle('grid', state.tpSl);
            }

            function syncHiddenFields() {
                fSymbol.value = state.symbol;
                fMarket.value = state.mode;
                fSide.value = state.side;
                fType.value = state.type;
                fLeverage.value = state.mode === 'futures' ? state.leverage : 1;
                fReference.value = state.price > 0 ? state.price.toFixed(8) : '';

                if (state.type === 'market') {
                    priceInput.value = '';
                }

                if (state.mode !== 'futures' || !state.tpSl) {
                    tpInput.value = '';
                    slInput.value = '';
                }
            }

            function showError(message) {
                if (!message) {
                    formError.textContent = '';
                    formError.classList.add('hidden');
                    return;
                }

                formError.textContent = message;
                formError.classList.remove('hidden');
            }

            function selectMarket(symbol) {
                if (!markets[symbol]) return;

                state.symbol = symbol;
                state.price = markets[symbol].price;
                state.change = 0;
                state.high = 0;
                state.low = 0;
                state.volume = 0;
                state.book = null;
                state.prints = [];
                priceInput.value = '';

                updateHeader();
                loadChart();
                loadTicker();
                loadBook();
                renderSummary();
                renderPositions();
                closeMarketModal();
            }

            function renderMarketList(filter) {
                const query = (filter || '').toLowerCase();

                marketList.innerHTML = Object.keys(markets).filter(function (symbol) {
                    const market = markets[symbol];
                    return (symbol + ' ' + market.name).toLowerCase().indexOf(query) !== -1;
                }).map(function (symbol) {
                    const market = markets[symbol];
                    const active = symbol === state.symbol;

                    return '<button type="button" data-pick-market="' + symbol + '" class="market-row flex w-full items-center gap-3 rounded-lg px-2 py-2.5 text-left transition ' + (active ? 'bg-[#256A46]/5' : '') + '">'
                        + '<span class="flex h-8 w-8 flex-shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-50">' + logoHtml(symbol, 30) + '</span>'
                        + '<span class="min-w-0 flex-1">'
                        + '<span class="block text-[13px] font-semibold ' + (active ? 'text-[#256A46]' : 'text-gray-900') + '">' + market.pair + '</span>'
                        + '<span class="block truncate text-[11px] text-gray-500">' + market.name + '</span>'
                        + '</span>'
                        + '<span class="num shrink-0 text-right text-[12.5px] font-semibold text-gray-900">$' + market.price.toLocaleString(undefined, { minimumFractionDigits: market.decimals, maximumFractionDigits: market.decimals }) + '</span>'
                        + '</button>';
                }).join('') || '<p class="py-8 text-center text-xs text-gray-500">No markets match your search.</p>';

                Array.from(marketList.querySelectorAll('[data-pick-market]')).forEach(function (button) {
                    button.addEventListener('click', function () {
                        selectMarket(button.dataset.pickMarket);
                    });
                });
            }

            function openMarketModal() {
                marketSearch.value = '';
                renderMarketList('');
                marketModal.classList.remove('hidden');
                marketModal.classList.add('flex');
                setTimeout(function () { marketSearch.focus(); }, 50);
            }

            function closeMarketModal() {
                marketModal.classList.add('hidden');
                marketModal.classList.remove('flex');
            }

            marketTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    state.mode = tab.dataset.mode;
                    applyMode();
                    applySide();
                    renderSummary();
                });
            });

            sideTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    state.side = tab.dataset.side;
                    applySide();
                });
            });

            typeTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    state.type = tab.dataset.type;
                    applyType();
                });
            });

            timeframeButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    state.interval = button.dataset.interval;
                    timeframeButtons.forEach(function (item) {
                        const active = item === button;
                        item.classList.toggle('bg-gray-100', active);
                        item.classList.toggle('text-[#256A46]', active);
                        item.classList.toggle('text-gray-400', !active);
                    });
                    loadChart();
                });
            });

            bookTabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    state.bookTab = tab.dataset.bookTab;
                    bookTabs.forEach(function (item) {
                        item.classList.toggle('is-active', item === tab);
                    });
                    bookView.classList.toggle('hidden', state.bookTab !== 'book');
                    tradesView.classList.toggle('hidden', state.bookTab !== 'trades');
                });
            });

            percentButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    const percent = parseFloat(button.dataset.percent) / 100;
                    const price = state.type === 'market' ? state.price : (parseFloat(priceInput.value) || state.price);
                    let amount = 0;

                    if (available > 0 && price > 0) {
                        amount = state.mode === 'futures'
                            ? (available * percent * state.leverage) / price
                            : (available * percent) / price;
                    }

                    amountInput.value = amount > 0 ? String(Number(amount.toPrecision(8))) : '';
                    renderSummary();
                });
            });

            leverageRange.addEventListener('input', function () {
                state.leverage = parseInt(leverageRange.value, 10) || 1;
                leverageValue.textContent = state.leverage + 'x';
                renderSummary();
            });

            tpSlToggle.addEventListener('click', function () {
                state.tpSl = !state.tpSl;

                if (!state.tpSl) {
                    tpInput.value = '';
                    slInput.value = '';
                }

                updateTpSl();
            });

            amountInput.addEventListener('input', function () {
                amountInput.value = amountInput.value.replace(/[^\d.]/g, '');
                showError('');
                renderSummary();
            });

            priceInput.addEventListener('input', function () {
                priceInput.value = priceInput.value.replace(/[^\d.]/g, '');
                showError('');
                renderSummary();
            });

            tpInput.addEventListener('input', function () {
                tpInput.value = tpInput.value.replace(/[^\d.]/g, '');
                validateTpSl();
            });

            slInput.addEventListener('input', function () {
                slInput.value = slInput.value.replace(/[^\d.]/g, '');
                validateTpSl();
            });

            function validateTpSl() {
                const price = state.type === 'market' ? state.price : (parseFloat(priceInput.value) || 0);
                const takeProfit = parseFloat(tpInput.value) || 0;
                const stopLoss = parseFloat(slInput.value) || 0;
                let message = '';

                if (state.tpSl && price > 0) {
                    if (takeProfit > 0 && state.side === 'buy' && takeProfit <= price) {
                        message = 'Take profit must be above the current price for a long.';
                    } else if (takeProfit > 0 && state.side === 'sell' && takeProfit >= price) {
                        message = 'Take profit must be below the current price for a short.';
                    } else if (stopLoss > 0 && state.side === 'buy' && stopLoss >= price) {
                        message = 'Stop loss must be below the current price for a long.';
                    } else if (stopLoss > 0 && state.side === 'sell' && stopLoss <= price) {
                        message = 'Stop loss must be above the current price for a short.';
                    }
                }

                tpSlError.textContent = message;
                tpSlError.classList.toggle('hidden', !message);

                return message;
            }

            positionsBody.addEventListener('click', function (event) {
                const button = event.target.closest('[data-close-position]');

                if (!button) {
                    return;
                }

                if (! kycVerified) {
                    window.location.href = kycUrl;
                    return;
                }

                const position = positions.find(function (item) {
                    return item.id === button.dataset.closePosition;
                });

                if (!position) {
                    return;
                }

                const mark = positionMark(position);

                if (!(mark > 0)) {
                    if (typeof window.profitmasstradeproToast === 'function') {
                        window.profitmasstradeproToast({
                            tone: 'error',
                            title: 'Price unavailable',
                            message: 'A live mark price is required before this position can be closed.',
                        });
                    }

                    return;
                }

                closePositionId.value = position.id;
                closeExitPrice.value = mark.toFixed(8);
                closePositionForm.submit();
            });

            $('tradeForm').addEventListener('submit', function (event) {
                if (! kycVerified) {
                    event.preventDefault();
                    window.location.href = kycUrl;
                    return;
                }

                const amount = parseFloat(amountInput.value) || 0;
                const price = parseFloat(priceInput.value) || 0;
                const effectivePrice = state.type === 'market' ? state.price : price;
                let message = '';

                if (!(amount > 0)) {
                    message = 'Enter an amount greater than zero.';
                } else if (state.type !== 'market' && !(price > 0)) {
                    message = 'Enter a valid order price.';
                } else if (state.mode === 'futures' && state.tpSl) {
                    message = validateTpSl();
                }

                if (message) {
                    event.preventDefault();
                    showError(message);
                    return;
                }

                if (state.mode === 'spot' && state.side === 'sell') {
                    const holdings = positions
                        .filter(function (position) {
                            return position.market === 'spot' && position.symbol === state.symbol;
                        })
                        .reduce(function (total, position) {
                            return total + (parseFloat(position.quantity) || 0);
                        }, 0);

                    if (holdings + 0.00000001 < amount) {
                        event.preventDefault();
                        const note = 'You only hold ' + Number(holdings.toPrecision(8)) + ' ' + state.symbol + ' in spot positions.';

                        showError(note);

                        if (typeof window.profitmasstradeproToast === 'function') {
                            window.profitmasstradeproToast({ tone: 'error', title: 'Not enough holdings', message: note });
                        }

                        return;
                    }
                } else {
                    const notional = amount * effectivePrice;
                    const fee = notional * 0.0006;
                    const leverage = state.mode === 'futures' ? state.leverage : 1;
                    const margin = state.mode === 'futures' ? notional / leverage : notional;
                    const required = margin + fee;

                    if (required > available + 0.00001) {
                        event.preventDefault();
                        const note = 'This order requires ' + fmtMoney(required) + ' including fees. Your available balance is ' + fmtMoney(available) + '.';

                        showError(note);

                        if (typeof window.profitmasstradeproToast === 'function') {
                            window.profitmasstradeproToast({ tone: 'error', title: 'Insufficient funds', message: note });
                        }

                        return;
                    }
                }

                showError('');
                syncHiddenFields();
            });

            $('marketPickerBtn').addEventListener('click', openMarketModal);
            $('closeMarketModal').addEventListener('click', closeMarketModal);
            marketModal.addEventListener('click', function (event) {
                if (event.target === marketModal) closeMarketModal();
            });
            marketSearch.addEventListener('input', function () {
                renderMarketList(marketSearch.value);
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeMarketModal();
            });

            watchBtn.addEventListener('click', function () {
                const index = state.watch.indexOf(state.symbol);

                if (index === -1) {
                    state.watch.push(state.symbol);
                } else {
                    state.watch.splice(index, 1);
                }

                localStorage.setItem('profitmasstradepro_watchlist', JSON.stringify(state.watch));
                updateWatch();
            });

            leverageValue.textContent = state.leverage + 'x';
            updateTpSl();
            applyMode();
            applySide();
            applyType();
            syncHiddenFields();
            updateHeader();
            renderPositions();
            loadChart();
            loadTicker();
            loadBook();

            setInterval(loadTicker, 5000);
            setInterval(loadBook, 3000);
        });
    </script>
@endpush
