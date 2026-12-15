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
                    <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-[#8a948b]">Active investments</p>
                    <p class="mt-2 text-[26px] font-semibold tracking-tight text-[#1f2b23]">${{ number_format($stats['investments_active_total'], 2) }}</p>
                    <p class="mt-1 text-[11px] text-[#8a948b]">{{ number_format($stats['investments_active']) }} active / {{ number_format($stats['investments_pending']) }} pending</p>
                </div>
                <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-[#256A46]/[0.08] text-[#256A46]"><i data-lucide="pie-chart" class="h-4 w-4"></i></span>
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
    </div>

    <div class="mt-5 admin-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
            <div>
                <h2 class="text-[13px] font-semibold text-[#25312a]">Active investments</h2>
                <p class="mt-0.5 text-[10px] text-[#8a948b]">Latest member investment plans currently active.</p>
            </div>
            <a href="{{ route('admin.users') }}" class="text-[10px] font-semibold text-[#256A46] hover:underline">View members</a>
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Started</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($activeInvestments as $investment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.user', $investment->user_id) }}" class="font-semibold text-[#256A46] hover:underline">{{ $investment->user?->name ?? 'Deleted user' }}</a>
                                <p class="mt-0.5 text-[11px] text-[#95a097]">{{ $investment->user?->email }}</p>
                            </td>
                            <td class="text-[12px] font-medium">{{ $investment->plan_name }}</td>
                            <td class="font-mono text-[12px] font-semibold text-[#2c382f]">${{ number_format((float) $investment->amount, 2) }}</td>
                            <td>@include('admin.partials.status-badge', ['status' => $investment->status])</td>
                            <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $investment->created_at->format('M j, Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-10 text-center text-[12px] text-[#95a097]">No active investments yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection
