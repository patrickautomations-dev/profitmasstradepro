@extends('layouts.dashboard')

@section('title', 'Options - Profit Mass Trade Pro')
@section('breadcrumb', 'Options')

@php
    $kycVerified = (bool) ($kycVerified ?? (session('profitmasstradepro_kyc.status') === 'verified'));
@endphp

@push('styles')
    <style>
        .num {
            font-variant-numeric: tabular-nums;
        }

        .no-scrollbar::-webkit-scrollbar {
            display: none;
        }

        .no-scrollbar {
            -ms-overflow-style: none;
            scrollbar-width: none;
        }

        .opt-under {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            flex-shrink: 0;
            border-radius: 10px;
            border: 1px solid #e5e7eb;
            padding: 5px 10px 5px 6px;
            font-size: 12px;
            font-weight: 700;
            color: #6b7280;
            transition: all 140ms ease;
        }

        .opt-under:hover {
            color: #111827;
            border-color: #d1d5db;
        }

        .opt-under.is-active {
            border-color: rgba(37, 106, 70, 0.45);
            background: rgba(37, 106, 70, 0.08);
            color: #111827;
        }

        .opt-expiry {
            flex-shrink: 0;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
            padding: 4px 10px;
            font-size: 11.5px;
            font-weight: 600;
            color: #6b7280;
            transition: all 140ms ease;
        }

        .opt-expiry:hover {
            color: #111827;
            border-color: #d1d5db;
        }

        .opt-expiry.is-active {
            border-color: #256a46;
            background: #256a46;
            color: #fff;
        }

        .opt-seg {
            display: inline-flex;
            align-items: center;
            gap: 2px;
            padding: 3px;
            border-radius: 10px;
            background: #f3f4f6;
        }

        .opt-seg button {
            border-radius: 8px;
            padding: 6px 14px;
            font-size: 12px;
            font-weight: 700;
            color: #6b7280;
            transition: all 140ms ease;
        }

        .opt-seg button:hover {
            color: #111827;
        }

        .opt-seg button.is-active {
            background: #fff;
            color: #256a46;
            box-shadow: 0 1px 3px rgba(17, 24, 39, 0.12);
        }

        .opt-seg button.is-active.is-put {
            color: #dc2626;
        }

        .chain-row {
            transition: background 100ms ease;
        }

        .chain-row:hover {
            background: #f9fafb;
        }

        .chain-row.is-itm {
            background: rgba(17, 24, 39, 0.022);
        }

        .chain-row.is-itm:hover {
            background: #f3f4f6;
        }

        .chain-row.is-selected,
        .chain-row.is-selected:hover {
            background: rgba(37, 106, 70, 0.08);
            box-shadow: inset 3px 0 0 #256a46;
        }

        .qr-grid {
            display: grid;
            grid-template-columns: repeat(4, minmax(0, 1fr));
            gap: 5px;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Options</h1>
                <p class="mt-1 text-sm text-gray-500">Buy calls and puts on US stocks and ETFs with USDT.</p>
            </div>
            <div class="flex flex-wrap items-center gap-2">
                <span id="marketStatus" class="inline-flex items-center gap-2 rounded-full border border-gray-200 bg-white px-3 py-1.5 text-[11px] font-semibold text-gray-600">
                    <span id="marketDot" class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                    <span id="marketStatusText">Checking market</span>
                    <span id="clockLabel" class="font-normal text-gray-400">ET</span>
                </span>
                <a href="{{ route('deposit.show') }}" class="inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                    <i data-lucide="arrow-down-to-line" class="h-4 w-4"></i> Deposit funds
                </a>
            </div>
        </div>

        @include('partials.kyc-trade-notice')

        <div class="flex items-start gap-2 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-[12px] leading-relaxed text-amber-900">
            <i data-lucide="shield-alert" class="mt-0.5 h-4 w-4 flex-shrink-0 text-amber-600"></i>
            <span>Options are price-tracking contracts. You do not own the underlying shares. The premium you pay is the maximum you can lose, and positions settle in USDT.</span>
        </div>

        <div id="marketNotice" class="hidden flex items-start gap-2 rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-[12px] leading-relaxed text-gray-600">
            <i data-lucide="clock-3" class="mt-0.5 h-4 w-4 flex-shrink-0 text-gray-400"></i>
            <span>The US market is closed. You can review chains and submit orders for the next session. Options trade 9:30 to 16:00 ET on weekdays.</span>
        </div>

        <div class="grid gap-4 xl:grid-cols-[minmax(0,1fr)_360px]">
            <div class="space-y-4">
                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="border-b border-gray-200 px-4 py-3">
                        <div id="underlyingTabs" class="no-scrollbar -mx-1 flex gap-1.5 overflow-x-auto px-1" role="tablist" aria-label="Underlying"></div>
                    </div>

                    <div class="flex items-center gap-3 border-b border-gray-200 px-4 py-2.5">
                        <span class="flex-shrink-0 text-[10px] font-semibold uppercase tracking-wide text-gray-400">Expiry</span>
                        <div id="expiryTabs" class="no-scrollbar flex gap-1.5 overflow-x-auto"></div>
                    </div>

                    <div class="flex flex-wrap items-center gap-3 px-4 py-4">
                        <span id="underlyingBadge" class="flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-full text-[15px] font-bold"></span>
                        <div class="min-w-0">
                            <div class="flex items-center gap-2">
                                <span id="underlyingSymbol" class="text-[17px] font-bold text-gray-900">--</span>
                                <span class="rounded bg-gray-100 px-1.5 py-0.5 text-[9.5px] font-bold text-gray-500">OPTIONS</span>
                            </div>
                            <div id="underlyingName" class="truncate text-[11.5px] text-gray-500">--</div>
                        </div>
                        <div class="ml-auto text-right">
                            <div id="underlyingPrice" class="num text-xl font-semibold tracking-tight text-gray-900">--</div>
                            <div id="underlyingChange" class="num text-[11.5px] font-semibold text-gray-400">--</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 divide-x divide-gray-200 border-t border-gray-200 bg-gray-50/60 sm:grid-cols-4">
                        <div class="px-4 py-2.5">
                            <div class="text-[10px] text-gray-400">Contract size</div>
                            <div class="num mt-0.5 text-[12.5px] font-semibold text-gray-900">100 shares</div>
                        </div>
                        <div class="px-4 py-2.5">
                            <div class="text-[10px] text-gray-400">Expiries</div>
                            <div id="expiryCount" class="num mt-0.5 text-[12.5px] font-semibold text-gray-900">6</div>
                        </div>
                        <div class="px-4 py-2.5">
                            <div class="text-[10px] text-gray-400">Implied vol</div>
                            <div id="atmIv" class="num mt-0.5 text-[12.5px] font-semibold text-gray-900">--</div>
                        </div>
                        <div class="px-4 py-2.5">
                            <div class="text-[10px] text-gray-400">Settlement</div>
                            <div class="mt-0.5 text-[12.5px] font-semibold text-gray-900">USDT cash</div>
                        </div>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-4 py-2.5">
                        <div class="flex items-center gap-3">
                            <div class="opt-seg" id="typeTabs">
                                <button type="button" data-type="call" class="is-active">Calls</button>
                                <button type="button" data-type="put">Puts</button>
                            </div>
                            <span id="chainCount" class="text-[11px] text-gray-400">-- contracts</span>
                        </div>
                        <div class="flex items-center gap-2 text-[10.5px] text-gray-400">
                            <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span>
                            Indicative quotes
                        </div>
                    </div>

                    <div class="max-h-[560px] overflow-auto overscroll-contain">
                        <table class="w-full min-w-[900px] text-[12px]">
                            <thead class="sticky top-0 z-[1] bg-white">
                                <tr class="border-b border-gray-200 text-gray-400">
                                    <th class="px-3 py-2 text-left font-medium">Strike</th>
                                    <th class="px-3 py-2 text-right font-medium">Bid</th>
                                    <th class="px-3 py-2 text-right font-medium">Ask</th>
                                    <th class="px-3 py-2 text-right font-medium">Mid</th>
                                    <th class="px-3 py-2 text-right font-medium">IV</th>
                                    <th class="px-3 py-2 text-right font-medium">Delta</th>
                                    <th class="px-3 py-2 text-right font-medium">Gamma</th>
                                    <th class="px-3 py-2 text-right font-medium">Theta</th>
                                    <th class="px-3 py-2 text-right font-medium">Vega</th>
                                    <th class="px-3 py-2 text-right font-medium">OI</th>
                                    <th class="px-3 py-2 text-right font-medium">Volume</th>
                                </tr>
                            </thead>
                            <tbody id="chainBody"></tbody>
                        </table>
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2 border-t border-gray-200 bg-gray-50/60 px-4 py-2.5 text-[10.5px] text-gray-400">
                        <span>Select a strike to load the order ticket.</span>
                        <span>Greeks computed with Black-Scholes from the indicative quote.</span>
                    </div>
                </div>

                <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
                    <div class="flex flex-wrap items-center justify-between gap-2 border-b border-gray-200 px-4 py-3">
                        <div class="flex items-center gap-2">
                            <i data-lucide="layers" class="h-4 w-4 text-gray-400"></i>
                            <h2 class="text-[13px] font-semibold text-gray-900">Option positions</h2>
                            <span id="optionPositionsCount" class="rounded-full bg-gray-100 px-1.5 py-0.5 text-[10px] font-semibold text-gray-500">{{ count($positions) }}</span>
                        </div>
                        <div class="flex items-center gap-2 text-[10.5px]">
                            <span class="rounded-full border border-gray-200 bg-gray-50 px-2 py-1 font-semibold text-gray-500">Unrealized <span id="optionUnrealized" class="num text-gray-900">$0.00</span></span>
                            <span class="rounded-full border border-emerald-100 bg-emerald-50 px-2 py-1 font-semibold text-emerald-700">Realized <span class="num">${{ number_format((float) $realizedPnl, 2) }}</span></span>
                        </div>
                    </div>

                    <div id="optionPositionsEmpty" class="{{ count($positions) ? 'hidden' : '' }} px-4 py-10 text-center">
                        <span class="mx-auto flex h-11 w-11 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                            <i data-lucide="layers" class="h-5 w-5"></i>
                        </span>
                        <p class="mt-3 text-[12.5px] font-semibold text-gray-700">No open option positions</p>
                        <p class="mt-1 text-[11.5px] text-gray-400">Pick a contract in the chain to buy a call or put.</p>
                    </div>

                    <div id="optionPositionsWrap" class="{{ count($positions) ? '' : 'hidden' }} overflow-x-auto">
                        <table class="w-full min-w-[780px] text-[12px]">
                            <thead>
                                <tr class="border-b border-gray-200 text-left text-[10.5px] font-medium text-gray-400">
                                    <th class="px-4 py-2">Contract</th>
                                    <th class="px-3 py-2">Type</th>
                                    <th class="px-3 py-2 text-right">Qty</th>
                                    <th class="px-3 py-2 text-right">Entry</th>
                                    <th class="px-3 py-2 text-right">Mark</th>
                                    <th class="px-3 py-2 text-right">Unrealized P&amp;L</th>
                                    <th class="px-3 py-2 text-right">Value</th>
                                    <th class="px-4 py-2 text-right">Action</th>
                                </tr>
                            </thead>
                            <tbody id="optionPositionsBody" class="divide-y divide-gray-100"></tbody>
                        </table>
                    </div>
                </div>

                <form id="closeOptionForm" method="POST" action="{{ route('options.close') }}" class="hidden">
                    @csrf
                    <input type="hidden" name="position_id" id="closeOptionPositionId">
                    <input type="hidden" name="mark" id="closeOptionMark">
                </form>
            </div>

            <div class="space-y-4">
                <form id="optionForm" method="POST" action="{{ route('options.store') }}" class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm xl:sticky xl:top-20">
                    @csrf
                    <input type="hidden" name="underlying" id="fUnderlying" value="">
                    <input type="hidden" name="type" id="fType" value="">
                    <input type="hidden" name="strike" id="fStrike" value="">
                    <input type="hidden" name="expiry" id="fExpiry" value="">
                    <input type="hidden" name="premium" id="fPremium" value="">

                    <div id="orderEmpty">
                        <div class="flex items-center justify-between">
                            <h2 class="text-[13px] font-semibold text-gray-900">Order ticket</h2>
                            <i data-lucide="ticket" class="h-4 w-4 text-gray-400"></i>
                        </div>
                        <div class="mt-6 px-2 pb-5 text-center">
                            <span class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-gray-100 text-gray-400">
                                <i data-lucide="mouse-pointer-click" class="h-5 w-5"></i>
                            </span>
                            <p class="mt-3 text-[13px] font-semibold text-gray-800">Pick a contract</p>
                            <p class="mx-auto mt-1 max-w-[220px] text-[11.5px] leading-relaxed text-gray-400">Choose a call or put strike in the chain to see the quote, Greeks and premium.</p>
                        </div>
                    </div>

                    <div id="orderBody" class="hidden space-y-3">
                        <div class="flex items-start gap-2">
                            <div class="min-w-0 flex-1">
                                <div id="orderTitle" class="truncate text-[14px] font-semibold text-gray-900">--</div>
                                <div id="orderMeta" class="num mt-0.5 text-[11px] text-gray-400">--</div>
                            </div>
                            <button type="button" id="clearContract" aria-label="Clear selection" class="flex h-7 w-7 flex-shrink-0 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">
                                <i data-lucide="x" class="h-4 w-4"></i>
                            </button>
                        </div>

                        <div class="flex items-center gap-2">
                            <span id="orderTypeBadge" class="rounded px-2 py-0.5 text-[10px] font-bold uppercase">--</span>
                            <span id="orderUnderlying" class="num text-[11px] text-gray-500">--</span>
                            <span id="orderDte" class="num ml-auto text-[10.5px] text-gray-400">--</span>
                        </div>

                        <div class="qr-grid text-[10.5px]">
                            <div class="rounded-lg bg-gray-50 px-2 py-1.5 ring-1 ring-gray-200">
                                <div class="text-gray-400">Bid</div>
                                <div id="orderBid" class="num mt-0.5 font-semibold text-[#256A46]">--</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 px-2 py-1.5 ring-1 ring-gray-200">
                                <div class="text-gray-400">Ask</div>
                                <div id="orderAsk" class="num mt-0.5 font-semibold text-red-600">--</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 px-2 py-1.5 ring-1 ring-gray-200">
                                <div class="text-gray-400">Mid</div>
                                <div id="orderMid" class="num mt-0.5 font-semibold text-gray-900">--</div>
                            </div>
                            <div class="rounded-lg bg-gray-50 px-2 py-1.5 ring-1 ring-gray-200">
                                <div class="text-gray-400">IV</div>
                                <div id="orderIv" class="num mt-0.5 font-semibold text-gray-900">--</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-3 gap-x-3 gap-y-1 rounded-lg border border-gray-200 bg-gray-50/60 px-3 py-2 text-[10.5px]">
                            <div class="flex justify-between gap-1"><span class="text-gray-400">Delta</span><span id="orderDelta" class="num text-gray-700">--</span></div>
                            <div class="flex justify-between gap-1"><span class="text-gray-400">Gamma</span><span id="orderGamma" class="num text-gray-700">--</span></div>
                            <div class="flex justify-between gap-1"><span class="text-gray-400">Theta</span><span id="orderTheta" class="num text-gray-700">--</span></div>
                            <div class="flex justify-between gap-1"><span class="text-gray-400">Vega</span><span id="orderVega" class="num text-gray-700">--</span></div>
                            <div class="flex justify-between gap-1"><span class="text-gray-400">OI</span><span id="orderOi" class="num text-gray-700">--</span></div>
                            <div class="flex justify-between gap-1"><span class="text-gray-400">Vol</span><span id="orderVolume" class="num text-gray-700">--</span></div>
                        </div>

                        <div class="flex items-center gap-2 pt-0.5">
                            <span class="text-[11.5px] font-medium text-gray-500">Contracts</span>
                            <div class="ml-auto flex items-center gap-1">
                                <button type="button" id="qtyMinus" aria-label="Fewer contracts" class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:bg-gray-50">
                                    <i data-lucide="minus" class="h-3.5 w-3.5"></i>
                                </button>
                                <input id="optQty" name="quantity" type="text" inputmode="numeric" value="1" aria-label="Contracts" class="num h-8 w-16 rounded-lg border border-gray-200 text-center text-sm font-semibold text-gray-900 focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                                <button type="button" id="qtyPlus" aria-label="More contracts" class="flex h-8 w-8 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:bg-gray-50">
                                    <i data-lucide="plus" class="h-3.5 w-3.5"></i>
                                </button>
                            </div>
                        </div>

                        <div class="space-y-1 rounded-lg border border-gray-200 bg-gray-50/60 px-3 py-2 text-[11.5px]">
                            <div class="flex justify-between"><span class="text-gray-400">Premium, max loss</span><span id="orderPremium" class="num font-semibold text-gray-900">--</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">Fees</span><span id="orderFee" class="num text-gray-600">--</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">Total</span><span id="orderTotal" class="num font-semibold text-gray-900">--</span></div>
                            <div class="flex justify-between"><span class="text-gray-400">Break-even</span><span id="orderBreakEven" class="num text-gray-600">--</span></div>
                        </div>

                        <div class="flex items-center justify-between text-[11.5px]">
                        <span class="text-gray-400">Available</span>
                        <span class="num font-semibold text-gray-900">${{ number_format($available, 2) }} USDT</span>
                        </div>

                        <button type="submit" id="buyOptionBtn" @disabled(! $kycVerified) class="w-full rounded-lg bg-[#256A46] px-4 py-2.5 text-[12.5px] font-bold text-white transition hover:bg-[#1d5738] disabled:cursor-not-allowed disabled:opacity-50">
                            Buy contract
                        </button>

                        <p class="text-[10px] leading-relaxed text-gray-400">Market orders fill at the indicative ask. The premium and fees are debited from your available balance when the order is accepted.</p>
                    </div>
                </form>

                <div class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                    <h2 class="text-[13px] font-semibold text-gray-900">Options details</h2>
                    <div class="mt-2 space-y-1.5 text-[11.5px]">
                        <div class="flex justify-between gap-3"><span class="text-gray-400">Contract size</span><span class="num font-medium text-gray-700">100 shares</span></div>
                        <div class="flex justify-between gap-3"><span class="text-gray-400">Expiries shown</span><span class="num font-medium text-gray-700">6 weekly</span></div>
                        <div class="flex justify-between gap-3"><span class="text-gray-400">Max contracts / order</span><span class="num font-medium text-gray-700">10,000</span></div>
                        <div class="flex justify-between gap-3"><span class="text-gray-400">Quote source</span><span class="font-medium text-gray-700">Indicative chain</span></div>
                    </div>
                    <p class="mt-3 border-t border-gray-100 pt-3 text-[10.5px] leading-relaxed text-gray-400">Quotes and Greeks are model-generated for this demo. Live options trading depends on market hours and available liquidity.</p>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const underlyings = @json($underlyings);
            const expiries = @json($expiries);
            const positions = @json($positions);
            const available = {{ (float) $available }};
            const kycVerified = @json($kycVerified);
            const kycUrl = @json(route('kyc.status'));
            const RISK_FREE = 0.042;
            const MULTIPLIER = 100;

            const state = {
                symbol: underlyings[0]?.symbol ?? '',
                expiry: expiries[0]?.date ?? '',
                type: 'call',
                selected: null,
                qty: 1,
                chain: [],
            };

            const $ = (id) => document.getElementById(id);
            const money = (value) => '$' + Number(value).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
            const number = (value, digits = 2) => Number(value).toLocaleString('en-US', { minimumFractionDigits: digits, maximumFractionDigits: digits });
            const compact = (value) => {
                if (value >= 1000000) return (value / 1000000).toFixed(1) + 'M';
                if (value >= 1000) return (value / 1000).toFixed(1) + 'K';
                return String(value);
            };
            const underlying = () => underlyings.find((item) => item.symbol === state.symbol) ?? underlyings[0];
            const expiry = () => expiries.find((item) => item.date === state.expiry) ?? expiries[0];

            function normCdf(x) {
                const t = 1 / (1 + 0.2316419 * Math.abs(x));
                const density = 0.3989423 * Math.exp(-x * x / 2);
                const p = 1 - density * t * (0.3193815 + t * (-0.3565638 + t * (1.781478 + t * (-1.821256 + t * 1.330274))));
                return x > 0 ? p : 1 - p;
            }

            function blackScholes(spot, strike, years, volatility, type) {
                if (years <= 0) {
                    return Math.max(type === 'call' ? spot - strike : strike - spot, 0);
                }

                const sqrtT = Math.sqrt(years);
                const d1 = (Math.log(spot / strike) + (RISK_FREE + volatility * volatility / 2) * years) / (volatility * sqrtT);
                const d2 = d1 - volatility * sqrtT;

                if (type === 'call') {
                    return spot * normCdf(d1) - strike * Math.exp(-RISK_FREE * years) * normCdf(d2);
                }

                return strike * Math.exp(-RISK_FREE * years) * normCdf(-d2) - spot * normCdf(-d1);
            }

            function greeksFor(spot, strike, years, volatility, type) {
                const sqrtT = Math.sqrt(years);
                const d1 = (Math.log(spot / strike) + (RISK_FREE + volatility * volatility / 2) * years) / (volatility * sqrtT);
                const d2 = d1 - volatility * sqrtT;
                const nd1 = normCdf(d1);
                const density = Math.exp(-d1 * d1 / 2) / Math.sqrt(2 * Math.PI);
                const delta = type === 'call' ? nd1 : nd1 - 1;
                const gamma = density / (spot * volatility * sqrtT);
                const theta = (-(spot * density * volatility) / (2 * sqrtT) - (type === 'call' ? 1 : -1) * RISK_FREE * strike * Math.exp(-RISK_FREE * years) * normCdf(type === 'call' ? d2 : -d2)) / 365;
                const vega = spot * density * sqrtT / 100;

                return { delta, gamma, theta, vega };
            }

            function strikeStep(price) {
                if (price < 25) return 0.5;
                if (price < 50) return 1;
                if (price < 100) return 2.5;
                if (price < 250) return 5;
                if (price < 500) return 5;
                return 10;
            }

            function buildChain() {
                const base = underlying();
                const exp = expiry();
                const step = strikeStep(base.price);
                const atm = Math.round(base.price / step) * step;
                const years = Math.max(exp.dte, 0.5) / 365;
                const contracts = [];

                for (let offset = -10; offset <= 10; offset++) {
                    const strike = Math.round((atm + offset * step) * 100) / 100;
                    const moneyness = Math.abs(Math.log(strike / base.price));
                    const skew = base.iv * (1 + 2.2 * moneyness);

                    ['call', 'put'].forEach((type) => {
                        const volatility = Math.min(2.5, skew + (type === 'put' ? 0.015 : 0));
                        const rawMid = Math.max(0.01, blackScholes(base.price, strike, years, volatility, type));
                        const mid = Math.round(rawMid * 100) / 100;
                        const spread = Math.max(0.02, mid * 0.06);
                        const bid = Math.max(0.01, Math.round((mid - spread / 2) * 100) / 100);
                        const ask = Math.max(bid + 0.01, Math.round((mid + spread / 2) * 100) / 100);
                        const greeks = greeksFor(base.price, strike, years, volatility, type);
                        const seed = (base.symbol.charCodeAt(0) + Math.round(strike * 100) + exp.dte) % 97;
                        const distance = Math.abs(strike / base.price - 1);
                        const volume = Math.max(5, Math.round(12000 * Math.exp(-distance * 28) * (1 + (seed % 17) / 10)));
                        const openInterest = Math.max(50, Math.round(volume * (2 + (seed % 5))));

                        contracts.push({
                            symbol: `${base.symbol}-${exp.date}-${type.charAt(0).toUpperCase()}-${strike}`,
                            underlying: base.symbol,
                            expiry: exp.date,
                            type,
                            strike,
                            bid,
                            ask,
                            mid,
                            last: mid,
                            iv: volatility,
                            delta: greeks.delta,
                            gamma: greeks.gamma,
                            theta: greeks.theta,
                            vega: greeks.vega,
                            volume,
                            openInterest,
                        });
                    });
                }

                state.chain = contracts;
            }

            function quoteForPosition(position) {
                const base = underlyings.find((item) => item.symbol === position.underlying);
                const exp = expiries.find((item) => item.date === position.expiry);

                if (!base) {
                    return 0;
                }

                const dte = exp ? exp.dte : Math.round((new Date(position.expiry) - new Date()) / 86400000);
                const years = Math.max(dte, 0.5) / 365;
                const moneyness = Math.abs(Math.log(position.strike / base.price));
                const skew = base.iv * (1 + 2.2 * moneyness);
                const volatility = Math.min(2.5, skew + (position.type === 'put' ? 0.015 : 0));

                return Math.max(0.01, Math.round(blackScholes(base.price, position.strike, years, volatility, position.type) * 100) / 100);
            }

            function renderPositions() {
                const body = $('optionPositionsBody');
                let total = 0;

                body.innerHTML = positions.map((position) => {
                    const mark = quoteForPosition(position);
                    const quantity = Number(position.quantity) || 0;
                    const entry = Number(position.entry_premium) || 0;
                    const multiplier = Number(position.multiplier) || MULTIPLIER;
                    const pnl = (mark - entry) * multiplier * quantity;
                    const value = mark * multiplier * quantity;
                    const pnlPercent = entry > 0 ? ((mark - entry) / entry) * 100 : 0;
                    const positive = pnl >= 0;
                    const color = positive ? 'text-emerald-600' : 'text-red-600';

                    total += pnl;

                    return `
                        <tr class="num hover:bg-gray-50">
                            <td class="px-4 py-2.5">
                                <div class="font-semibold text-gray-900">${position.underlying} ${money(position.strike)}</div>
                                <div class="text-[10.5px] text-gray-400">${position.expiry} expiry</div>
                            </td>
                            <td class="px-3 py-2.5">
                                <span class="rounded px-1.5 py-0.5 text-[10px] font-bold uppercase ${position.type === 'call' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600'}">${position.type}</span>
                            </td>
                            <td class="px-3 py-2.5 text-right font-semibold text-gray-900">${quantity}</td>
                            <td class="px-3 py-2.5 text-right text-gray-600">${money(entry)}</td>
                            <td class="px-3 py-2.5 text-right text-gray-900">${money(mark)}</td>
                            <td class="px-3 py-2.5 text-right">
                                <span class="font-semibold ${color}">${positive ? '+' : '-'}${money(Math.abs(pnl))}</span>
                                <span class="ml-1 text-[10.5px] ${color}">${positive ? '+' : ''}${pnlPercent.toFixed(1)}%</span>
                            </td>
                            <td class="px-3 py-2.5 text-right text-gray-600">${money(value)}</td>
                            <td class="px-4 py-2.5 text-right"><button type="button" data-close-option="${position.id}" class="rounded-lg border border-gray-300 bg-white px-2.5 py-1.5 text-[10.5px] font-semibold text-gray-700 transition hover:border-[#256A46] hover:text-[#256A46]">Close</button></td>
                        </tr>
                    `;
                }).join('');

                $('optionUnrealized').textContent = (total >= 0 ? '+' : '-') + money(Math.abs(total));
                $('optionUnrealized').classList.toggle('text-emerald-600', total > 0);
                $('optionUnrealized').classList.toggle('text-red-600', total < 0);
                $('optionUnrealized').classList.toggle('text-gray-900', total === 0);
                $('optionPositionsCount').textContent = String(positions.length);
                $('optionPositionsEmpty').classList.toggle('hidden', positions.length > 0);
                $('optionPositionsWrap').classList.toggle('hidden', positions.length === 0);
            }

            function renderUnderlyings() {
                $('underlyingTabs').innerHTML = underlyings.map((item) => `
                    <button type="button" data-symbol="${item.symbol}" class="opt-under ${state.symbol === item.symbol ? 'is-active' : ''}" role="tab" aria-selected="${state.symbol === item.symbol}">
                        <span class="flex h-6 w-6 items-center justify-center rounded-full text-[9.5px] font-bold" style="background:${item.color}1a;color:${item.color}">${item.symbol.slice(0, 2)}</span>
                        <span>${item.symbol}</span>
                    </button>
                `).join('');
            }

            function renderExpiries() {
                $('expiryTabs').innerHTML = expiries.map((item) => `
                    <button type="button" data-expiry="${item.date}" class="opt-expiry ${state.expiry === item.date ? 'is-active' : ''}">
                        ${item.label}<span class="ml-1 text-[10px] opacity-70">${item.dte}d</span>
                    </button>
                `).join('');
            }

            function updateHeader() {
                const base = underlying();
                const change = ((base.symbol.charCodeAt(0) + base.symbol.length * 7) % 40 - 18) / 10;
                const positive = change >= 0;

                $('underlyingBadge').textContent = base.symbol.slice(0, 2);
                $('underlyingBadge').style.background = base.color + '1a';
                $('underlyingBadge').style.color = base.color;
                $('underlyingSymbol').textContent = base.symbol;
                $('underlyingName').textContent = base.name;
                $('underlyingPrice').textContent = money(base.price);
                $('underlyingChange').textContent = `${positive ? '+' : ''}${change.toFixed(2)}% today`;
                $('underlyingChange').className = `num text-[11.5px] font-semibold ${positive ? 'text-[#256A46]' : 'text-red-600'}`;
                $('expiryCount').textContent = String(expiries.length);
                $('atmIv').textContent = (base.iv * 100).toFixed(1) + '%';

                const active = state.chain.find((item) => item.strike >= base.price && item.type === state.type);
                $('chainCount').textContent = `${state.chain.filter((item) => item.type === state.type).length} contracts · ${active ? money(active.strike) : ''} ATM`;
            }

            function renderChain() {
                const base = underlying();
                const rows = state.chain.filter((item) => item.type === state.type).sort((a, b) => a.strike - b.strike);
                let atmInserted = false;

                $('chainBody').innerHTML = rows.map((item) => {
                    let html = '';
                    const isItm = state.type === 'call' ? item.strike < base.price : item.strike > base.price;
                    const isSelected = state.selected && state.selected.symbol === item.symbol;

                    if (!atmInserted && item.strike >= base.price) {
                        atmInserted = true;
                        html += `
                            <tr class="bg-[#256A46]/[0.04]">
                                <td colspan="11" class="px-3 py-1 text-center text-[10px] font-semibold tracking-wide text-[#256A46]">
                                    ${base.symbol} ${money(base.price)} · at the money
                                </td>
                            </tr>
                        `;
                    }

                    html += `
                        <tr data-symbol="${item.symbol}" class="chain-row num cursor-pointer border-b border-gray-100 ${isSelected ? 'is-selected' : ''} ${isItm ? 'is-itm' : ''}">
                            <td class="px-3 py-2 text-left text-[12.5px] font-semibold text-gray-900">${number(item.strike)}</td>
                            <td class="px-3 py-2 text-right text-[#256A46]">${number(item.bid)}</td>
                            <td class="px-3 py-2 text-right text-red-600">${number(item.ask)}</td>
                            <td class="px-3 py-2 text-right text-gray-500">${number(item.mid)}</td>
                            <td class="px-3 py-2 text-right text-gray-500">${(item.iv * 100).toFixed(1)}%</td>
                            <td class="px-3 py-2 text-right text-gray-500">${item.delta.toFixed(3)}</td>
                            <td class="px-3 py-2 text-right text-gray-400">${item.gamma.toFixed(4)}</td>
                            <td class="px-3 py-2 text-right text-gray-400">${item.theta.toFixed(3)}</td>
                            <td class="px-3 py-2 text-right text-gray-400">${item.vega.toFixed(3)}</td>
                            <td class="px-3 py-2 text-right text-gray-400">${compact(item.openInterest)}</td>
                            <td class="px-3 py-2 text-right text-gray-400">${compact(item.volume)}</td>
                        </tr>
                    `;

                    return html;
                }).join('');

                if (!atmInserted) {
                    $('chainBody').insertAdjacentHTML('beforeend', `
                        <tr class="bg-[#256A46]/[0.04]">
                            <td colspan="11" class="px-3 py-1 text-center text-[10px] font-semibold tracking-wide text-[#256A46]">
                                ${base.symbol} ${money(base.price)} · at the money
                            </td>
                        </tr>
                    `);
                }
            }

            function clearSelection() {
                state.selected = null;
                state.qty = 1;
                $('optQty').value = '1';
                ['fUnderlying', 'fType', 'fStrike', 'fExpiry', 'fPremium'].forEach((id) => {
                    $(id).value = '';
                });
                renderChain();
                renderOrder();
            }

            function selectContract(contract) {
                state.selected = contract;
                state.qty = 1;
                $('optQty').value = '1';
                renderChain();
                renderOrder();
            }

            function renderOrder() {
                const contract = state.selected;
                const empty = $('orderEmpty');
                const body = $('orderBody');

                if (!contract) {
                    empty.classList.remove('hidden');
                    body.classList.add('hidden');
                    if (window.lucide) window.lucide.createIcons();
                    return;
                }

                empty.classList.add('hidden');
                body.classList.remove('hidden');

                const base = underlying();
                const exp = expiry();
                const cost = contract.mid * MULTIPLIER * state.qty;
                const fee = Math.max(0.65 * state.qty, cost * 0.0006);
                const total = cost + fee;
                const breakEven = contract.type === 'call' ? contract.strike + total / (MULTIPLIER * state.qty) : contract.strike - total / (MULTIPLIER * state.qty);

                $('orderTitle').textContent = `${base.symbol} ${money(contract.strike)} ${contract.type === 'call' ? 'Call' : 'Put'}`;
                $('orderMeta').textContent = `${exp.label} expiry · ${exp.dte}d to expiry · 100 shares per contract`;
                $('orderUnderlying').textContent = `${base.symbol} · ${money(base.price)}`;
                $('orderDte').textContent = `${exp.dte}d left`;

                const badge = $('orderTypeBadge');
                badge.textContent = contract.type;
                badge.className = `rounded px-2 py-0.5 text-[10px] font-bold uppercase ${contract.type === 'call' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600'}`;

                $('orderBid').textContent = number(contract.bid);
                $('orderAsk').textContent = number(contract.ask);
                $('orderMid').textContent = number(contract.mid);
                $('orderIv').textContent = (contract.iv * 100).toFixed(1) + '%';
                $('orderDelta').textContent = contract.delta.toFixed(3);
                $('orderGamma').textContent = contract.gamma.toFixed(4);
                $('orderTheta').textContent = contract.theta.toFixed(3);
                $('orderVega').textContent = contract.vega.toFixed(3);
                $('orderOi').textContent = compact(contract.openInterest);
                $('orderVolume').textContent = compact(contract.volume);

                $('orderPremium').textContent = money(cost);
                $('orderFee').textContent = money(fee);
                $('orderTotal').textContent = money(total);
                $('orderBreakEven').textContent = money(breakEven);

                $('fUnderlying').value = contract.underlying;
                $('fType').value = contract.type;
                $('fStrike').value = String(contract.strike);
                $('fExpiry').value = contract.expiry;
                $('fPremium').value = String(contract.mid);

                const button = $('buyOptionBtn');
                button.disabled = ! kycVerified;
                button.textContent = ! kycVerified ? 'Verify KYC to trade' : `Buy ${contract.type === 'call' ? 'Call' : 'Put'} · ${money(total)}`;
                button.className = ! kycVerified
                    ? 'w-full cursor-not-allowed rounded-lg bg-gray-400 px-4 py-2.5 text-[12.5px] font-bold text-white opacity-60'
                    : `w-full rounded-lg px-4 py-2.5 text-[12.5px] font-bold text-white transition ${contract.type === 'call' ? 'bg-[#256A46] hover:bg-[#1d5738]' : 'bg-red-600 hover:bg-red-700'}`;

                if (window.lucide) window.lucide.createIcons();
            }

            function refresh() {
                buildChain();
                renderUnderlyings();
                renderExpiries();
                updateHeader();
                renderChain();
                renderOrder();
                renderPositions();
            }

            function updateMarketStatus() {
                const parts = new Intl.DateTimeFormat('en-US', {
                    timeZone: 'America/New_York',
                    weekday: 'short',
                    hour: '2-digit',
                    minute: '2-digit',
                    hourCycle: 'h23',
                    timeZoneName: 'short',
                }).formatToParts(new Date());

                const get = (type) => parts.find((part) => part.type === type)?.value ?? '';
                const weekday = get('weekday');
                const minutes = Number(get('hour')) * 60 + Number(get('minute'));
                const open = !['Sat', 'Sun'].includes(weekday) && minutes >= 570 && minutes < 960;

                $('marketStatusText').textContent = open ? 'Market open' : 'Market closed';
                $('marketDot').className = `h-1.5 w-1.5 rounded-full ${open ? 'bg-emerald-500' : 'bg-amber-500'}`;
                $('clockLabel').textContent = `${get('hour')}:${get('minute')} ${get('timeZoneName')}`;
                $('marketNotice').classList.toggle('hidden', open);
            }

            $('underlyingTabs').addEventListener('click', (event) => {
                const button = event.target.closest('button[data-symbol]');
                if (!button || button.dataset.symbol === state.symbol) return;

                state.symbol = button.dataset.symbol;
                clearSelection();
                refresh();
            });

            $('expiryTabs').addEventListener('click', (event) => {
                const button = event.target.closest('button[data-expiry]');
                if (!button || button.dataset.expiry === state.expiry) return;

                state.expiry = button.dataset.expiry;
                clearSelection();
                refresh();
            });

            $('typeTabs').addEventListener('click', (event) => {
                const button = event.target.closest('button[data-type]');
                if (!button || button.dataset.type === state.type) return;

                state.type = button.dataset.type;
                clearSelection();
                renderUnderlyings();
                renderExpiries();
                updateHeader();
                renderChain();
                renderOrder();
                document.querySelectorAll('#typeTabs button').forEach((item) => {
                    item.classList.toggle('is-active', item.dataset.type === state.type);
                    item.classList.toggle('is-put', item.dataset.type === 'put');
                });
            });

            $('chainBody').addEventListener('click', (event) => {
                const row = event.target.closest('tr[data-symbol]');
                if (!row) return;

                const contract = state.chain.find((item) => item.symbol === row.dataset.symbol);
                if (contract) selectContract(contract);
            });

            $('clearContract').addEventListener('click', clearSelection);

            $('qtyMinus').addEventListener('click', () => {
                state.qty = Math.max(1, state.qty - 1);
                $('optQty').value = String(state.qty);
                renderOrder();
            });

            $('qtyPlus').addEventListener('click', () => {
                state.qty = Math.min(10000, state.qty + 1);
                $('optQty').value = String(state.qty);
                renderOrder();
            });

            $('optQty').addEventListener('input', (event) => {
                const parsed = parseInt(event.target.value.replace(/\D/g, ''), 10);
                state.qty = Number.isFinite(parsed) ? Math.min(10000, Math.max(1, parsed)) : 1;
                event.target.value = String(state.qty);
                renderOrder();
            });

            $('optionPositionsBody').addEventListener('click', (event) => {
                const button = event.target.closest('[data-close-option]');

                if (!button) return;

                if (! kycVerified) {
                    window.location.href = kycUrl;
                    return;
                }

                const position = positions.find((item) => item.id === button.dataset.closeOption);
                if (!position) return;

                const mark = quoteForPosition(position);

                if (!(mark > 0)) {
                    if (typeof window.profitmasstradeproToast === 'function') {
                        window.profitmasstradeproToast({ tone: 'error', title: 'Price unavailable', message: 'A model mark price is required before this option can be closed.' });
                    }

                    return;
                }

                $('closeOptionPositionId').value = position.id;
                $('closeOptionMark').value = mark.toFixed(2);
                $('closeOptionForm').submit();
            });

            $('optionForm').addEventListener('submit', (event) => {
                if (! kycVerified) {
                    event.preventDefault();
                    window.location.href = kycUrl;
                    return;
                }

                if (!state.selected) {
                    event.preventDefault();
                    return;
                }

                const cost = state.selected.mid * MULTIPLIER * state.qty;
                const fee = Math.max(0.65 * state.qty, cost * 0.0006);
                const total = cost + fee;

                if (total > available + 0.00001) {
                    event.preventDefault();

                    const note = `This option order requires ${money(total)} including fees. Your available balance is ${money(available)}.`;

                    if (typeof window.profitmasstradeproToast === 'function') {
                        window.profitmasstradeproToast({ tone: 'error', title: 'Insufficient funds', message: note });
                    }

                    return;
                }

                $('optQty').value = String(state.qty);
            });

            refresh();
            updateMarketStatus();
            setInterval(updateMarketStatus, 60000);

            if (window.lucide) window.lucide.createIcons();
        });
    </script>
@endpush
