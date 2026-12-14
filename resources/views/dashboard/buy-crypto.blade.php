@extends('layouts.dashboard')

@section('title', 'Buy Crypto - Profit Mass Trade Pro')
@section('breadcrumb', 'Buy Crypto')

@php
    $kycVerified = (bool) ($kycVerified ?? (session('profitmasstradepro_kyc.status') === 'verified'));
    $platforms = [
        [
            'id' => 'moonpay',
            'name' => 'MoonPay',
            'tag' => 'Most popular',
            'description' => 'Buy crypto with a debit card, credit card, or bank transfer in minutes. MoonPay supports 160+ countries and 80+ digital assets.',
            'fee' => '1.0% - 4.5%',
            'limit' => '$20 - $50,000',
            'time' => 'Instant - 30 min',
            'payments' => ['Visa', 'Mastercard', 'Apple Pay', 'Google Pay', 'SEPA'],
            'url' => 'https://www.moonpay.com/buy',
        ],
        [
            'id' => 'transak',
            'name' => 'Transak',
            'tag' => 'Best for Europe',
            'description' => 'A global fiat on-ramp with broad payment coverage, transparent fees, and strong support for European payment methods.',
            'fee' => '0.99% - 3.5%',
            'limit' => '$20 - $75,000',
            'time' => 'Instant - 45 min',
            'payments' => ['Visa', 'Mastercard', 'SEPA', 'SEPA Instant', 'Bank Transfer'],
            'url' => 'https://global.transak.com/',
        ],
        [
            'id' => 'ramp',
            'name' => 'Ramp Network',
            'tag' => 'Lowest fees',
            'description' => 'A developer-friendly on-ramp focused on low fees and fast settlement. Great for users who want to buy with a local bank transfer.',
            'fee' => '0.5% - 2.9%',
            'limit' => '$10 - $40,000',
            'time' => 'Instant - 20 min',
            'payments' => ['Visa', 'Mastercard', 'Apple Pay', 'Bank Transfer'],
            'url' => 'https://ramp.network/buy',
        ],
        [
            'id' => 'banxa',
            'name' => 'Banxa',
            'tag' => 'Global coverage',
            'description' => 'Buy crypto with trusted local payment methods across 100+ countries. Banxa handles compliance and conversion for you.',
            'fee' => '1.5% - 4.0%',
            'limit' => '$50 - $100,000',
            'time' => 'Instant - 60 min',
            'payments' => ['Visa', 'Mastercard', 'SEPA', 'iDEAL', 'Bank Transfer'],
            'url' => 'https://www.banxa.com/',
        ],
    ];
@endphp

@push('styles')
    <style>
        .platform-tab {
            border-color: transparent;
            color: #6b7280;
        }

        .platform-tab:hover {
            color: #256A46;
        }

        .platform-tab.is-active {
            border-color: #256A46;
            color: #256A46;
            background: rgba(37, 106, 70, 0.06);
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6">
        @include('partials.kyc-trade-notice')

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h1 class="text-xl font-semibold text-gray-900">Buy Crypto</h1>
                    <p class="mt-1 max-w-2xl text-sm text-gray-500">Purchase crypto with a card or bank transfer through a trusted third-party partner. Funds are delivered directly to the wallet address you provide.</p>
                </div>
                <span class="inline-flex w-fit items-center gap-2 rounded-full bg-[#256A46]/10 px-3 py-1.5 text-xs font-semibold text-[#256A46]">
                    <span class="h-1.5 w-1.5 rounded-full bg-[#256A46]"></span> Secure partners
                </span>
            </div>

            <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-4">
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center">
                    <img src="{{ asset('images/crypto/btc.png') }}" alt="" class="mx-auto h-8 w-8 object-contain">
                    <p class="mt-2 text-xs font-semibold text-gray-700">Bitcoin</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center">
                    <img src="{{ asset('images/crypto/eth.png') }}" alt="" class="mx-auto h-8 w-8 object-contain">
                    <p class="mt-2 text-xs font-semibold text-gray-700">Ethereum</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center">
                    <img src="{{ asset('images/crypto/usdt-tron.jfif') }}" alt="" class="mx-auto h-8 w-8 object-contain">
                    <p class="mt-2 text-xs font-semibold text-gray-700">Tether</p>
                </div>
                <div class="rounded-lg border border-gray-200 bg-gray-50 p-3 text-center">
                    <img src="{{ asset('images/crypto/solana.jfif') }}" alt="" class="mx-auto h-8 w-8 object-contain">
                    <p class="mt-2 text-xs font-semibold text-gray-700">Solana</p>
                </div>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex gap-1 overflow-x-auto border-b border-gray-200 px-4" id="platformTabs">
                @foreach ($platforms as $platform)
                    <button type="button"
                        class="platform-tab {{ $loop->first ? 'is-active' : '' }} whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold transition"
                        data-platform-tab="{{ $platform['id'] }}">
                        {{ $platform['name'] }}
                    </button>
                @endforeach
            </div>

            @foreach ($platforms as $platform)
                <div class="platform-panel {{ $loop->first ? '' : 'hidden' }} p-6" data-platform-panel="{{ $platform['id'] }}">
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
                        <div>
                            <div class="flex items-center gap-2">
                                <h2 class="text-lg font-semibold text-gray-900">{{ $platform['name'] }}</h2>
                                <span class="rounded-full bg-[#256A46]/10 px-2.5 py-1 text-[11px] font-semibold text-[#256A46]">{{ $platform['tag'] }}</span>
                            </div>
                            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-gray-600">{{ $platform['description'] }}</p>
                        </div>
                        <a href="{{ $platform['url'] }}" target="_blank" rel="noopener noreferrer"
                            class="inline-flex flex-shrink-0 items-center justify-center gap-2 rounded-lg bg-[#256A46] px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                            Buy with {{ $platform['name'] }}
                            <i data-lucide="external-link" class="h-4 w-4"></i>
                        </a>
                    </div>

                    <div class="mt-5 grid gap-3 sm:grid-cols-3">
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Fees</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $platform['fee'] }}</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Limits</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $platform['limit'] }}</p>
                        </div>
                        <div class="rounded-lg border border-gray-200 bg-gray-50 p-4">
                            <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Processing time</p>
                            <p class="mt-1 text-sm font-semibold text-gray-900">{{ $platform['time'] }}</p>
                        </div>
                    </div>

                    <div class="mt-5">
                        <p class="text-sm font-medium text-gray-900">Supported payment methods</p>
                        <div class="mt-2 flex flex-wrap gap-2">
                            @foreach ($platform['payments'] as $payment)
                                <span class="rounded-full border border-gray-200 bg-white px-3 py-1 text-xs font-medium text-gray-600">{{ $payment }}</span>
                            @endforeach
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="grid gap-4 sm:grid-cols-3">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="shield-check" class="h-5 w-5"></i></span>
                <h3 class="mt-3 text-sm font-semibold text-gray-900">Verified partners</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">Every provider is a regulated, KYC-compliant on-ramp used by millions worldwide.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="zap" class="h-5 w-5"></i></span>
                <h3 class="mt-3 text-sm font-semibold text-gray-900">Fast delivery</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">Most card purchases arrive in your wallet within minutes of confirmation.</p>
            </div>
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-[#256A46]/10 text-[#256A46]"><i data-lucide="badge-dollar-sign" class="h-5 w-5"></i></span>
                <h3 class="mt-3 text-sm font-semibold text-gray-900">Transparent pricing</h3>
                <p class="mt-1 text-sm leading-relaxed text-gray-600">See provider fees before you confirm. No hidden Profit Mass Trade Pro markup.</p>
            </div>
        </div>

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm">
            <h2 class="text-lg font-semibold text-gray-900">How it works</h2>
            <div class="mt-5 grid gap-5 sm:grid-cols-3">
                <div class="flex gap-3">
                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-[#256A46] text-xs font-bold text-white">1</span>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Choose a provider</p>
                        <p class="mt-1 text-sm text-gray-600">Compare fees, limits, and payment methods above.</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-[#256A46] text-xs font-bold text-white">2</span>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Complete the purchase</p>
                        <p class="mt-1 text-sm text-gray-600">Enter your wallet address and pay with your preferred method.</p>
                    </div>
                </div>
                <div class="flex gap-3">
                    <span class="flex h-8 w-8 flex-shrink-0 items-center justify-center rounded-full bg-[#256A46] text-xs font-bold text-white">3</span>
                    <div>
                        <p class="text-sm font-semibold text-gray-900">Receive your crypto</p>
                        <p class="mt-1 text-sm text-gray-600">Your assets are delivered directly to your Profit Mass Trade Pro wallet address.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const tabs = Array.from(document.querySelectorAll('[data-platform-tab]'));
            const panels = Array.from(document.querySelectorAll('[data-platform-panel]'));

            tabs.forEach(function (tab) {
                tab.addEventListener('click', function () {
                    const id = tab.dataset.platformTab;

                    tabs.forEach(function (item) {
                        item.classList.toggle('is-active', item === tab);
                    });

                    panels.forEach(function (panel) {
                        panel.classList.toggle('hidden', panel.dataset.platformPanel !== id);
                    });
                });
            });
        });
    </script>
@endpush
