@extends('layouts.admin')

@section('title', 'Overview')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8a948b]">Live operations</p>
            <h1 class="mt-1 text-[24px] font-semibold tracking-tight text-[#1f2b23] sm:text-[28px]">Platform overview</h1>
            <p class="mt-1 text-[13px] text-[#7c877f]">Every member action recorded across crypto, stocks, options and treasury.</p>
        </div>
        <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-2 self-start rounded-xl bg-[#256A46] px-4 py-2.5 text-[12px] font-semibold text-white shadow-[0_10px_24px_rgba(37,106,70,0.18)] transition hover:bg-[#1d583a] sm:self-auto">
            <i data-lucide="users" class="h-4 w-4"></i>
            Review all users
        </a>
    </div>

    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="admin-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Members</p>
                    <p class="mt-2 text-[26px] font-semibold tracking-tight text-[#1f2b23]">{{ number_format($stats['users']) }}</p>
                    <p class="mt-1 text-[11px] text-[#8a948b]">{{ number_format($stats['new_users']) }} joined in the last 7 days</p>
                    @if ($stats['suspended'] > 0)
                        <p class="mt-1 text-[10px] font-semibold text-red-500">{{ number_format($stats['suspended']) }} suspended</p>
                    @endif
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#256A46]/[0.08] text-[#256A46]"><i data-lucide="users" class="h-4 w-4"></i></span>
            </div>
        </div>
        <div class="admin-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Deposits approved</p>
                    <p class="mt-2 text-[26px] font-semibold tracking-tight text-[#1f2b23]">${{ number_format($stats['deposits'], 2) }}</p>
                    <p class="mt-1 text-[11px] text-[#8a948b]">{{ number_format($stats['deposits_pending']) }} awaiting review / {{ number_format($stats['deposits_count']) }} total</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600"><i data-lucide="arrow-down-to-line" class="h-4 w-4"></i></span>
            </div>
        </div>
        <div class="admin-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Withdrawals requested</p>
                    <p class="mt-2 text-[26px] font-semibold tracking-tight text-[#1f2b23]">${{ number_format($stats['withdrawals'], 2) }}</p>
                    <p class="mt-1 text-[11px] text-[#8a948b]">{{ number_format($stats['withdrawals_pending']) }} awaiting review</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-amber-50 text-amber-600"><i data-lucide="arrow-up-from-line" class="h-4 w-4"></i></span>
            </div>
        </div>
        <div class="admin-card p-5">
            <div class="flex items-start justify-between">
                <div>
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Trading activity</p>
                    <p class="mt-2 text-[26px] font-semibold tracking-tight text-[#1f2b23]">{{ number_format($stats['trades'] + $stats['stock_orders'] + $stats['option_orders']) }}</p>
                    <p class="mt-1 text-[11px] text-[#8a948b]">{{ number_format($stats['trades']) }} trades / {{ number_format($stats['stock_orders']) }} stocks / {{ number_format($stats['option_orders']) }} options</p>
                    <p class="mt-0.5 text-[10px] text-[#a6afa8]">${{ number_format($stats['stock_volume'], 2) }} stock volume</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#d4af37]/15 text-[#a58217]"><i data-lucide="candlestick-chart" class="h-4 w-4"></i></span>
            </div>
        </div>
    </div>

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-[1.6fr_1fr]">
        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                <div>
                    <h2 class="text-[14px] font-semibold text-[#25312a]">Latest member activity</h2>
                    <p class="mt-0.5 text-[11px] text-[#8a948b]">Newest deposits, withdrawals, crypto trades, stock orders and option fills.</p>
                </div>
                <span class="flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[9px] font-bold uppercase tracking-[0.12em] text-emerald-700">
                    <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                    Live
                </span>
            </div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Member</th>
                            <th>Activity</th>
                            <th>Value</th>
                            <th>Status</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($recent as $item)
                            <tr>
                                <td>
                                    <a href="{{ route('admin.user', $item['user_id']) }}" class="font-semibold text-[#256A46] hover:underline">{{ $item['user'] }}</a>
                                </td>
                                <td>
                                    <div class="flex items-center gap-2">
                                        @php
                                            $typeTone = match ($item['type']) {
                                                'Deposit' => 'bg-emerald-50 text-emerald-700',
                                                'Withdrawal' => 'bg-amber-50 text-amber-700',
                                                'Trade' => 'bg-sky-50 text-sky-700',
                                                'Stock' => 'bg-emerald-50 text-emerald-700',
                                                default => 'bg-violet-50 text-violet-700',
                                            };
                                        @endphp
                                        <span class="admin-badge {{ $typeTone }}">{{ $item['type'] }}</span>
                                        <div class="min-w-0">
                                            <p class="truncate font-medium text-[#2c382f]">{{ $item['title'] }}</p>
                                            <p class="mt-0.5 max-w-[240px] truncate text-[10px] text-[#95a097]">{{ $item['detail'] }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <p class="text-[9px] font-bold uppercase tracking-[0.1em] text-[#9aa49c]">{{ $item['amount_label'] }}</p>
                                    <p class="mt-0.5 font-mono text-[12px] font-semibold {{ $item['amount'] !== null && (float) $item['amount'] < 0 ? 'text-red-500' : (($item['type'] === 'Withdrawal') ? 'text-amber-600' : 'text-[#2c382f]') }}">
                                        @if ($item['amount'] === null)
                                            -
                                        @elseif ($item['type'] === 'Deposit')
                                            +${{ number_format((float) $item['amount'], 2) }}
                                        @elseif ($item['type'] === 'Withdrawal')
                                            -${{ number_format((float) $item['amount'], 2) }}
                                        @elseif ($item['amount_label'] === 'Realized P&L')
                                            {{ (float) $item['amount'] >= 0 ? '+' : '-' }}${{ number_format(abs((float) $item['amount']), 2) }}
                                        @else
                                            ${{ number_format((float) $item['amount'], 2) }}
                                        @endif
                                    </p>
                                </td>
                                <td>@include('admin.partials.status-badge', ['status' => $item['status']])</td>
                                <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $item['at']->diffForHumans() }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-12 text-center text-[12px] text-[#95a097]">No member activity has been recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                <div>
                    <h2 class="text-[14px] font-semibold text-[#25312a]">Newest members</h2>
                    <p class="mt-0.5 text-[11px] text-[#8a948b]">Recently registered accounts.</p>
                </div>
                <a href="{{ route('admin.users') }}" class="text-[11px] font-semibold text-[#256A46] hover:underline">View all</a>
            </div>
            <div class="divide-y divide-[#f0f2ee]">
                @forelse ($newestUsers as $member)
                    <a href="{{ route('admin.user', $member) }}" class="flex items-center gap-3 px-5 py-3.5 transition hover:bg-[#fafcf9]">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#256A46]/[0.08] text-[11px] font-bold text-[#256A46]">
                            {{ strtoupper(substr($member->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-[12px] font-semibold text-[#2c382f]">{{ $member->name }}</p>
                            <p class="truncate text-[10px] text-[#95a097]">{{ $member->email }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-[10px] font-semibold text-[#68746b]">{{ $member->deposits_count + $member->withdrawals_count + $member->trades_count + $member->option_orders_count }} actions</p>
                            <p class="mt-0.5 text-[9px] text-[#a6afa8]">{{ $member->created_at->diffForHumans() }}</p>
                        </div>
                    </a>
                @empty
                    <p class="px-5 py-12 text-center text-[12px] text-[#95a097]">No members registered yet.</p>
                @endforelse
            </div>
            <div class="border-t border-[#edf0eb] bg-[#fafbf9] px-5 py-3.5">
                <p class="flex items-center gap-2 text-[10px] text-[#8a948b]">
                    <i data-lucide="shield-alert" class="h-3.5 w-3.5 text-amber-500"></i>
                    {{ number_format($stats['kyc_pending']) }} KYC submission{{ $stats['kyc_pending'] === 1 ? '' : 's' }} pending review.
                </p>
            </div>
        </section>
    </div>
@endsection
