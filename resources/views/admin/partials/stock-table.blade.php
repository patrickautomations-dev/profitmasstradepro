@php($showUser = $showUser ?? true)
<div class="overflow-x-auto">
    <table class="admin-table">
        <thead>
            <tr>
                @if ($showUser)
                    <th>User</th>
                @endif
                <th>Stock</th>
                <th>Side</th>
                <th>Action</th>
                <th>Type</th>
                <th>Quantity</th>
                <th>Price</th>
                <th>Value</th>
                <th>Fee</th>
                <th>Realized P&amp;L</th>
                <th>Status</th>
                <th>Time</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr>
                    @if ($showUser)
                        <td>
                            <a href="{{ route('admin.user', $order->user_id) }}" class="font-semibold text-[#256A46] hover:underline">{{ $order->user?->name ?? 'Deleted user' }}</a>
                            <p class="mt-0.5 text-[11px] text-[#95a097]">{{ $order->user?->email }}</p>
                        </td>
                    @endif
                    <td>
                        <p class="font-semibold text-[#2c382f]">{{ $order->symbol }}</p>
                        <p class="mt-0.5 text-[10px] uppercase tracking-wide text-[#9aa49c]">{{ $order->position_id ?: 'Stock order' }}</p>
                    </td>
                    <td>
                        <span class="admin-badge {{ $order->side === 'buy' ? 'bg-emerald-50 text-emerald-700' : 'bg-red-50 text-red-600' }}">{{ $order->side }}</span>
                    </td>
                    <td class="text-[12px] font-medium capitalize">{{ $order->action }}</td>
                    <td class="text-[12px] capitalize">{{ $order->type }}</td>
                    <td class="font-mono text-[12px]">{{ rtrim(rtrim(number_format((float) $order->quantity, 8, '.', ''), '0'), '.') }}</td>
                    <td class="font-mono text-[12px]">${{ number_format((float) $order->price, 2) }}</td>
                    <td class="font-mono text-[12px]">${{ number_format((float) $order->notional, 2) }}</td>
                    <td class="font-mono text-[12px]">${{ number_format((float) $order->fee, 2) }}</td>
                    <td class="font-mono text-[12px] {{ $order->realized_pnl === null ? 'text-[#9aa49c]' : ((float) $order->realized_pnl >= 0 ? 'text-emerald-600' : 'text-red-500') }}">
                        {{ $order->realized_pnl !== null ? (($order->realized_pnl >= 0 ? '+' : '-').'$'.number_format(abs((float) $order->realized_pnl), 2)) : '-' }}
                    </td>
                    <td>@include('admin.partials.status-badge', ['status' => $order->status])</td>
                    <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $order->created_at->format('M j, Y H:i') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="{{ $showUser ? 12 : 11 }}" class="py-10 text-center text-[12px] text-[#95a097]">No stock orders recorded yet.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
