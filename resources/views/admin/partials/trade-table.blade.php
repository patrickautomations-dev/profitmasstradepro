@php($showUser = $showUser ?? true)
<div class="overflow-x-auto">
    <table class="admin-table">
        <thead>
            <tr>
                @if ($showUser)
                    <th>User</th>
                @endif
                <th>Market</th>
                <th>Side</th>
                <th>Action</th>
                <th>Size</th>
                <th>Price</th>
                <th>Leverage</th>
                <th>Margin</th>
                <th>Realized P&amp;L</th>
                <th>Status</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($trades as $trade)
                <tr>
                    @if ($showUser)
                        <td>
                            <a href="{{ route('admin.user', $trade->user_id) }}" class="font-semibold text-[#256A46] hover:underline">{{ $trade->user?->name ?? 'Deleted user' }}</a>
                            <p class="mt-0.5 text-[11px] text-[#95a097]">{{ $trade->user?->email }}</p>
                        </td>
                    @endif
                    <td>
                        <p class="font-semibold text-[#2c382f]">{{ $trade->symbol }}</p>
                        <p class="mt-0.5 text-[10px] uppercase tracking-wide text-[#9aa49c]">{{ $trade->market }} / {{ $trade->type }}</p>
                    </td>
                    <td>
                        <span class="admin-badge {{ $trade->side === 'buy' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">{{ $trade->side }}</span>
                    </td>
                    <td class="text-[12px] font-medium capitalize">{{ $trade->action }}</td>
                    <td class="font-mono text-[12px]">{{ rtrim(rtrim(number_format((float) $trade->amount, 8, '.', ''), '0'), '.') }} {{ $trade->symbol }}</td>
                    <td class="font-mono text-[12px]">${{ number_format((float) $trade->price, 2) }}</td>
                    <td class="text-[12px]">{{ $trade->leverage }}x</td>
                    <td class="font-mono text-[12px]">{{ $trade->margin !== null ? '$'.number_format((float) $trade->margin, 2) : '-' }}</td>
                    <td class="font-mono text-[12px] {{ $trade->realized_pnl === null ? 'text-[#9aa49c]' : ((float) $trade->realized_pnl >= 0 ? 'text-emerald-600' : 'text-red-500') }}">
                        {{ $trade->realized_pnl !== null ? (($trade->realized_pnl >= 0 ? '+' : '-').'$'.number_format(abs((float) $trade->realized_pnl), 2)) : '-' }}
                    </td>
                    <td>@include('admin.partials.status-badge', ['status' => $trade->status])</td>
                    <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $trade->created_at->format('M j, Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $showUser ? 11 : 10 }}" class="py-10 text-center text-[12px] text-[#95a097]">No trades recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
