@extends('layouts.dashboard')

@section('title', 'Stock Trading - OrbitX')
@section('breadcrumb', 'Stock Trading')

@php
    $markets = [
        ['id' => 'BTC', 'name' => 'Bitcoin', 'pair' => 'BTC/USDT', 'symbol' => 'BINANCE:BTCUSDT', 'logo' => asset('images/crypto/btc.png')],
        ['id' => 'ETH', 'name' => 'Ethereum', 'pair' => 'ETH/USDT', 'symbol' => 'BINANCE:ETHUSDT', 'logo' => asset('images/crypto/eth.png')],
        ['id' => 'SOL', 'name' => 'Solana', 'pair' => 'SOL/USDT', 'symbol' => 'BINANCE:SOLUSDT', 'logo' => asset('images/crypto/solana.jfif')],
        ['id' => 'BNB', 'name' => 'BNB', 'pair' => 'BNB/USDT', 'symbol' => 'BINANCE:BNBUSDT', 'logo' => null],
    ];
@endphp

@push('styles')
    <style>
        .market-tab {
            color: #6b7280;
        }

        .market-tab:hover {
            background: #f3f4f6;
            color: #111827;
        }

        .market-tab.is-active {
            background: rgba(37, 106, 70, 0.08);
            color: #256A46;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Stock Trading</h1>
                <p class="mt-1 text-sm text-gray-500">Track live crypto markets and manage your positions</p>
            </div>
            <a href="https://www.tradingview.com/markets/cryptocurrencies/" target="_blank" rel="noopener noreferrer"
                class="inline-flex w-fit items-center gap-2 rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">
                Open full market <i data-lucide="arrow-up-right" class="h-4 w-4"></i>
            </a>
        </div>

        <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_300px]">
            <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-gray-200 px-4 py-3">
                    <div class="flex items-center gap-2">
                        <span class="flex h-2 w-2 rounded-full bg-emerald-500"></span>
                        <span id="chartTitle" class="text-sm font-semibold text-gray-900">BTC/USDT</span>
                        <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[11px] font-medium text-gray-500">Live chart</span>
                    </div>
                    <div class="flex flex-wrap gap-1" id="marketTabs">
                        @foreach ($markets as $market)
                            <button type="button"
                                class="market-tab {{ $loop->first ? 'is-active' : '' }} rounded-md px-3 py-1.5 text-xs font-semibold transition"
                                data-market-tab="{{ $market['id'] }}">
                                {{ $market['pair'] }}
                            </button>
                        @endforeach
                    </div>
                </div>

                <div id="tradingviewChart" class="h-[560px] w-full bg-gray-50"></div>
            </div>

            <div class="space-y-4">
                <div class="rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-4 py-3">
                        <h2 class="text-sm font-semibold text-gray-900">Watchlist</h2>
                    </div>
                    <div class="divide-y divide-gray-100">
                        @foreach ($markets as $market)
                            <button type="button" class="flex w-full items-center justify-between gap-3 px-4 py-3 text-left transition hover:bg-gray-50" data-market-tab="{{ $market['id'] }}">
                                <span class="flex items-center gap-3">
                                    <span class="flex h-8 w-8 items-center justify-center overflow-hidden rounded-full bg-gray-50">
                                        @if ($market['logo'])
                                            <img src="{{ $market['logo'] }}" alt="" class="h-5 w-5 object-contain">
                                        @else
                                            <span class="text-[9px] font-bold text-amber-600">BNB</span>
                                        @endif
                                    </span>
                                    <span>
                                        <span class="block text-sm font-semibold text-gray-900">{{ $market['pair'] }}</span>
                                        <span class="block text-xs text-gray-500">{{ $market['name'] }}</span>
                                    </span>
                                </span>
                                <i data-lucide="chevron-right" class="h-4 w-4 text-gray-400"></i>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="rounded-xl border border-[#256A46]/15 bg-[#256A46]/5 p-5">
                    <div class="flex items-start gap-3">
                        <span class="flex h-9 w-9 flex-shrink-0 items-center justify-center rounded-lg bg-white text-[#256A46]"><i data-lucide="line-chart" class="h-4 w-4"></i></span>
                        <div>
                            <p class="text-sm font-semibold text-gray-900">Powered by TradingView</p>
                            <p class="mt-1 text-xs leading-relaxed text-gray-600">Charts, indicators, and drawing tools are streamed live. OrbitX does not execute trades from this preview.</p>
                        </div>
                    </div>
                </div>

                <div class="rounded-xl border border-amber-200 bg-amber-50 p-5">
                    <p class="text-sm font-semibold text-amber-800">Risk notice</p>
                    <p class="mt-1 text-xs leading-relaxed text-amber-700">Crypto assets are volatile. Only trade with funds you can afford to lose.</p>
                </div>
            </div>
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Market analysis</p>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">Live indicators</h3>
                <p class="mt-1 text-sm text-gray-600">Add moving averages, RSI, and volume directly inside the chart.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Multi-timeframe</p>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">From 1m to 1M</h3>
                <p class="mt-1 text-sm text-gray-600">Switch intervals with the toolbar to match your strategy.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Watchlist</p>
                <h3 class="mt-2 text-sm font-semibold text-gray-900">Track major pairs</h3>
                <p class="mt-1 text-sm text-gray-600">Jump between BTC, ETH, SOL, and BNB markets instantly.</p>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const markets = @json(collect($markets)->keyBy('id'));
            const chart = document.getElementById('tradingviewChart');
            const chartTitle = document.getElementById('chartTitle');
            const tabs = Array.from(document.querySelectorAll('[data-market-tab]'));

            const loadChart = function (id) {
                const market = markets[id];

                if (!market) return;

                chart.innerHTML = '';
                chartTitle.textContent = market.pair;

                const iframe = document.createElement('iframe');
                iframe.src = 'https://s.tradingview.com/widgetembed/?symbol=' + encodeURIComponent(market.symbol)
                    + '&interval=60&theme=light&style=1&locale=en&timezone=Etc%2FUTC'
                    + '&withdateranges=1&hidesidetoolbar=0&symboledit=1&saveimage=0&toolbarbg=F1F3F6'
                    + '&studies=%5B%5D';
                iframe.style.width = '100%';
                iframe.style.height = '100%';
                iframe.style.border = '0';
                iframe.setAttribute('allowfullscreen', 'true');
                iframe.setAttribute('loading', 'lazy');
                iframe.setAttribute('title', market.pair + ' live chart');

                chart.appendChild(iframe);

                tabs.forEach(function (tab) {
                    tab.classList.toggle('is-active', tab.dataset.marketTab === id);
                });
            };

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    loadChart(tab.dataset.marketTab);
                });
            });

            loadChart('BTC');
        });
    </script>
@endpush
