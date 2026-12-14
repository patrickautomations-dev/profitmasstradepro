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

@endsection
