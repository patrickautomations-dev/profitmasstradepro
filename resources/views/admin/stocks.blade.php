@extends('layouts.admin')

@section('title', 'Stocks')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8a948b]">Stock desk</p>
            <h1 class="mt-1 text-[24px] font-semibold tracking-tight text-[#1f2b23] sm:text-[28px]">Stock trading</h1>
            <p class="mt-1 text-[13px] text-[#7c877f]">Every stock order, open position and realized result across the platform.</p>
        </div>
        @if ($filterUser)
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-xl border border-[#dfe5dc] bg-white px-3.5 py-2.5 text-[11px] font-semibold text-[#415247] shadow-sm">
                    <i data-lucide="filter" class="h-3.5 w-3.5 text-[#8a948b]"></i>
                    Filtered: {{ $filterUser->name }}
                </span>
                <a href="{{ route('admin.stocks') }}" class="rounded-xl border border-[#dfe5dc] bg-white px-3 py-2.5 text-[11px] font-semibold text-[#7c877f] transition hover:text-[#256A46]">Clear</a>
            </div>
        @endif
    </div>

    <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-4">
        <div class="admin-card p-5">
            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Stock orders</p>
            <p class="mt-2 text-[26px] font-semibold tracking-tight text-[#1f2b23]">{{ number_format($totals['orders']) }}</p>
            <p class="mt-1 text-[11px] text-[#8a948b]">Filled buy and sell orders</p>
        </div>
        <div class="admin-card p-5">
            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Traded volume</p>
            <p class="mt-2 text-[26px] font-semibold tracking-tight text-[#1f2b23]">${{ number_format($totals['volume'], 2) }}</p>
            <p class="mt-1 text-[11px] text-[#8a948b]">Notional value across orders</p>
        </div>
        <div class="admin-card p-5">
            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Fees collected</p>
            <p class="mt-2 text-[26px] font-semibold tracking-tight text-[#1f2b23]">${{ number_format($totals['fees'], 2) }}</p>
            <p class="mt-1 text-[11px] text-[#8a948b]">Stock trading fees</p>
        </div>
        <div class="admin-card p-5">
            <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Realized P&amp;L</p>
            <p class="mt-2 text-[26px] font-semibold tracking-tight {{ $totals['realized'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                {{ $totals['realized'] >= 0 ? '+' : '-' }}${{ number_format(abs($totals['realized']), 2) }}
            </p>
            <p class="mt-1 text-[11px] text-[#8a948b]">{{ number_format($totals['open_positions']) }} open position{{ $totals['open_positions'] === 1 ? '' : 's' }}</p>
        </div>
    </div>

    <div class="mt-5 admin-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
            <div>
                <h2 class="text-[13px] font-semibold text-[#25312a]">Open stock positions</h2>
                <p class="mt-0.5 text-[10px] text-[#8a948b]">Live holdings awaiting a close order.</p>
            </div>
            <span class="admin-badge bg-emerald-50 text-emerald-700">{{ number_format($positions->count()) }} open</span>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Stock</th>
                        <th>Position</th>
                        <th>Quantity</th>
                        <th>Entry price</th>
                        <th>Cost basis</th>
                        <th>Fee</th>
                        <th>Opened</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($positions as $position)
                        <tr>
                            <td>
                                <a href="{{ route('admin.user', $position->user_id) }}" class="font-semibold text-[#256A46] hover:underline">{{ $position->user?->name ?? 'Deleted user' }}</a>
                                <p class="mt-0.5 text-[11px] text-[#95a097]">{{ $position->user?->email }}</p>
                            </td>
                            <td class="font-semibold text-[#2c382f]">{{ $position->symbol }}</td>
                            <td class="font-mono text-[11px] text-[#68746b]">{{ $position->position_id }}</td>
                            <td class="font-mono text-[12px]">{{ rtrim(rtrim(number_format((float) $position->quantity, 8, '.', ''), '0'), '.') }}</td>
                            <td class="font-mono text-[12px]">${{ number_format((float) $position->entry_price, 2) }}</td>
                            <td class="font-mono text-[12px]">${{ number_format((float) $position->quantity * (float) $position->entry_price, 2) }}</td>
                            <td class="font-mono text-[12px]">${{ number_format((float) $position->fee, 2) }}</td>
                            <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $position->opened_at?->format('M j, Y H:i') ?? '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-10 text-center text-[12px] text-[#95a097]">No open stock positions.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-5 admin-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
            <div>
                <h2 class="text-[13px] font-semibold text-[#25312a]">Stock order history</h2>
                <p class="mt-0.5 text-[10px] text-[#8a948b]">{{ number_format($orders->total()) }} stock order{{ $orders->total() === 1 ? '' : 's' }} recorded.</p>
            </div>
            <span class="admin-badge bg-sky-50 text-sky-700">Settlement ledger</span>
        </div>
        @include('admin.partials.stock-table', ['orders' => $orders])
        @if ($orders->hasPages())
            <div class="border-t border-[#edf0eb] px-5 py-4">{{ $orders->links() }}</div>
        @endif
    </div>
@endsection
