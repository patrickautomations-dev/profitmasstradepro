@extends('layouts.admin')

@section('title', 'Trades')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8a948b]">Trading audit</p>
            <h1 class="mt-1 text-[24px] font-semibold tracking-tight text-[#1f2b23] sm:text-[28px]">All trades</h1>
            <p class="mt-1 text-[13px] text-[#7c877f]">Every opened and closed crypto or spot position across the platform.</p>
        </div>
        @if ($filterUser)
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-xl border border-[#dfe5dc] bg-white px-3.5 py-2.5 text-[11px] font-semibold text-[#415247] shadow-sm">
                    <i data-lucide="filter" class="h-3.5 w-3.5 text-[#8a948b]"></i>
                    Filtered: {{ $filterUser->name }}
                </span>
                <a href="{{ route('admin.trades') }}" class="rounded-xl border border-[#dfe5dc] bg-white px-3 py-2.5 text-[11px] font-semibold text-[#7c877f] transition hover:text-[#256A46]">Clear</a>
            </div>
        @endif
    </div>

    <div class="admin-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
            <p class="text-[12px] font-semibold text-[#2c382f]">{{ number_format($trades->total()) }} trade record{{ $trades->total() === 1 ? '' : 's' }}</p>
            <span class="admin-badge bg-sky-50 text-sky-700">Real-time ledger</span>
        </div>
        @include('admin.partials.trade-table', ['trades' => $trades])
        @if ($trades->hasPages())
            <div class="border-t border-[#edf0eb] px-5 py-4">{{ $trades->links() }}</div>
        @endif
    </div>
@endsection
