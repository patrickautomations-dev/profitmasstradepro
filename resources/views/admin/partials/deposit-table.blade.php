@php($showUser = $showUser ?? true)
<div class="overflow-x-auto">
    <table class="admin-table">
        <thead>
            <tr>
                @if ($showUser)
                    <th>User</th>
                @endif
                <th>Method</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($deposits as $deposit)
                <tr>
                    @if ($showUser)
                        <td>
                            <a href="{{ route('admin.user', $deposit->user_id) }}" class="font-semibold text-[#256A46] hover:underline">{{ $deposit->user?->name ?? 'Deleted user' }}</a>
                            <p class="mt-0.5 text-[11px] text-[#95a097]">{{ $deposit->user?->email }}</p>
                        </td>
                    @endif
                    <td class="text-[12px] font-medium">{{ $deposit->method }}</td>
                    <td class="font-mono text-[12px] font-semibold text-emerald-600">+${{ number_format((float) $deposit->amount, 2) }}</td>
                    <td>@include('admin.partials.status-badge', ['status' => $deposit->status])</td>
                    <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $deposit->created_at->format('M j, Y H:i') }}</td>
                    <td>
                        @if ($deposit->status === 'Pending')
                            <div class="flex items-center gap-1.5">
                                <form action="{{ route('admin.deposits.approve', $deposit) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="rounded-md bg-[#256A46] px-2.5 py-1 text-[10px] font-semibold text-white transition hover:bg-[#1d5738]">Approve</button>
                                </form>
                                <form action="{{ route('admin.deposits.reject', $deposit) }}" method="POST">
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
                    <td colspan="{{ $showUser ? 6 : 5 }}" class="py-10 text-center text-[12px] text-[#95a097]">No deposits recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
