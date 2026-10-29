@php($showUser = $showUser ?? true)
<div class="overflow-x-auto">
    <table class="admin-table">
        <thead>
            <tr>
                @if ($showUser)
                    <th>User</th>
                @endif
                <th>Method</th>
                <th>Destination</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Time</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($withdrawals as $withdrawal)
                <tr>
                    @if ($showUser)
                        <td>
                            <a href="{{ route('admin.user', $withdrawal->user_id) }}" class="font-semibold text-[#256A46] hover:underline">{{ $withdrawal->user?->name ?? 'Deleted user' }}</a>
                            <p class="mt-0.5 text-[11px] text-[#95a097]">{{ $withdrawal->user?->email }}</p>
                        </td>
                    @endif
                    <td>
                        <p class="text-[12px] font-medium">{{ $withdrawal->method }}</p>
                        <p class="mt-0.5 text-[10px] uppercase tracking-wide text-[#9aa49c]">{{ $withdrawal->network ?: 'Network not set' }}</p>
                    </td>
                    <td class="max-w-[230px] break-all font-mono text-[11px] text-[#68746b]">{{ $withdrawal->wallet_address }}</td>
                    <td class="font-mono text-[12px] font-semibold text-red-500">-${{ number_format((float) $withdrawal->amount, 2) }}</td>
                    <td>@include('admin.partials.status-badge', ['status' => $withdrawal->status])</td>
                    <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $withdrawal->created_at->format('M j, Y H:i') }}</td>
                    <td>
                        @if ($withdrawal->status === 'Pending')
                            <div class="flex items-center gap-1.5">
                                <form action="{{ route('admin.withdrawals.approve', $withdrawal) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="rounded-md bg-[#256A46] px-2.5 py-1 text-[10px] font-semibold text-white transition hover:bg-[#1d5738]">Approve</button>
                                </form>
                                <form action="{{ route('admin.withdrawals.reject', $withdrawal) }}" method="POST">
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
                    <td colspan="{{ $showUser ? 7 : 6 }}" class="py-10 text-center text-[12px] text-[#95a097]">No withdrawals recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
