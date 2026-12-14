@extends('layouts.dashboard')

@section('title', 'Deposit - Profit Mass Trade Pro')
@section('breadcrumb', 'Deposit Funds')

@php
    $methods = [
        [
            'id' => 'btc',
            'symbol' => 'BTC',
            'name' => 'Bitcoin (BTC)',
            'logo' => asset('images/crypto/btc.png'),
        ],
        [
            'id' => 'usdt',
            'symbol' => 'USDT',
            'name' => 'USDT (TRC20)',
            'logo' => asset('images/crypto/usdt-tron.jfif'),
        ],
        [
            'id' => 'usdt_erc20',
            'symbol' => 'USDT',
            'name' => 'USDT (ERC20)',
            'logo' => asset('images/crypto/eth.png'),
        ],
        [
            'id' => 'eth',
            'symbol' => 'ETH',
            'name' => 'Ethereum (ETH)',
            'logo' => asset('images/crypto/eth.png'),
        ],
        [
            'id' => 'xrpl',
            'symbol' => 'XRP',
            'name' => 'XRPL (XRP)',
            'logo' => null,
        ],
        [
            'id' => 'sol',
            'symbol' => 'SOL',
            'name' => 'Solana (SOL)',
            'logo' => asset('images/crypto/solana.jfif'),
        ],
    ];
@endphp

@section('content')
    <div class="flex flex-col gap-5 md:flex-row md:items-start">
        <section class="min-w-0 rounded-2xl border border-gray-200 bg-white p-5 shadow-sm sm:p-7 md:flex-1">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.18em] text-gray-500">Deposit</p>
                <p class="mt-1 text-xs text-gray-500">Enter any amount and choose a payment method to continue.</p>
            </div>

            <form method="GET" action="{{ route('deposit.payment') }}" class="mt-6 space-y-6">
                <div>
                    <label for="amount" class="mb-2 block text-sm font-bold text-gray-900">Enter Amount</label>
                    <div class="relative">
                        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-sm font-bold text-gray-400">$</span>
                        <input id="amount" name="amount" type="number" min="{{ $minimum ?? 500 }}" max="100000" step="0.01" value="{{ old('amount', $amount ?? '') }}" placeholder="Enter Amount" required
                            class="w-full rounded-lg border border-gray-300 bg-white py-3 pl-8 pr-4 text-sm text-gray-900 placeholder-gray-400 focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/30">
                    </div>
                    @if (! empty($plan))
                        <p class="mt-2 inline-flex items-center gap-1.5 rounded-full bg-[#256A46]/5 px-2.5 py-1 text-xs font-semibold text-[#256A46]">
                            <i data-lucide="pie-chart" class="h-3.5 w-3.5"></i> Selected plan: {{ $plan['name'] }}
                        </p>
                    @endif
                    <p class="mt-2 text-xs text-gray-500">Minimum deposit is ${{ number_format($minimum ?? 500) }} &middot; Maximum $100,000.</p>
                </div>

                <div>
                    <h3 class="text-sm font-bold text-gray-900">Choose payment method from the list below</h3>

                    <div class="mt-3 grid gap-3 sm:grid-cols-2" data-method-group>
                        @foreach ($methods as $method)
                            <label class="block cursor-pointer">
                                <input type="radio" name="method" value="{{ $method['id'] }}" class="peer sr-only" required {{ $loop->first ? 'checked' : '' }}>

                                <div data-method-card class="flex items-center justify-between gap-3 rounded-xl border border-gray-200 bg-white px-4 py-3 transition hover:border-gray-300 peer-checked:border-[#256A46] peer-checked:bg-[#256A46]/5 peer-checked:ring-1 peer-checked:ring-[#256A46]/40">
                                    <span class="flex min-w-0 items-center gap-3">
                                        <span class="flex h-7 w-7 shrink-0 items-center justify-center overflow-hidden rounded-full bg-gray-50">
                                            @if ($method['logo'])
                                                <img src="{{ $method['logo'] }}" alt="{{ $method['symbol'] }}" class="h-7 w-7 rounded-full object-contain">
                                            @else
                                                <span class="text-[9px] font-bold text-blue-600">{{ $method['symbol'] }}</span>
                                            @endif
                                        </span>
                                        <span class="min-w-0">
                                            <span class="block text-sm font-bold text-gray-900">{{ $method['symbol'] }}</span>
                                            <span class="block truncate text-[11px] text-gray-500">{{ $method['name'] }}</span>
                                        </span>
                                    </span>

                                    <span data-method-indicator class="flex h-5 w-5 shrink-0 items-center justify-center rounded-full border border-gray-300 bg-transparent transition">
                                        <span data-method-dot class="h-2.5 w-2.5 rounded-full bg-[#256A46]" style="opacity: 0; transition: opacity 150ms ease;"></span>
                                    </span>
                                </div>
                            </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="w-full rounded-lg bg-[#256A46] px-5 py-3.5 text-sm font-bold text-white transition hover:bg-[#1d5738]">
                    Proceed to Payment
                </button>
            </form>
        </section>

        <aside class="w-full space-y-4 md:w-80 md:shrink-0">
            <div class="rounded-2xl border border-gray-200 bg-white p-5 shadow-sm">
                <div class="rounded-xl border border-[#256A46] bg-[#256A46]/5 p-4">
                    <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-gray-500">Total Deposit</p>
                    <p id="totalDeposit" class="mt-2 text-2xl font-bold text-gray-900">$0.00</p>
                </div>
            </div>

            <div class="rounded-2xl border border-gray-200 bg-white px-5 py-4 shadow-sm">
                <a href="{{ route('transactions.deposits') }}" class="flex items-center justify-between text-sm font-semibold text-gray-700 transition hover:text-[#256A46]">
                    View deposit history
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 12h14M13 6l6 6-6 6"></path></svg>
                </a>
            </div>
        </aside>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const amountInput = document.getElementById('amount');
            const totalDeposit = document.getElementById('totalDeposit');

            const formatTotal = function () {
                const value = parseFloat(amountInput.value || 0);
                totalDeposit.textContent = '$' + (value > 0 ? value : 0).toLocaleString(undefined, {
                    minimumFractionDigits: 2,
                    maximumFractionDigits: 2,
                });
            };

            amountInput.addEventListener('input', formatTotal);
            formatTotal();

            const methodInputs = Array.from(document.querySelectorAll('input[name="method"]'));

            const syncMethods = function () {
                methodInputs.forEach(function (input) {
                    const card = input.nextElementSibling;

                    if (!card) {
                        return;
                    }

                    const indicator = card.querySelector('[data-method-indicator]');
                    const dot = card.querySelector('[data-method-dot]');

                    if (!indicator || !dot) {
                        return;
                    }

                    if (input.checked) {
                        indicator.style.borderColor = '#256A46';
                        indicator.style.backgroundColor = 'rgba(37, 106, 70, 0.1)';
                        dot.style.opacity = '1';
                    } else {
                        indicator.style.borderColor = '';
                        indicator.style.backgroundColor = '';
                        dot.style.opacity = '0';
                    }
                });
            };

            methodInputs.forEach(function (input) {
                input.addEventListener('change', syncMethods);
            });

            syncMethods();
        });
    </script>
@endpush
