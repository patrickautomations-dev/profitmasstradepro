@extends('layouts.admin')

@section('title', 'Member record')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.users') }}" class="inline-flex items-center gap-1.5 text-[11px] font-semibold text-[#7c877f] transition hover:text-[#256A46]">
            <i data-lucide="arrow-left" class="h-3.5 w-3.5"></i>
            Back to users
        </a>
    </div>

    <div class="admin-card overflow-hidden">
        <div class="relative overflow-hidden bg-[#0c2416] px-6 py-7 text-white">
            <div class="pointer-events-none absolute -right-10 -top-16 h-52 w-52 rounded-full border border-[#d4af37]/20"></div>
            <div class="pointer-events-none absolute right-24 top-10 h-28 w-28 rounded-full border border-white/10"></div>
            <div class="relative flex flex-col justify-between gap-5 lg:flex-row lg:items-center">
                <div class="flex items-center gap-4">
                    <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl border border-[#d4af37]/30 bg-[#d4af37]/10 text-lg font-bold text-[#f0dfa0]">{{ strtoupper(substr($member->name, 0, 1)) }}</span>
                    <div>
                        <div class="flex flex-wrap items-center gap-2">
                            <h1 class="text-[24px] font-semibold tracking-tight">{{ $member->name }}</h1>
                            @include('admin.partials.status-badge', ['status' => $kyc['status']])
                            @if ($member->suspended_at)
                                <span class="admin-badge bg-red-50 text-red-600"><span class="h-1.5 w-1.5 rounded-full bg-current"></span> Suspended</span>
                            @endif
                        </div>
                        <p class="mt-1 text-[12px] text-white/45">{{ $member->email }}{{ $member->phone ? ' - '.$member->phone : '' }}</p>
                        <p class="mt-1 text-[10px] uppercase tracking-[0.14em] text-white/30">Member since {{ $member->created_at->format('F j, Y') }}</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('admin.deposits', ['user' => $member->id]) }}" class="rounded-xl border border-white/12 bg-white/[0.05] px-3.5 py-2 text-[10px] font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">Deposits</a>
                    <a href="{{ route('admin.withdrawals', ['user' => $member->id]) }}" class="rounded-xl border border-white/12 bg-white/[0.05] px-3.5 py-2 text-[10px] font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">Withdrawals</a>
                    <a href="{{ route('admin.trades', ['user' => $member->id]) }}" class="rounded-xl border border-white/12 bg-white/[0.05] px-3.5 py-2 text-[10px] font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">Trades</a>
                    <a href="{{ route('admin.stocks', ['user' => $member->id]) }}" class="rounded-xl border border-white/12 bg-white/[0.05] px-3.5 py-2 text-[10px] font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">Stocks</a>
                    <a href="{{ route('admin.options', ['user' => $member->id]) }}" class="rounded-xl border border-white/12 bg-white/[0.05] px-3.5 py-2 text-[10px] font-semibold text-white/65 transition hover:bg-white/10 hover:text-white">Options</a>
                </div>
            </div>
        </div>
        <div class="grid divide-y divide-[#edf0eb] sm:grid-cols-2 sm:divide-x sm:divide-y-0 lg:grid-cols-4">
            <div class="px-5 py-4">
                <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-[#9aa49c]">Deposited</p>
                <p class="mt-1.5 font-mono text-[17px] font-semibold text-emerald-600">${{ number_format($totals['deposits'], 2) }}</p>
                <p class="mt-0.5 text-[10px] text-[#9aa49c]">{{ $member->deposits_count }} funding events</p>
            </div>
            <div class="px-5 py-4">
                <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-[#9aa49c]">Withdrawn</p>
                <p class="mt-1.5 font-mono text-[17px] font-semibold text-amber-600">${{ number_format($totals['withdrawals'], 2) }}</p>
                <p class="mt-0.5 text-[10px] text-[#9aa49c]">{{ $member->withdrawals_count }} requests</p>
            </div>
            <div class="px-5 py-4">
                <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-[#9aa49c]">Realized P&amp;L</p>
                <p class="mt-1.5 font-mono text-[17px] font-semibold {{ $totals['realized_total'] >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                    {{ $totals['realized_total'] >= 0 ? '+' : '-' }}${{ number_format(abs($totals['realized_total']), 2) }}
                </p>
                <p class="mt-0.5 text-[10px] text-[#9aa49c]">Crypto ${{ number_format($totals['realized_crypto'], 2) }} / Stocks ${{ number_format($totals['realized_stocks'], 2) }} / Options ${{ number_format($totals['realized_options'], 2) }}</p>
            </div>
            <div class="px-5 py-4">
                <p class="text-[9px] font-bold uppercase tracking-[0.14em] text-[#9aa49c]">Total actions</p>
                <p class="mt-1.5 font-mono text-[17px] font-semibold text-[#25312a]">{{ number_format($member->deposits_count + $member->withdrawals_count + $member->trades_count + $member->option_orders_count + $member->stock_orders_count) }}</p>
                <p class="mt-0.5 text-[10px] text-[#9aa49c]">{{ $member->trades_count }} trades / {{ $member->stock_orders_count }} stocks / {{ $member->option_orders_count }} options</p>
            </div>
        </div>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1.1fr_1fr]">
        <section class="admin-card p-5">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#256A46]/[0.08] text-[#256A46]"><i data-lucide="wallet" class="h-4 w-4"></i></span>
                <div>
                    <h2 class="text-[13px] font-semibold text-[#25312a]">Account balance</h2>
                    <p class="text-[10px] text-[#8a948b]">Live funds controlled by the administrator</p>
                </div>
            </div>
            <div class="mt-5 grid gap-3 sm:grid-cols-2">
                <div class="rounded-xl border border-[#edf0eb] bg-[#fafbf9] p-4">
                    <p class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Trading balance</p>
                    <p class="mt-1.5 font-mono text-[22px] font-semibold text-emerald-600">${{ number_format((float) $member->trading_balance, 2) }}</p>
                </div>
                <div class="rounded-xl border border-[#edf0eb] bg-[#fafbf9] p-4">
                    <p class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Realized P&amp;L</p>
                    <p class="mt-1.5 font-mono text-[22px] font-semibold {{ (float) $member->realized_pnl >= 0 ? 'text-emerald-600' : 'text-red-500' }}">
                        {{ (float) $member->realized_pnl >= 0 ? '+' : '-' }}${{ number_format(abs((float) $member->realized_pnl), 2) }}
                    </p>
                </div>
            </div>

            @if ($member->kyc_status === 'pending')
                <div class="mt-4 rounded-xl border border-amber-200 bg-amber-50 p-4">
                    <p class="text-[11px] font-semibold text-amber-800">KYC is awaiting review</p>
                    <p class="mt-1 text-[10px] leading-relaxed text-amber-700">Approve to unlock trading, investing, and withdrawals, or reject with an optional reason.</p>
                    <div class="mt-3 flex flex-wrap items-center gap-2">
                        <form action="{{ route('admin.kyc.approve', $member) }}" method="POST">
                            @csrf
                            <button type="submit" class="rounded-lg bg-[#256A46] px-3.5 py-2 text-[11px] font-semibold text-white transition hover:bg-[#1d5738]">Approve KYC</button>
                        </form>
                        <form action="{{ route('admin.kyc.reject', $member) }}" method="POST" class="flex flex-1 items-center gap-2">
                            @csrf
                            <input type="text" name="reason" maxlength="500" placeholder="Optional rejection reason" class="min-w-0 flex-1 rounded-lg border border-amber-200 bg-white px-3 py-2 text-[11px] text-[#3a423c] outline-none focus:border-amber-400">
                            <button type="submit" class="rounded-lg border border-red-200 bg-red-50 px-3.5 py-2 text-[11px] font-semibold text-red-600 transition hover:bg-red-100">Reject</button>
                        </form>
                    </div>
                </div>
            @endif
        </section>

        <section class="admin-card p-5">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#d4af37]/15 text-[#a58217]"><i data-lucide="sliders-horizontal" class="h-4 w-4"></i></span>
                <div>
                    <h2 class="text-[13px] font-semibold text-[#25312a]">Adjust account</h2>
                    <p class="text-[10px] text-[#8a948b]">Credit, deduct, or adjust profit and loss</p>
                </div>
            </div>
            <form action="{{ route('admin.adjustments.store', $member) }}" method="POST" class="mt-5 space-y-3">
                @csrf
                <div>
                    <label class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Adjustment type</label>
                    <select name="type" required class="mt-1.5 w-full rounded-xl border border-[#e4e9e2] bg-[#fafbf9] px-3.5 py-2.5 text-[12px] font-medium text-[#2c382f] outline-none focus:border-[#256A46]">
                        @foreach ($adjustmentTypes as $value => $label)
                            <option value="{{ $value }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Amount (USD)</label>
                    <input type="number" name="amount" min="0.01" step="0.01" required placeholder="0.00" class="mt-1.5 w-full rounded-xl border border-[#e4e9e2] bg-[#fafbf9] px-3.5 py-2.5 font-mono text-[13px] font-semibold text-[#2c382f] outline-none focus:border-[#256A46]">
                </div>
                <div>
                    <label class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Internal note</label>
                    <input type="text" name="note" maxlength="500" placeholder="Optional note for the audit trail" class="mt-1.5 w-full rounded-xl border border-[#e4e9e2] bg-[#fafbf9] px-3.5 py-2.5 text-[12px] text-[#2c382f] outline-none focus:border-[#256A46]">
                </div>
                <button type="submit" class="w-full rounded-xl bg-[#256A46] px-4 py-2.5 text-[11px] font-semibold text-white transition hover:bg-[#1d5738]">Apply adjustment</button>
            </form>
        </section>
    </div>

    <section class="admin-card mt-5 p-5">
        <div class="flex items-center gap-2">
            <span class="flex h-8 w-8 items-center justify-center rounded-lg {{ $member->suspended_at ? 'bg-red-50 text-red-600' : 'bg-[#256A46]/[0.08] text-[#256A46]' }}"><i data-lucide="shield-alert" class="h-4 w-4"></i></span>
            <div>
                <h2 class="text-[13px] font-semibold text-[#25312a]">Account access</h2>
                <p class="text-[10px] text-[#8a948b]">Suspend sign-in, reactivate access, or permanently remove this member.</p>
            </div>
            <span class="ml-auto admin-badge {{ $member->suspended_at ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-700' }}">
                <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                {{ $member->suspended_at ? 'Suspended' : 'Active' }}
            </span>
        </div>

        @if ($member->suspended_at)
            <div class="mt-4 rounded-xl border border-red-200 bg-red-50 p-4">
                <p class="text-[11px] font-semibold text-red-700">Suspended {{ $member->suspended_at->format('M j, Y H:i') }}</p>
                <p class="mt-1 text-[10px] leading-relaxed text-red-600">{{ $member->suspension_reason ?: 'No reason recorded.' }}</p>
                <form action="{{ route('admin.users.unsuspend', $member) }}" method="POST" class="mt-3">
                    @csrf
                    <button type="submit" class="rounded-lg bg-[#256A46] px-3.5 py-2 text-[11px] font-semibold text-white transition hover:bg-[#1d5738]">Reactivate account</button>
                </form>
            </div>
        @else
            <form action="{{ route('admin.users.suspend', $member) }}" method="POST" class="mt-4 flex flex-col gap-2 sm:flex-row sm:items-center">
                @csrf
                <input type="text" name="reason" maxlength="500" placeholder="Reason for suspension (optional)" class="min-w-0 flex-1 rounded-xl border border-[#e4e9e2] bg-[#fafbf9] px-3.5 py-2.5 text-[11px] text-[#2c382f] outline-none focus:border-[#256A46]">
                <button type="submit" class="rounded-xl border border-amber-200 bg-amber-50 px-4 py-2.5 text-[11px] font-semibold text-amber-700 transition hover:bg-amber-100">Suspend account</button>
            </form>
        @endif

        <div class="mt-4 flex flex-col justify-between gap-3 rounded-xl border border-[#edf0eb] bg-[#fafbf9] p-4 sm:flex-row sm:items-center">
            <div>
                <p class="text-[11px] font-semibold text-[#2c382f]">Delete member permanently</p>
                <p class="mt-0.5 text-[10px] leading-relaxed text-[#8a948b]">This removes the account and every related deposit, withdrawal, trade, option and stock record. This cannot be undone.</p>
            </div>
            <form action="{{ route('admin.users.destroy', $member) }}" method="POST" onsubmit="return confirm('Delete {{ $member->name }} and all related records? This cannot be undone.');">
                @csrf
                @method('DELETE')
                <button type="submit" class="whitespace-nowrap rounded-xl border border-red-200 bg-red-50 px-4 py-2.5 text-[11px] font-semibold text-red-600 transition hover:bg-red-100">Delete account</button>
            </form>
        </div>
    </section>

    <div class="mt-5">
        <section class="admin-card overflow-hidden">
            <div class="border-b border-[#edf0eb] px-5 py-4">
                <h2 class="text-[13px] font-semibold text-[#25312a]">Balance adjustments</h2>
                <p class="mt-0.5 text-[10px] text-[#8a948b]">Audited administrator credits, deductions, and profit changes.</p>
            </div>
            <div class="max-h-[480px] overflow-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Amount</th>
                            <th>Balance after</th>
                            <th>By</th>
                            <th>Time</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($adjustments as $adjustment)
                            <tr>
                                <td>
                                    <p class="text-[11px] font-semibold capitalize">{{ str_replace('_', ' ', $adjustment->type) }}</p>
                                    @if ($adjustment->note)
                                        <p class="mt-0.5 max-w-[220px] text-[9px] text-[#95a097]">{{ $adjustment->note }}</p>
                                    @endif
                                </td>
                                <td class="whitespace-nowrap font-mono text-[11px] font-semibold text-[#2c382f]">${{ number_format((float) $adjustment->amount, 2) }}</td>
                                <td class="whitespace-nowrap font-mono text-[11px] text-[#68746b]">${{ number_format((float) $adjustment->balance_after, 2) }}</td>
                                <td class="text-[10px] text-[#68746b]">{{ $adjustment->admin?->name ?? 'System' }}</td>
                                <td class="whitespace-nowrap text-[10px] text-[#8d978f]">{{ $adjustment->created_at->format('M j, Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-10 text-center text-[12px] text-[#95a097]">No balance adjustments yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <div class="mt-5 grid gap-5 xl:grid-cols-[1fr_1.6fr]">
        <section class="admin-card p-5">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#256A46]/[0.08] text-[#256A46]"><i data-lucide="id-card" class="h-4 w-4"></i></span>
                <div>
                    <h2 class="text-[13px] font-semibold text-[#25312a]">Identity &amp; KYC</h2>
                    <p class="text-[10px] text-[#8a948b]">Submitted verification details</p>
                </div>
            </div>
            <dl class="mt-5 space-y-3.5">
                @php
                    $details = [
                        'Legal name' => $kyc['legal_name'] ?? null,
                        'Date of birth' => $kyc['date_of_birth'] ?? null,
                        'Nationality' => $kyc['nationality'] ?? null,
                        'Occupation' => $kyc['occupation'] ?? null,
                        'Source of funds' => $kyc['source_of_funds'] ?? null,
                        'Address' => collect([$kyc['address_line1'] ?? null, $kyc['address_line2'] ?? null, $kyc['city'] ?? null, $kyc['state'] ?? null, $kyc['postal_code'] ?? null, $kyc['kyc_country'] ?? null])->filter()->implode(', ') ?: null,
                        'Document' => isset($kyc['document_type']) ? strtoupper(str_replace('_', ' ', $kyc['document_type'])).($kyc['document_number'] ? ' - '.$kyc['document_number'] : '') : null,
                        'Document expiry' => $kyc['document_expiry'] ?? null,
                        'Submitted' => $kyc['submitted_at'] ?? null,
                        'Approved' => $kyc['approved_at'] ?? null,
                    ];
                @endphp
                @foreach ($details as $label => $value)
                    <div class="flex items-start justify-between gap-4 border-b border-[#f0f2ee] pb-3 last:border-0 last:pb-0">
                        <dt class="shrink-0 text-[10px] font-bold uppercase tracking-[0.1em] text-[#9aa49c]">{{ $label }}</dt>
                        <dd class="text-right text-[11px] font-medium text-[#3a423c]">{{ $value ?: 'Not provided' }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>

        <section class="admin-card p-5">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-[#d4af37]/15 text-[#a58217]"><i data-lucide="user-round" class="h-4 w-4"></i></span>
                <div>
                    <h2 class="text-[13px] font-semibold text-[#25312a]">Account details</h2>
                    <p class="text-[10px] text-[#8a948b]">Registration and contact information</p>
                </div>
            </div>
            <dl class="mt-5 grid gap-4 sm:grid-cols-2">
                <div class="rounded-xl border border-[#edf0eb] bg-[#fafbf9] p-3.5">
                    <dt class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Email address</dt>
                    <dd class="mt-1 break-all text-[12px] font-semibold text-[#2c382f]">{{ $member->email }}</dd>
                </div>
                <div class="rounded-xl border border-[#edf0eb] bg-[#fafbf9] p-3.5">
                    <dt class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Phone</dt>
                    <dd class="mt-1 text-[12px] font-semibold text-[#2c382f]">{{ $member->phone ?: 'Not provided' }}</dd>
                </div>
                <div class="rounded-xl border border-[#edf0eb] bg-[#fafbf9] p-3.5">
                    <dt class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Country</dt>
                    <dd class="mt-1 text-[12px] font-semibold text-[#2c382f]">{{ $member->country ?: 'Not provided' }}</dd>
                </div>
                <div class="rounded-xl border border-[#edf0eb] bg-[#fafbf9] p-3.5">
                    <dt class="text-[9px] font-bold uppercase tracking-[0.12em] text-[#9aa49c]">Registered</dt>
                    <dd class="mt-1 text-[12px] font-semibold text-[#2c382f]">{{ $member->created_at->format('M j, Y H:i') }}</dd>
                </div>
            </dl>
            <div class="mt-4 rounded-xl border border-[#256A46]/10 bg-[#256A46]/[0.04] p-3.5">
                <p class="flex items-start gap-2 text-[10px] leading-relaxed text-[#617066]">
                    <i data-lucide="info" class="mt-0.5 h-3.5 w-3.5 shrink-0 text-[#256A46]"></i>
                    This member's full trading, options, deposit and withdrawal history is recorded below. Use the quick links above to open a dedicated activity feed.
                </p>
            </div>
        </section>
    </div>

    <div class="mt-5 space-y-5">
        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                <div>
                    <h2 class="text-[13px] font-semibold text-[#25312a]">Trades</h2>
                    <p class="mt-0.5 text-[10px] text-[#8a948b]">{{ $member->trades_count }} crypto and spot actions recorded.</p>
                </div>
                <a href="{{ route('admin.trades', ['user' => $member->id]) }}" class="text-[10px] font-semibold text-[#256A46] hover:underline">Open full feed</a>
            </div>
            @include('admin.partials.trade-table', ['trades' => $trades, 'showUser' => false])
        </section>

        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                <div>
                    <h2 class="text-[13px] font-semibold text-[#25312a]">Option orders</h2>
                    <p class="mt-0.5 text-[10px] text-[#8a948b]">{{ $member->option_orders_count }} option purchases and closes recorded.</p>
                </div>
                <a href="{{ route('admin.options', ['user' => $member->id]) }}" class="text-[10px] font-semibold text-[#256A46] hover:underline">Open full feed</a>
            </div>
            @include('admin.partials.option-table', ['optionOrders' => $optionOrders, 'showUser' => false])
        </section>

        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                <div>
                    <h2 class="text-[13px] font-semibold text-[#25312a]">Stock orders</h2>
                    <p class="mt-0.5 text-[10px] text-[#8a948b]">{{ $member->stock_orders_count }} stock buys and sells recorded.</p>
                </div>
                <a href="{{ route('admin.stocks', ['user' => $member->id]) }}" class="text-[10px] font-semibold text-[#256A46] hover:underline">Open full feed</a>
            </div>
            @include('admin.partials.stock-table', ['orders' => $stockOrders, 'showUser' => false])
        </section>

        <section class="admin-card overflow-hidden">
            <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                <div>
                    <h2 class="text-[13px] font-semibold text-[#25312a]">Open stock positions</h2>
                    <p class="mt-0.5 text-[10px] text-[#8a948b]">{{ $member->stock_positions_count }} live holding{{ $member->stock_positions_count === 1 ? '' : 's' }}.</p>
                </div>
                <a href="{{ route('admin.stocks', ['user' => $member->id]) }}" class="text-[10px] font-semibold text-[#256A46] hover:underline">View stock desk</a>
            </div>
            <div class="overflow-x-auto">
                <table class="admin-table">
                    <thead>
                        <tr>
                            <th>Stock</th>
                            <th>Position</th>
                            <th>Quantity</th>
                            <th>Entry price</th>
                            <th>Cost basis</th>
                            <th>Fee</th>
                            <th>Opened</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($stockPositions as $position)
                            <tr>
                                <td class="font-semibold text-[#2c382f]">{{ $position->symbol }}</td>
                                <td class="font-mono text-[11px] text-[#68746b]">{{ $position->position_id }}</td>
                                <td class="font-mono text-[12px]">{{ rtrim(rtrim(number_format((float) $position->quantity, 8, '.', ''), '0'), '.') }}</td>
                                <td class="font-mono text-[12px]">${{ number_format((float) $position->entry_price, 2) }}</td>
                                <td class="font-mono text-[12px]">${{ number_format((float) $position->quantity * (float) $position->entry_price, 2) }}</td>
                                <td class="font-mono text-[12px]">${{ number_format((float) $position->fee, 2) }}</td>
                                <td class="whitespace-nowrap text-[11px] text-[#8d978f]">{{ $position->opened_at?->format('M j, Y H:i') ?? '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="py-10 text-center text-[12px] text-[#95a097]">No open stock positions.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="grid gap-5 xl:grid-cols-2">
            <section class="admin-card overflow-hidden">
                <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                    <div>
                        <h2 class="text-[13px] font-semibold text-[#25312a]">Investments</h2>
                        <p class="mt-0.5 text-[10px] text-[#8a948b]">{{ $member->investments_count }} plan request{{ $member->investments_count === 1 ? '' : 's' }}. Active: ${{ number_format($totals['invested'], 2) }}</p>
                    </div>
                </div>
                <div class="overflow-x-auto">
                    <table class="admin-table">
                        <thead>
                            <tr>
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
                                    <td colspan="5" class="py-10 text-center text-[12px] text-[#95a097]">No investments recorded yet.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            <section class="admin-card overflow-hidden">
                <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                    <div>
                        <h2 class="text-[13px] font-semibold text-[#25312a]">Deposits</h2>
                        <p class="mt-0.5 text-[10px] text-[#8a948b]">{{ $member->deposits_count }} funding events.</p>
                    </div>
                    <a href="{{ route('admin.deposits', ['user' => $member->id]) }}" class="text-[10px] font-semibold text-[#256A46] hover:underline">Open full feed</a>
                </div>
                @include('admin.partials.deposit-table', ['deposits' => $deposits, 'showUser' => false])
            </section>
        </div>

        <div class="grid gap-5 xl:grid-cols-2">
            <section class="admin-card overflow-hidden">
                <div class="flex items-center justify-between border-b border-[#edf0eb] px-5 py-4">
                    <div>
                        <h2 class="text-[13px] font-semibold text-[#25312a]">Withdrawals</h2>
                        <p class="mt-0.5 text-[10px] text-[#8a948b]">{{ $member->withdrawals_count }} withdrawal requests.</p>
                    </div>
                    <a href="{{ route('admin.withdrawals', ['user' => $member->id]) }}" class="text-[10px] font-semibold text-[#256A46] hover:underline">Open full feed</a>
                </div>
                @include('admin.partials.withdrawal-table', ['withdrawals' => $withdrawals, 'showUser' => false])
            </section>
        </div>
    </div>
@endsection
