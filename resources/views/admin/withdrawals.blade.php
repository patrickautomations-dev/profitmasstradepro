@extends('layouts.admin')

@section('title', 'Withdrawals')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8a948b]">Treasury audit</p>
            <h1 class="mt-1 text-[24px] font-semibold tracking-tight text-[#1f2b23] sm:text-[28px]">All withdrawals</h1>
            <p class="mt-1 text-[13px] text-[#7c877f]">Withdrawal requests reserved from member trading balances.</p>
        </div>
        @if ($filterUser)
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-xl border border-[#dfe5dc] bg-white px-3.5 py-2.5 text-[11px] font-semibold text-[#415247] shadow-sm">
                    <i data-lucide="filter" class="h-3.5 w-3.5 text-[#8a948b]"></i>
                    Filtered: {{ $filterUser->name }}
                </span>
                <a href="{{ route('admin.withdrawals') }}" class="rounded-xl border border-[#dfe5dc] bg-white px-3 py-2.5 text-[11px] font-semibold text-[#7c877f] transition hover:text-[#256A46]">Clear</a>
            </div>
        @endif
    </div>

    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#edf0eb] px-5 py-4">
            <div class="flex items-center gap-2">
                <p class="text-[12px] font-semibold text-[#2c382f]">{{ number_format($withdrawals->total()) }} request{{ $withdrawals->total() === 1 ? '' : 's' }}</p>
                <span class="admin-badge bg-amber-50 text-amber-700">{{ number_format($pending) }} pending</span>
            </div>
            <p class="font-mono text-[13px] font-semibold text-amber-600">${{ number_format($total, 2) }}</p>
        </div>
        @include('admin.partials.withdrawal-table', ['withdrawals' => $withdrawals])
        @if ($withdrawals->hasPages())
            <div class="border-t border-[#edf0eb] px-5 py-4">{{ $withdrawals->links() }}</div>
        @endif
    </div>
@endsection
