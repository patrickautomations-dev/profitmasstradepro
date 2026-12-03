@extends('layouts.dashboard')

@section('title', 'Withdraw - Profit Mass Trade Pro')
@section('breadcrumb', 'Withdraw Funds')

@php
    $kycVerified = (bool) ($kycVerified ?? (session('profitmasstradepro_kyc.status') === 'verified'));
@endphp

@section('content')
    @include('partials.kyc-trade-notice')

    <div class="grid gap-6 lg:grid-cols-[minmax(0,1.55fr)_minmax(0,1fr)]">
        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="mb-6">
                <h1 class="text-xl font-semibold text-gray-900">Withdraw Funds</h1>
                <p class="mt-1 text-sm text-gray-500">Send your available balance to your wallet or bank account</p>
            </div>

            <div class="mb-5 flex items-center justify-between gap-4 rounded-xl border border-[#256A46]/15 bg-[#256A46]/5 p-4">
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Available balance</p>
                    <p class="mt-1 text-2xl font-bold text-gray-900">${{ number_format((float) $available, 2) }}</p>
                </div>
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-[#256A46]/10 text-[#256A46]">
                    <i data-lucide="wallet" class="h-5 w-5"></i>
                </span>
            </div>

            <form action="{{ route('withdraw.store') }}" method="POST" id="withdrawForm">
                @csrf

                <div class="grid gap-5 sm:grid-cols-2">
                    <div class="sm:col-span-2">
                        <label for="method" class="mb-1.5 block text-sm font-medium text-gray-900">Withdrawal method</label>
                        <select id="method" name="method" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                            <option value="Bitcoin" @selected(old('method') === 'Bitcoin')>Bitcoin (BTC)</option>
                            <option value="Ethereum" @selected(old('method') === 'Ethereum')>Ethereum (ETH)</option>
                            <option value="USDT" @selected(old('method') === 'USDT')>Tether (USDT)</option>
                            <option value="Solana" @selected(old('method') === 'Solana')>Solana (SOL)</option>
                            <option value="Bank Transfer" @selected(old('method') === 'Bank Transfer')>Bank Transfer</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="wallet_address" id="walletLabel" class="mb-1.5 block text-sm font-medium text-gray-900">Wallet address</label>
                        <input id="wallet_address" name="wallet_address" type="text" value="{{ old('wallet_address') }}" required maxlength="255" placeholder="Enter your wallet address"
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        <p id="walletHelp" class="mt-1.5 text-xs text-gray-500">Double-check the address. Crypto withdrawals cannot be reversed.</p>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="network" class="mb-1.5 block text-sm font-medium text-gray-900">Network / destination</label>
                        <select id="network" name="network" required
                            class="w-full rounded-lg border border-gray-300 px-4 py-2.5 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                            <option value="Bitcoin" @selected(old('network') === 'Bitcoin')>Bitcoin</option>
                            <option value="ERC-20" @selected(old('network') === 'ERC-20')>Ethereum (ERC-20)</option>
                            <option value="TRC-20" @selected(old('network') === 'TRC-20')>TRON (TRC-20)</option>
                            <option value="Solana" @selected(old('network') === 'Solana')>Solana</option>
                            <option value="Bank Transfer" @selected(old('network') === 'Bank Transfer')>Bank Transfer</option>
                        </select>
                    </div>

                    <div class="sm:col-span-2">
                        <label for="amount" class="mb-1.5 block text-sm font-medium text-gray-900">Amount (USD)</label>
                        <div class="relative">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-sm font-semibold text-gray-500">$</span>
                            <input id="amount" name="amount" type="number" min="1000" max="500000" step="0.01" value="{{ old('amount') }}" required placeholder="1,000.00"
                                class="w-full rounded-lg border border-gray-300 py-2.5 pl-8 pr-4 text-sm focus:border-[#256A46] focus:outline-none focus:ring-2 focus:ring-[#256A46]/20">
                        </div>
                        <p class="mt-2 text-xs text-gray-500">Minimum $1,000 &middot; Maximum $500,000 per request</p>
                    </div>
                </div>

                <div class="mt-6 rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Requested amount</span>
                        <span id="requestedAmount" class="font-semibold text-gray-900">$0.00</span>
                    </div>
                    <div class="mt-2 flex items-center justify-between gap-3">
                        <span class="text-gray-500">Processing fee</span>
                        <span class="font-semibold text-gray-900">$0.00</span>
                    </div>
                    <div class="mt-3 flex items-center justify-between gap-3 border-t border-gray-200 pt-3">
                        <span class="font-medium text-gray-900">You receive</span>
                        <span id="receiveAmount" class="font-bold text-[#256A46]">$0.00</span>
                    </div>
                </div>

                <button type="submit" @disabled(! $kycVerified) class="mt-6 w-full rounded-lg bg-[#256A46] px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738] disabled:cursor-not-allowed disabled:opacity-50">
                    Submit Withdrawal Request
                </button>
                <p class="mt-3 text-center text-xs text-gray-500">&#128274; Withdrawals are reviewed and processed within 24 hours.</p>
            </form>
        </div>

        <div class="space-y-6">
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Withdrawal Summary</h2>
                <div class="mt-4 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Method</span>
                        <span id="summaryMethod" class="font-semibold text-gray-900">Bitcoin (BTC)</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Network</span>
                        <span id="summaryNetwork" class="font-semibold text-gray-900">Bitcoin</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Status</span>
                        <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-semibold text-amber-700">Pending review</span>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
                <h2 class="text-lg font-semibold text-gray-900">Before you withdraw</h2>
                <ul class="mt-3 space-y-3 text-sm text-gray-600">
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>Confirm your wallet address and network carefully.</span></li>
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>Withdrawals require a completed KYC verification.</span></li>
                    <li class="flex gap-2.5"><span class="mt-0.5 text-[#256A46]">&#10003;</span><span>Processing usually completes within 24 business hours.</span></li>
                </ul>
                <a href="{{ route('kyc.status') }}" class="mt-4 inline-flex text-sm font-semibold text-[#256A46] hover:underline">View KYC status &rarr;</a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const method = document.getElementById('method');
            const network = document.getElementById('network');
            const walletLabel = document.getElementById('walletLabel');
            const walletAddress = document.getElementById('wallet_address');
            const walletHelp = document.getElementById('walletHelp');
            const amount = document.getElementById('amount');
            const requestedAmount = document.getElementById('requestedAmount');
            const receiveAmount = document.getElementById('receiveAmount');
            const summaryMethod = document.getElementById('summaryMethod');
            const summaryNetwork = document.getElementById('summaryNetwork');
            const available = {{ (float) $available }};
            const withdrawForm = document.getElementById('withdrawForm');

            const methodLabels = {
                Bitcoin: 'Bitcoin (BTC)',
                Ethereum: 'Ethereum (ETH)',
                USDT: 'Tether (USDT)',
                Solana: 'Solana (SOL)',
                'Bank Transfer': 'Bank Transfer',
            };

            const defaultNetworks = {
                Bitcoin: 'Bitcoin',
                Ethereum: 'ERC-20',
                USDT: 'TRC-20',
                Solana: 'Solana',
                'Bank Transfer': 'Bank Transfer',
            };

            const syncMethod = function () {
                const value = method.value;
                summaryMethod.textContent = methodLabels[value] || value;

                if (value === 'Bank Transfer') {
                    walletLabel.textContent = 'Bank account / IBAN';
                    walletAddress.placeholder = 'Enter your IBAN or account number';
                    walletHelp.textContent = 'The account name must match your verified Profit Mass Trade Pro identity.';
                } else {
                    walletLabel.textContent = 'Wallet address';
                    walletAddress.placeholder = 'Enter your wallet address';
                    walletHelp.textContent = 'Double-check the address. Crypto withdrawals cannot be reversed.';
                }

                network.value = defaultNetworks[value] || network.value;
                summaryNetwork.textContent = network.value;
            };

            const syncAmounts = function () {
                const value = parseFloat(amount.value || 0);
                const formatted = '$' + value.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 });
                requestedAmount.textContent = formatted;
                receiveAmount.textContent = formatted;
            };

            method.addEventListener('change', syncMethod);
            network.addEventListener('change', function () {
                summaryNetwork.textContent = network.value;
            });
            amount.addEventListener('input', syncAmounts);

            withdrawForm.addEventListener('submit', function (event) {
                const value = parseFloat(amount.value) || 0;

                if (value > available + 0.00001) {
                    event.preventDefault();

                    if (typeof window.profitmasstradeproToast === 'function') {
                        window.profitmasstradeproToast({
                            tone: 'error',
                            title: 'Insufficient funds',
                            message: 'Your available balance is $' + available.toLocaleString(undefined, { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + '. Reduce the withdrawal amount or deposit more funds.',
                        });
                    }
                }
            });

            syncMethod();
            syncAmounts();
        });
    </script>
@endpush
