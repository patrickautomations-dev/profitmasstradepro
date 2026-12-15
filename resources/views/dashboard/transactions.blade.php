@extends('layouts.dashboard')

@php
    $tabs = [
        'deposits' => ['label' => 'Deposits', 'route' => route('transactions.deposits')],
        'withdrawals' => ['label' => 'Withdrawals', 'route' => route('transactions.withdrawals')],
        'investments' => ['label' => 'Investments', 'route' => route('transactions.investments')],
        'earnings' => ['label' => 'Earnings', 'route' => route('transactions.earnings')],
    ];

    $rows = match ($tab) {
        'withdrawals' => $withdrawals,
        'investments' => $investments,
        'earnings' => $earnings,
        default => $deposits,
    };
@endphp

@section('title', ucfirst($tab) . ' History - Profit Mass Trade Pro')
@section('breadcrumb', 'Transaction History')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-xl font-semibold text-gray-900">Transaction History</h1>
                <p class="mt-1 text-sm text-gray-500">Track deposits, withdrawals, investments, and earnings in one place</p>
            </div>
            <a href="{{ route('deposit.show') }}" class="inline-flex w-fit items-center gap-2 rounded-lg bg-[#256A46] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                <i data-lucide="plus" class="h-4 w-4"></i> New deposit
            </a>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            <div class="flex gap-1 overflow-x-auto border-b border-gray-200 px-4">
                @foreach ($tabs as $key => $item)
                    <a href="{{ $item['route'] }}"
                        class="whitespace-nowrap border-b-2 px-4 py-3 text-sm font-semibold transition {{ $tab === $key ? 'border-[#256A46] text-[#256A46]' : 'border-transparent text-gray-500 hover:text-gray-800' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            @if (count($rows))
                <div class="overflow-x-auto">
                    <table class="min-w-full text-left text-sm">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th class="px-5 py-3 font-semibold">Date</th>
                                @if ($tab === 'deposits')
                                    <th class="px-5 py-3 font-semibold">Method</th>
                                @elseif ($tab === 'withdrawals')
                                    <th class="px-5 py-3 font-semibold">Method</th>
                                    <th class="px-5 py-3 font-semibold">Wallet</th>
                                    <th class="px-5 py-3 font-semibold">Network</th>
                                @elseif ($tab === 'investments')
                                    <th class="px-5 py-3 font-semibold">Plan</th>
                                @else
                                    <th class="px-5 py-3 font-semibold">Source</th>
                                @endif
                                <th class="px-5 py-3 font-semibold">Amount</th>
                                <th class="px-5 py-3 font-semibold">{{ $tab === 'earnings' ? 'Result' : 'Status' }}</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach ($rows as $row)
                                <tr class="transition hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-5 py-4 text-gray-600">{{ $row['date'] ?? '-' }}</td>
                                    @if ($tab === 'deposits')
                                        <td class="px-5 py-4 font-medium text-gray-900">{{ $row['method'] ?? '-' }}</td>
                                    @elseif ($tab === 'withdrawals')
                                        <td class="px-5 py-4 font-medium text-gray-900">{{ $row['method'] ?? '-' }}</td>
                                        <td class="max-w-[220px] truncate px-5 py-4 font-mono text-xs text-gray-600">{{ $row['wallet'] ?? '-' }}</td>
                                        <td class="px-5 py-4 text-gray-600">{{ $row['network'] ?? '-' }}</td>
                                    @elseif ($tab === 'investments')
                                        <td class="px-5 py-4 font-medium text-gray-900">{{ $row['plan'] ?? '-' }}</td>
                                    @else
                                        <td class="px-5 py-4 font-medium text-gray-900">{{ $row['source'] ?? '-' }}</td>
                                    @endif
                                    @php
                                        $earningReversal = ($row['status'] ?? null) === 'Profit reversal';
                                    @endphp
                                    <td class="whitespace-nowrap px-5 py-4 font-semibold {{ $tab === 'earnings' && ! $earningReversal && (float) ($row['amount'] ?? 0) < 0 ? 'text-red-600' : ($tab === 'earnings' && (float) ($row['amount'] ?? 0) > 0 ? 'text-emerald-600' : 'text-gray-900') }}">
                                        @if ($tab === 'earnings')
                                            {{ (float) ($row['amount'] ?? 0) >= 0 ? '+' : '-' }}${{ number_format(abs((float) ($row['amount'] ?? 0)), 2) }}
                                        @else
                                            ${{ number_format((float) ($row['amount'] ?? 0), 2) }}
                                        @endif
                                    </td>
                                    <td class="whitespace-nowrap px-5 py-4">
                                        @php
                                            $status = $row['status'] ?? 'Processing';
                                            $statusComplete = in_array($status, ['Approved', 'Confirmed', 'Credited', 'Filled', 'Completed', 'Profit', 'Active'], true);
                                            $statusFailed = in_array($status, ['Rejected', 'Failed', 'Cancelled', 'Loss'], true);
                                            $statusNeutral = in_array($status, ['Break-even', 'Profit reversal'], true);
                                        @endphp
                                        <span class="rounded-full px-2.5 py-1 text-xs font-semibold {{ $statusComplete ? 'bg-emerald-50 text-emerald-700' : ($statusFailed ? 'bg-red-50 text-red-600' : ($statusNeutral ? 'bg-gray-100 text-gray-600' : 'bg-amber-50 text-amber-700')) }}">{{ $status }}</span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-full bg-[#256A46]/10 text-[#256A46]">
                        <i data-lucide="inbox" class="h-6 w-6"></i>
                    </span>
                    <h2 class="mt-4 text-base font-semibold text-gray-900">No {{ strtolower($tabs[$tab]['label']) }} yet</h2>
                    <p class="mt-1 max-w-sm text-sm text-gray-500">Your {{ strtolower($tabs[$tab]['label']) }} will appear here as soon as there is activity on your account.</p>
                    <a href="{{ route('deposit.show') }}" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#256A46] px-4 py-2 text-sm font-semibold text-white transition hover:bg-[#1d5738]">
                        <i data-lucide="plus" class="h-4 w-4"></i> Make a deposit
                    </a>
                </div>
            @endif
        </div>
    </div>
@endsection
