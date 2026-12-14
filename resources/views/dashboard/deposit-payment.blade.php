@extends('layouts.dashboard')

@section('title', 'Make Payment - Profit Mass Trade Pro')
@section('breadcrumb', 'Make Payment')

@section('content')
    <div class="mb-2 flex flex-col gap-1 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900 sm:text-3xl">Make Payment</h1>
            <p class="mt-1 text-sm text-gray-500">Send the exact amount to the address below and upload your proof of payment.</p>
        </div>
        <a href="{{ route('deposit.show') }}" class="inline-flex w-fit items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-xs font-semibold text-gray-700 transition hover:bg-gray-50">
            <i data-lucide="arrow-left" class="h-4 w-4"></i> Back to deposit
        </a>
    </div>

    <div class="grid gap-6 md:grid-cols-12">
        <div class="md:col-span-4">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
                <p class="text-[11px] font-semibold uppercase tracking-wider text-gray-500">Payment Info</p>
                <p class="mt-1 text-base font-semibold leading-relaxed text-gray-900">
                    You are depositing <strong class="font-black text-[#256A46]">${{ $amountLabel }}</strong> into your account.
                </p>

                <div class="mt-5 space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Date/Time</span>
                        <span class="font-semibold text-[#256A46]">{{ now()->format('D, d M Y') }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Mode</span>
                        <span class="font-semibold text-[#256A46]">{{ $method['mode'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3">
                        <span class="text-gray-500">Amount</span>
                        <span class="font-semibold text-[#256A46]">${{ $amountLabel }}</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="md:col-span-8">
            <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-6">
                <div class="flex justify-center">
                    <span class="inline-flex items-center rounded-full border border-[#256A46]/20 bg-[#256A46]/5 px-4 py-1.5">
                        <span class="rounded-full bg-[#256A46] px-2.5 py-1 text-[11px] font-bold leading-none text-white">Payment method</span>
                    </span>
                </div>

                <h2 class="mt-6 text-sm font-bold text-gray-900">Address:</h2>

                <div class="mt-2">
                    <div class="flex">
                        <input id="reflink" type="text" value="{{ $method['address'] }}" readonly
                            class="h-11 min-w-0 flex-1 rounded-l-lg border border-r-0 border-gray-300 bg-gray-50 px-3 text-sm text-gray-900 focus:outline-none">
                        <button id="copy-wallet-address" type="button" aria-label="Copy Address" title="Copy Address"
                            class="flex h-11 w-11 shrink-0 items-center justify-center rounded-r-lg border border-gray-300 bg-white text-gray-500 transition hover:bg-gray-50 hover:text-[#256A46]">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8"><rect x="9" y="9" width="11" height="11" rx="2"></rect><path d="M5 15H4a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h8a2 2 0 0 1 2 2v1"></path></svg>
                        </button>
                    </div>
                    <p class="mt-1 text-xs text-gray-500"><strong class="font-semibold text-gray-700">Network Type:</strong> {{ $method['network'] }}</p>
                </div>

                <form action="{{ route('deposit.store') }}" method="POST" enctype="multipart/form-data" class="mt-7">
                    @csrf
                    <input type="hidden" name="amount" value="{{ $amount }}">
                    <input type="hidden" name="method" value="{{ $method['id'] }}">

                    <label class="block cursor-pointer">
                        <input id="proof" name="proof" type="file" accept="image/jpeg,image/png,image/webp" class="sr-only" required>
                        <span class="flex h-[50px] w-full items-center justify-center gap-2 rounded-lg border border-gray-300 bg-gray-50 px-5 py-3 text-sm text-gray-700 transition hover:bg-gray-100">
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M12 16V4m0 0L7 9m5-5 5 5M4 16v3a1 1 0 0 0 1 1h14a1 1 0 0 0 1-1v-3"></path></svg>
                            <span id="proof-file-name">Upload Proof of Payment</span>
                        </span>
                    </label>

                    <button type="submit" class="mt-4 w-full rounded-lg bg-[#256A46] px-7 py-3 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                        Submit
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const walletAddress = document.getElementById('reflink');
            const proofInput = document.getElementById('proof');
            const proofFileName = document.getElementById('proof-file-name');

            document.getElementById('copy-wallet-address').addEventListener('click', async function () {
                const address = walletAddress.value.trim();

                if (navigator.clipboard && navigator.clipboard.writeText) {
                    await navigator.clipboard.writeText(address);
                } else {
                    const temporaryInput = document.createElement('textarea');
                    temporaryInput.value = address;
                    temporaryInput.style.position = 'fixed';
                    temporaryInput.style.opacity = '0';
                    document.body.appendChild(temporaryInput);
                    temporaryInput.select();
                    document.execCommand('copy');
                    temporaryInput.remove();
                }

                if (window.profitmasstradeproToast) {
                    window.profitmasstradeproToast({ tone: 'success', message: 'Wallet address copied.' });
                }
            });

            proofInput.addEventListener('change', function () {
                proofFileName.textContent = proofInput.files[0]?.name || 'Upload Proof of Payment';
            });
        });
    </script>
@endpush
