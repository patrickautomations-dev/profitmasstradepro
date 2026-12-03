@extends('layouts.dashboard')

@section('title', 'Deposit - Profit Mass Trade Pro')
@section('breadcrumb', 'Deposit Funds')

@php
    $coins = [
        [
            'id' => 'BTC',
            'name' => 'Bitcoin (BTC)',
            'network' => 'Bitcoin',
            'rate' => 0.0000149,
            'symbol' => 'BTC',
            'logo' => asset('images/crypto/btc.png'),
            'address' => 'bc1qprofitmasstradeprodemo0wallet0address0preview000000',
        ],
        [
            'id' => 'XRPL',
            'name' => 'XRPL (XRP)',
            'network' => 'XRP Ledger',
            'rate' => 1.6,
            'symbol' => 'XRP',
            'logo' => null,
            'address' => 'rprofitmasstradeproDemoWalletAddressPreview000000',
        ],
        [
            'id' => 'ETH',
            'name' => 'Ethereum (ETH)',
            'network' => 'ERC-20',
            'rate' => 0.000287,
            'symbol' => 'ETH',
            'logo' => asset('images/crypto/eth.png'),
            'address' => '0xprofitmasstradeproDemoWalletAddressPreview0000000000',
        ],
        [
            'id' => 'USDT',
            'name' => 'Tether (USDT - TRC20)',
            'network' => 'TRON (TRC-20)',
            'rate' => 1,
            'symbol' => 'USDT',
            'logo' => asset('images/crypto/usdt-tron.jfif'),
            'address' => 'TprofitmasstradeproDemoWalletAddressPreview00000000',
        ],
        [
            'id' => 'USDT_ERC20',
            'name' => 'Tether (USDT - ERC20)',
            'network' => 'ERC-20',
            'rate' => 1,
            'symbol' => 'USDT',
            'logo' => asset('images/crypto/eth.png'),
            'address' => '0xprofitmasstradeproDemoWalletAddressPreview0000000001',
        ],
        [
            'id' => 'SOL',
            'name' => 'Solana (SOL)',
            'network' => 'Solana',
            'rate' => 0.0055,
            'symbol' => 'SOL',
            'logo' => asset('images/crypto/solana.jfif'),
            'address' => 'profitmasstradeproDemoWalletAddressPreview111111111111',
        ],
    ];
@endphp

@push('styles')
    <style>
        .coin-card {
            border-color: #e5e7eb;
            background: #fff;
        }

        .coin-card.is-selected {
            border-color: #256A46;
            background: rgba(37, 106, 70, 0.05);
            box-shadow: 0 0 0 3px rgba(37, 106, 70, 0.10);
        }
    </style>
@endpush

@section('content')
    <div class="grid gap-6 lg:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-xl font-semibold text-gray-900">Make a Deposit</h1>
                    <p class="mt-1 text-sm text-gray-500">Funds are credited to your available balance instantly in this demo</p>
            </div>

            <form action="{{ route('deposit.store') }}" method="POST" enctype="multipart/form-data" id="depositForm">
                @csrf
                <input type="hidden" name="method" id="depositMethod" value="ETH">

                <label class="mb-2 block text-sm font-medium text-gray-900">Select payment method</label>
                <div class="grid grid-cols-1 gap-3 sm:grid-cols-2" id="coinGrid">
                    @foreach ($coins as $coin)
                        <button type="button"
                            class="coin-card {{ $coin['id'] === 'ETH' ? 'is-selected' : '' }} flex w-full items-center gap-3 rounded-xl border p-3 text-left transition hover:border-[#256A46]/40"
                            data-coin="{{ $coin['id'] }}"
                            data-name="{{ $coin['name'] }}"
                            data-network="{{ $coin['network'] }}"
                            data-rate="{{ $coin['rate'] }}"
                            data-symbol="{{ $coin['symbol'] }}"
                            data-logo="{{ $coin['logo'] }}"
                            data-address="{{ $coin['address'] }}">
                            <span class="flex h-10 w-10 flex-shrink-0 items-center justify-center overflow-hidden rounded-lg bg-gray-50">
                                @if ($coin['logo'])
                                    <img src="{{ $coin['logo'] }}" alt="" class="h-6 w-6 object-contain">
                                @else
                                    <span class="text-[10px] font-bold text-blue-600">XRP</span>
                                @endif
                            </span>
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold text-gray-900">{{ $coin['name'] }}</span>
                                <span class="block truncate text-xs text-gray-500">{{ $coin['network'] }}</span>
                            </span>
                        </button>
                    @endforeach
                </div>

                <div class="mt-6">
                    <label for="depositAmount" class="mb-1.5 block text-sm font-medium text-gray-900">Amount (USD)</label>
                    <input id="depositAmount" name="amount" type="number" min="3,000" max="100000" step="0.01" value="{{ old('amount') }}" required placeholder="e.g. 3,000.00"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                    <p class="mt-2 text-xs text-gray-500">
                        Min $3,000 &middot; Max $100,000 &middot;
                        <span id="minedEq" class="font-semibold text-[#256A46]">&#8776; 0.0000 ETH</span>
                    </p>
                </div>

                <div class="mt-5">
                    <label for="proof" class="mb-1.5 block text-sm font-medium text-gray-900">Upload deposit proof</label>
                    <input id="proof" name="proof" type="file" accept="image/*,.pdf"
                        class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm file:mr-4 file:rounded-md file:border-0 file:bg-[#256A46]/10 file:px-3 file:py-1.5 file:text-sm file:font-semibold file:text-[#256A46] focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                </div>

                <button type="submit" class="mt-6 w-full rounded-lg bg-[#256A46] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                    Submit Deposit Request
                </button>
                <p class="mt-3 text-center text-xs text-gray-500">&#128274; Your deposit request is reviewed within 15 minutes on business days.</p>
            </form>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <div class="mb-5">
                    <h2 class="text-lg font-semibold text-gray-900">Deposit Details</h2>
                    <p class="mt-1 text-sm text-gray-500">Your crypto top-up at a glance</p>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Method</span>
                        <span class="inline-flex items-center gap-2 font-semibold text-gray-900">
                            <img id="sumLogo" src="{{ asset('images/crypto/eth.png') }}" alt="" class="h-6 w-6 object-contain">
                            <span id="sumMethod">Ethereum (ETH)</span>
                        </span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Network</span>
                        <span id="sumNetwork" class="font-semibold text-gray-900">Network: ERC-20</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Est. amount</span>
                        <span id="sumEq" class="font-semibold text-[#256A46]">&#8776; 0.0000 ETH</span>
                    </div>
                </div>

                <button type="button" id="walletBtn" class="mt-5 w-full rounded-lg bg-[#256A46] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                    Get Deposit Wallet Address
                </button>
                <p class="mt-3 text-xs leading-relaxed text-gray-500">&#128274; Wallet addresses are revealed on demand. Click above to view yours securely.</p>
            </div>

            <div class="rounded-xl border border-[#256A46]/15 bg-[#256A46]/5 p-6">
                <p class="font-semibold text-gray-900">&#128161; Pro tip</p>
                <p class="mt-2 text-sm leading-relaxed text-gray-600">Crypto deposits are instantly credited once the network confirms 1-3 blocks (usually under 10 minutes). USDT-TRC20 has the lowest fees and is great for frequent top-ups.</p>
            </div>
        </div>
    </div>

    <div id="walletModal" class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/60 p-4 backdrop-blur-sm">
        <div class="w-full max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-2xl">
            <div class="flex items-start justify-between gap-3">
                <div class="flex items-center gap-3">
                    <span class="flex h-14 w-14 flex-shrink-0 items-center justify-center rounded-2xl bg-[#256A46]/10">
                        <img id="wmLogo" src="{{ asset('images/crypto/eth.png') }}" alt="" class="h-8 w-8 object-contain">
                        <span id="wmGlyph" class="hidden text-2xl">&#9939;</span>
                    </span>
                    <div>
                        <p id="wmTitle" class="text-base font-semibold text-gray-900">Deposit Ethereum</p>
                        <p id="wmNetwork" class="text-xs text-gray-500">Network: ERC-20</p>
                    </div>
                </div>
                <button type="button" id="closeWalletModal" class="rounded-lg p-1.5 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600" aria-label="Close">
                    <i data-lucide="x" class="h-5 w-5"></i>
                </button>
            </div>

            <div class="mt-4 flex items-center gap-2">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span> Secure address
                </span>
                <span class="text-xs text-gray-500">Demo address for preview</span>
            </div>

            <div id="wmAddr" class="mt-3 cursor-pointer break-all rounded-xl border border-dashed border-[#256A46]/30 bg-[#256A46]/5 p-3.5 font-mono text-xs leading-relaxed text-gray-800"></div>

            <div class="mt-4 flex gap-3">
                <button type="button" id="copyWallet" class="flex-1 rounded-lg bg-[#256A46] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">Copy Address</button>
                <button type="button" id="closeWalletModalSecondary" class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 transition hover:bg-gray-50">Close</button>
            </div>
            <p class="mt-3 text-xs leading-relaxed text-gray-500">&#9888; Send funds only on the indicated network. Sending on the wrong network may result in permanent loss.</p>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const amountInput = document.getElementById('depositAmount');
            const methodInput = document.getElementById('depositMethod');
            const minedEq = document.getElementById('minedEq');
            const sumMethod = document.getElementById('sumMethod');
            const sumNetwork = document.getElementById('sumNetwork');
            const sumEq = document.getElementById('sumEq');
            const sumLogo = document.getElementById('sumLogo');
            const coinButtons = Array.from(document.querySelectorAll('[data-coin]'));
            const modal = document.getElementById('walletModal');
            const modalTitle = document.getElementById('wmTitle');
            const modalNetwork = document.getElementById('wmNetwork');
            const modalAddress = document.getElementById('wmAddr');
            const modalLogo = document.getElementById('wmLogo');
            const modalGlyph = document.getElementById('wmGlyph');
            let selected = coinButtons.find(function (button) { return button.dataset.coin === 'ETH'; }) || coinButtons[0];

            const formatEstimate = function () {
                if (!selected) return;

                const amount = parseFloat(amountInput.value || 0);
                const rate = parseFloat(selected.dataset.rate || 0);
                const symbol = selected.dataset.symbol;
                const decimals = symbol === 'USDT' ? 2 : 6;
                const value = amount * rate;
                const text = '≈ ' + value.toLocaleString(undefined, { minimumFractionDigits: 0, maximumFractionDigits: decimals }) + ' ' + symbol;

                minedEq.textContent = amount > 0 ? text : '≈ 0.0000 ' + symbol;
                sumEq.textContent = amount > 0 ? text : '≈ 0.0000 ' + symbol;
            };

            const selectCoin = function (button) {
                selected = button;
                methodInput.value = button.dataset.coin;

                coinButtons.forEach(function (item) {
                    item.classList.toggle('is-selected', item === button);
                });

                sumMethod.textContent = button.dataset.name;
                sumNetwork.textContent = 'Network: ' + button.dataset.network;

                if (button.dataset.logo) {
                    sumLogo.src = button.dataset.logo;
                    sumLogo.classList.remove('hidden');
                } else {
                    sumLogo.classList.add('hidden');
                }

                formatEstimate();
            };

            const openModal = function () {
                if (!selected) return;

                modalTitle.textContent = 'Deposit ' + selected.dataset.name;
                modalNetwork.textContent = 'Network: ' + selected.dataset.network;
                modalAddress.textContent = selected.dataset.address;

                if (selected.dataset.logo) {
                    modalLogo.src = selected.dataset.logo;
                    modalLogo.classList.remove('hidden');
                    modalGlyph.classList.add('hidden');
                } else {
                    modalLogo.classList.add('hidden');
                    modalGlyph.classList.remove('hidden');
                }

                modal.classList.remove('hidden');
                modal.classList.add('flex');
            };

            const closeModal = function () {
                modal.classList.add('hidden');
                modal.classList.remove('flex');
            };

            coinButtons.forEach(function (button) {
                button.addEventListener('click', function () {
                    selectCoin(button);
                });
            });

            amountInput.addEventListener('input', formatEstimate);
            document.getElementById('walletBtn').addEventListener('click', openModal);
            document.getElementById('closeWalletModal').addEventListener('click', closeModal);
            document.getElementById('closeWalletModalSecondary').addEventListener('click', closeModal);

            modal.addEventListener('click', function (event) {
                if (event.target === modal) closeModal();
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') closeModal();
            });

            const copyAddress = function () {
                const text = modalAddress.textContent;

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    navigator.clipboard.writeText(text);
                }
            };

            document.getElementById('copyWallet').addEventListener('click', copyAddress);
            modalAddress.addEventListener('click', copyAddress);

            if (selected) selectCoin(selected);
        });
    </script>
@endpush
