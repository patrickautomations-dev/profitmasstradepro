@extends('layouts.admin')

@section('title', 'Users')

@section('content')
    <div class="mb-6 flex flex-col justify-between gap-4 lg:flex-row lg:items-end">
        <div>
            <p class="text-[10px] font-bold uppercase tracking-[0.18em] text-[#8a948b]">Member directory</p>
            <h1 class="mt-1 text-[24px] font-semibold tracking-tight text-[#1f2b23] sm:text-[28px]">All users</h1>
            <p class="mt-1 text-[13px] text-[#7c877f]">Search members, review KYC status and open a complete activity record.</p>
        </div>
        <form method="GET" action="{{ route('admin.users') }}" class="flex w-full max-w-md items-center gap-2">
            <div class="flex flex-1 items-center gap-2.5 rounded-xl border border-[#dfe5dc] bg-white px-3.5 py-2.5 shadow-sm focus-within:border-[#256A46]/40">
                <i data-lucide="search" class="h-4 w-4 text-[#9aa49c]"></i>
                <input type="search" name="q" value="{{ $search }}" placeholder="Search name, email or phone" class="w-full border-0 bg-transparent p-0 text-[12px] text-[#2c382f] placeholder-[#a6afa8] outline-none focus:ring-0">
            </div>
            <button type="submit" class="rounded-xl bg-[#256A46] px-4 py-2.5 text-[12px] font-semibold text-white transition hover:bg-[#1d583a]">Search</button>
        </form>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
            <p class="text-[12px] font-semibold text-[#2c382f]">{{ number_format($users->total()) }} member{{ $users->total() === 1 ? '' : 's' }}</p>
            @if ($search !== '')
                <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#256A46] hover:underline">
                    <i data-lucide="x" class="h-3.5 w-3.5"></i>
                    Clear search
                </a>
            @endif
        </div>
        <div class="overflow-x-auto">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Member</th>
                        <th>Contact</th>
                        <th>KYC</th>
                        <th>Activity</th>
                        <th>Deposits</th>
                        <th>Withdrawals</th>
                        <th>Joined</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($users as $member)
                        <tr>
                            <td>
                                <div class="flex items-center gap-3">
                                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-[#256A46]/[0.08] text-[11px] font-bold text-[#256A46]">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                                    <div>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <a href="{{ route('admin.user', $member) }}" class="font-semibold text-[#256A46] hover:underline">{{ $member->name }}</a>
                                            @if ($member->suspended_at)
                                                <span class="admin-badge bg-red-50 text-red-600"><span class="h-1.5 w-1.5 rounded-full bg-current"></span> Suspended</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 text-[10px] text-[#95a097]">{{ $member->country ?: 'Country not set' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <p class="text-[12px] text-[#3a423c]">{{ $member->email }}</p>
                                <p class="mt-0.5 text-[10px] text-[#95a097]">{{ $member->phone ?: 'No phone' }}</p>
                            </td>
                            <td>@include('admin.partials.status-badge', ['status' => $member->kyc_status ?: 'not_submitted'])</td>
                            <td>
                                <div class="flex flex-wrap gap-1">
                                    <span class="admin-badge bg-sky-50 text-sky-700">{{ $member->trades_count }} trades</span>
                                    <span class="admin-badge bg-emerald-50 text-emerald-700">{{ $member->stock_orders_count }} stocks</span>
                                    <span class="admin-badge bg-violet-50 text-violet-700">{{ $member->option_orders_count }} options</span>
                                </div>
                            </td>
                            <td class="font-mono text-[12px] font-semibold text-emerald-600">${{ number_format((float) ($member->deposits_total ?? 0), 2) }}</td>
                            <td class="font-mono text-[12px] text-amber-600">${{ number_format((float) ($member->withdrawals_total ?? 0), 2) }}</td>
                            <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $member->created_at->format('M j, Y') }}</td>
                            <td class="text-right">
                                <a href="{{ route('admin.user', $member) }}" class="inline-flex items-center gap-1.5 rounded-lg border border-[#dfe5dc] px-2.5 py-1.5 text-[10px] font-semibold text-[#607065] transition hover:border-[#256A46]/30 hover:text-[#256A46]">
                                    Open
                                    <i data-lucide="arrow-up-right" class="h-3 w-3"></i>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-12 text-center text-[12px] text-[#95a097]">No members match this search.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-[#edf0eb] px-5 py-4">{{ $users->links() }}</div>
        @endif
    </div>
@endsection
