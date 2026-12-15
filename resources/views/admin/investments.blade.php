@extends('layouts.admin')

@section('title', 'Investments')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8a948b]">Plan requests</p>
            <h1 class="mt-1 text-[24px] font-semibold tracking-tight text-[#1f2b23] sm:text-[28px]">Investment plans</h1>
            <p class="mt-1 text-[13px] text-[#7c877f]">Review, approve, or reject member investment plan requests.</p>
        </div>
        @if ($filterUser)
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center gap-2 rounded-xl border border-[#dfe5dc] bg-white px-3.5 py-2.5 text-[11px] font-semibold text-[#415247] shadow-sm">
                    <i data-lucide="filter" class="h-3.5 w-3.5 text-[#8a948b]"></i>
                    Filtered: {{ $filterUser->name }}
                </span>
                <a href="{{ route('admin.investments') }}" class="rounded-xl border border-[#dfe5dc] bg-white px-3 py-2.5 text-[11px] font-semibold text-[#7c877f] transition hover:text-[#256A46]">Clear</a>
            </div>
        @endif
    </div>

    <div class="admin-card overflow-hidden">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#edf0eb] px-5 py-4">
            <div class="flex items-center gap-2">
                <p class="text-[12px] font-semibold text-[#2c382f]">{{ number_format($investments->total()) }} request{{ $investments->total() === 1 ? '' : 's' }}</p>
                <span class="admin-badge bg-amber-50 text-amber-700">{{ number_format($pending) }} pending</span>
            </div>
            <p class="font-mono text-[13px] font-semibold text-emerald-600">${{ number_format($activeTotal, 2) }} active</p>
        </div>

        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Plan</th>
                        <th>Amount</th>
                        <th>Status</th>
                        <th>Time</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($investments as $investment)
                        <tr>
                            <td>
                                <a href="{{ route('admin.user', $investment->user_id) }}" class="font-semibold text-[#256A46] hover:underline">{{ $investment->user?->name ?? 'Deleted user' }}</a>
                                <p class="mt-0.5 text-[11px] text-[#95a097]">{{ $investment->user?->email }}</p>
                            </td>
                            <td class="text-[12px] font-medium">{{ $investment->plan_name }}</td>
                            <td class="font-mono text-[12px] font-semibold text-[#2c382f]">${{ number_format((float) $investment->amount, 2) }}</td>
                            <td>@include('admin.partials.status-badge', ['status' => $investment->status])</td>
                            <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $investment->created_at->format('M j, Y H:i') }}</td>
                            <td>
                                @if ($investment->status === 'Pending')
                                    <div class="flex items-center gap-1.5">
                                        <form action="{{ route('admin.investments.approve', $investment) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="rounded-md bg-[#256A46] px-2.5 py-1 text-[10px] font-semibold text-white transition hover:bg-[#1d5738]">Approve</button>
                                        </form>
                                        <form action="{{ route('admin.investments.reject', $investment) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="rounded-md border border-red-200 bg-red-50 px-2.5 py-1 text-[10px] font-semibold text-red-600 transition hover:bg-red-100">Reject</button>
                                        </form>
                                    </div>
                                @else
                                    <span class="text-[10px] text-[#aab3ac]">No action</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-10 text-center text-[12px] text-[#95a097]">No investment requests yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($investments->hasPages())
            <div class="border-t border-[#edf0eb] px-5 py-4">{{ $investments->links() }}</div>
        @endif
    </div>
@endsection
