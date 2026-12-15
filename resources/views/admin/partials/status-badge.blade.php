@php
    $value = strtolower((string) ($status ?? ''));
    $tone = match (true) {
        in_array($value, ['credited', 'filled', 'completed', 'verified', 'closed', 'approved', 'active']) => 'bg-emerald-50 text-emerald-700',
        in_array($value, ['pending', 'processing', 'submitted', 'open', 'confirming']) => 'bg-amber-50 text-amber-700',
        in_array($value, ['failed', 'rejected', 'cancelled', 'not_submitted']) => 'bg-red-50 text-red-600',
        default => 'bg-slate-100 text-slate-500',
    };
@endphp
<span class="admin-badge {{ $tone }}">
    <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
    {{ $status }}
</span>
