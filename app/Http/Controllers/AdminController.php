<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\Investment;
use App\Models\OptionOrder;
use App\Models\StockOrder;
use App\Models\StockPosition;
use App\Models\Trade;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\Withdrawal;
use App\Services\AccountAdjustmentService;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function dashboard()
    {
        return view('admin.dashboard', [
            'activeInvestments' => Investment::query()
                ->with('user')
                ->where('status', 'Active')
                ->latest()
                ->limit(6)
                ->get(),
            'stats' => [
                'users' => User::count(),
                'new_users' => User::where('created_at', '>=', now()->subDays(7))->count(),
                'kyc_pending' => User::where('kyc_status', 'pending')->count(),
                'deposits' => (float) Deposit::where('status', 'Approved')->sum('amount'),
                'deposits_count' => Deposit::count(),
                'deposits_pending' => Deposit::where('status', 'Pending')->count(),
                'withdrawals' => (float) Withdrawal::sum('amount'),
                'withdrawals_pending' => Withdrawal::where('status', 'Pending')->count(),
                'investments_active' => Investment::where('status', 'Active')->count(),
                'investments_pending' => Investment::where('status', 'Pending')->count(),
                'investments_active_total' => (float) Investment::where('status', 'Active')->sum('amount'),
                'trades' => Trade::count(),
                'option_orders' => OptionOrder::count(),
                'stock_orders' => StockOrder::count(),
                'stock_positions' => StockPosition::count(),
                'stock_volume' => (float) StockOrder::sum('notional'),
                'suspended' => User::whereNotNull('suspended_at')->count(),
            ],
        ]);
    }

    public function notifications(Request $request)
    {
        $since = null;

        if ($request->filled('since')) {
            try {
                $since = Carbon::parse((string) $request->query('since'));
            } catch (\Throwable) {
                $since = null;
            }
        }

        $query = UserActivity::query()->when($since, fn ($query) => $query->where('created_at', '>', $since));

        $newest = (clone $query)->latest()->first();

        return response()->json([
            'count' => (clone $query)->count(),
            'deposit_count' => (clone $query)->where('type', 'deposit.request')->count(),
            'latest_at' => $newest?->created_at?->toIso8601String(),
            'items' => (clone $query)->latest()->with('user')->limit(5)->get()->map(fn (UserActivity $activity) => [
                'name' => $activity->user?->name ?? 'Member',
                'description' => $activity->description,
                'type' => $activity->type,
                'at' => $activity->created_at?->toIso8601String(),
            ])->all(),
        ]);
    }

    public function users(Request $request)
    {
        $search = trim((string) $request->query('q', ''));

        $users = User::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('email', 'like', '%'.$search.'%')
                        ->orWhere('phone', 'like', '%'.$search.'%');
                });
            })
            ->withCount(['deposits', 'withdrawals', 'trades', 'optionOrders', 'stockOrders'])
            ->withSum('deposits as deposits_total', 'amount')
            ->withSum('withdrawals as withdrawals_total', 'amount')
            ->latest()
            ->paginate(20)
            ->withQueryString();

        return view('admin.users', [
            'users' => $users,
            'search' => $search,
        ]);
    }

    public function user(User $user)
    {
        $user->loadCount(['deposits', 'withdrawals', 'trades', 'optionOrders', 'stockOrders', 'stockPositions', 'investments']);

        $realizedCrypto = (float) $user->trades()->whereNotNull('realized_pnl')->sum('realized_pnl');
        $realizedOptions = (float) $user->optionOrders()->whereNotNull('realized_pnl')->sum('realized_pnl');
        $realizedStocks = (float) $user->stockOrders()->whereNotNull('realized_pnl')->sum('realized_pnl');

        return view('admin.user', [
            'member' => $user,
            'kyc' => $user->kycSummary(),
            'deposits' => $user->deposits()->latest()->limit(50)->get(),
            'withdrawals' => $user->withdrawals()->latest()->limit(50)->get(),
            'investments' => $user->investments()->latest()->limit(50)->get(),
            'trades' => $user->trades()->latest()->limit(50)->get(),
            'optionOrders' => $user->optionOrders()->latest()->limit(50)->get(),
            'stockOrders' => $user->stockOrders()->latest()->limit(50)->get(),
            'stockPositions' => $user->stockPositions()->orderBy('opened_at')->get(),
            'adjustments' => $user->accountAdjustments()->with('admin')->latest()->limit(50)->get(),
            'activities' => $user->activities()->latest()->limit(100)->get(),
            'adjustmentTypes' => AccountAdjustmentService::TYPES,
            'totals' => [
                'deposits' => (float) $user->deposits()->sum('amount'),
                'withdrawals' => (float) $user->withdrawals()->sum('amount'),
                'invested' => (float) $user->investments()->where('status', 'Active')->sum('amount'),
                'realized_crypto' => $realizedCrypto,
                'realized_options' => $realizedOptions,
                'realized_stocks' => $realizedStocks,
                'realized_total' => $realizedCrypto + $realizedOptions + $realizedStocks,
            ],
        ]);
    }

    public function approveKyc(User $user, ActivityLogger $activities)
    {
        if ($user->kyc_status !== 'pending') {
            return back()->with('error', 'Only pending KYC submissions can be approved.');
        }

        $user->update([
            'kyc_status' => 'verified',
            'kyc_approved_at' => now(),
            'kyc_celebrated_at' => null,
        ]);

        $activities->log($user, 'kyc.approve', 'KYC approved by administrator');

        return back()->with('status', $user->name.' has been KYC verified.');
    }

    public function rejectKyc(Request $request, User $user, ActivityLogger $activities)
    {
        if ($user->kyc_status !== 'pending') {
            return back()->with('error', 'Only pending KYC submissions can be rejected.');
        }

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'kyc_status' => 'rejected',
            'kyc_approved_at' => null,
        ]);

        $activities->log($user, 'kyc.reject', 'KYC rejected by administrator', [
            'reason' => $data['reason'] ?? null,
        ]);

        return back()->with('status', $user->name.'’s KYC submission was rejected.');
    }

    public function storeAdjustment(
        Request $request,
        User $user,
        AccountAdjustmentService $adjustments,
        ActivityLogger $activities,
    ) {
        $data = $request->validate([
            'type' => ['required', 'string', Rule::in(array_keys(AccountAdjustmentService::TYPES))],
            'amount' => ['required', 'numeric', 'gt:0', 'max:100000000'],
            'note' => ['nullable', 'string', 'max:500'],
        ]);

        $adjustment = $adjustments->apply(
            $user,
            $data['type'],
            (float) $data['amount'],
            $this->adminUser(),
            $data['note'] ?? null,
        );

        $label = AccountAdjustmentService::TYPES[$data['type']];

        $activities->log($user, 'account.adjustment', $label.' of $'.number_format((float) $data['amount'], 2).' by administrator', [
            'adjustment_id' => $adjustment->id,
            'type' => $data['type'],
            'amount' => (float) $data['amount'],
            'balance_after' => (float) $adjustment->balance_after,
            'realized_after' => (float) $adjustment->realized_after,
            'note' => $data['note'] ?? null,
        ]);

        return back()->with('status', $label.' applied to '.$user->name.'.');
    }

    public function approveDeposit(
        Deposit $deposit,
        AccountAdjustmentService $adjustments,
        ActivityLogger $activities,
    ) {
        if ($deposit->status !== 'Pending') {
            return back()->with('error', 'Only pending deposits can be approved.');
        }

        DB::transaction(function () use ($deposit, $adjustments, $activities) {
            $user = $deposit->user;

            $adjustment = $adjustments->apply(
                $user,
                'deposit',
                (float) $deposit->amount,
                $this->adminUser(),
                'Approved '.$deposit->method.' deposit #'.$deposit->id,
            );

            $deposit->update(['status' => 'Approved']);

            $activities->log($user, 'deposit.approve', 'Deposit of $'.number_format((float) $deposit->amount, 2).' approved by administrator', [
                'deposit_id' => $deposit->id,
                'adjustment_id' => $adjustment->id,
                'amount' => (float) $deposit->amount,
                'method' => $deposit->method,
            ]);
        });

        return back()->with('status', 'Deposit approved and credited to the member’s balance.');
    }

    public function approveInvestment(Investment $investment, ActivityLogger $activities)
    {
        if ($investment->status !== 'Pending') {
            return back()->with('error', 'Only pending investment requests can be approved.');
        }

        $investment->update(['status' => 'Active']);

        $activities->log($investment->user, 'investment.approve', 'Investment of $'.number_format((float) $investment->amount, 2).' in '.$investment->plan_name.' approved by administrator', [
            'investment_id' => $investment->id,
            'amount' => (float) $investment->amount,
            'plan' => $investment->plan,
        ]);

        return back()->with('status', 'Investment approved and activated.');
    }

    public function rejectInvestment(
        Investment $investment,
        AccountAdjustmentService $adjustments,
        ActivityLogger $activities,
    ) {
        if ($investment->status !== 'Pending') {
            return back()->with('error', 'Only pending investment requests can be rejected.');
        }

        DB::transaction(function () use ($investment, $adjustments, $activities) {
            $user = $investment->user;

            $adjustment = $adjustments->apply(
                $user,
                'investment_refund',
                (float) $investment->amount,
                $this->adminUser(),
                'Refund for rejected '.$investment->plan_name.' investment #'.$investment->id,
            );

            $investment->update(['status' => 'Rejected']);

            $activities->log($user, 'investment.reject', 'Investment of $'.number_format((float) $investment->amount, 2).' in '.$investment->plan_name.' rejected and refunded by administrator', [
                'investment_id' => $investment->id,
                'adjustment_id' => $adjustment->id,
                'amount' => (float) $investment->amount,
                'plan' => $investment->plan,
            ]);
        });

        return back()->with('status', 'Investment rejected and the reserved funds refunded.');
    }

    public function rejectDeposit(
        Deposit $deposit,
        ActivityLogger $activities,
    ) {
        if ($deposit->status !== 'Pending') {
            return back()->with('error', 'Only pending deposits can be rejected.');
        }

        $deposit->update(['status' => 'Rejected']);

        $activities->log($deposit->user, 'deposit.reject', 'Deposit of $'.number_format((float) $deposit->amount, 2).' rejected by administrator', [
            'deposit_id' => $deposit->id,
            'amount' => (float) $deposit->amount,
            'method' => $deposit->method,
        ]);

        return back()->with('status', 'Deposit rejected.');
    }

    public function approveWithdrawal(
        Withdrawal $withdrawal,
        ActivityLogger $activities,
    ) {
        if ($withdrawal->status !== 'Pending') {
            return back()->with('error', 'Only pending withdrawals can be approved.');
        }

        $withdrawal->update(['status' => 'Approved']);

        $activities->log($withdrawal->user, 'withdrawal.approve', 'Withdrawal of $'.number_format((float) $withdrawal->amount, 2).' approved by administrator', [
            'withdrawal_id' => $withdrawal->id,
            'amount' => (float) $withdrawal->amount,
            'method' => $withdrawal->method,
        ]);

        return back()->with('status', 'Withdrawal approved.');
    }

    public function rejectWithdrawal(
        Withdrawal $withdrawal,
        AccountAdjustmentService $adjustments,
        ActivityLogger $activities,
    ) {
        if ($withdrawal->status !== 'Pending') {
            return back()->with('error', 'Only pending withdrawals can be rejected.');
        }

        DB::transaction(function () use ($withdrawal, $adjustments, $activities) {
            $user = $withdrawal->user;

            $adjustment = $adjustments->apply(
                $user,
                'withdrawal_refund',
                (float) $withdrawal->amount,
                $this->adminUser(),
                'Refund for rejected withdrawal #'.$withdrawal->id,
            );

            $withdrawal->update(['status' => 'Rejected']);

            $activities->log($user, 'withdrawal.reject', 'Withdrawal of $'.number_format((float) $withdrawal->amount, 2).' rejected and refunded by administrator', [
                'withdrawal_id' => $withdrawal->id,
                'adjustment_id' => $adjustment->id,
                'amount' => (float) $withdrawal->amount,
                'method' => $withdrawal->method,
            ]);
        });

        return back()->with('status', 'Withdrawal rejected and the reserved funds refunded.');
    }

    public function suspendUser(Request $request, User $user, ActivityLogger $activities)
    {
        if ($user->is_admin) {
            return back()->with('error', 'Administrator accounts cannot be suspended.');
        }

        $data = $request->validate([
            'reason' => ['nullable', 'string', 'max:500'],
        ]);

        $user->update([
            'suspended_at' => now(),
            'suspension_reason' => $data['reason'] ?? null,
        ]);

        $activities->log($user, 'account.suspend', 'Account suspended by administrator', [
            'reason' => $data['reason'] ?? null,
        ]);

        return back()->with('status', $user->name.' has been suspended.');
    }

    public function unsuspendUser(User $user, ActivityLogger $activities)
    {
        $user->update([
            'suspended_at' => null,
            'suspension_reason' => null,
        ]);

        $activities->log($user, 'account.unsuspend', 'Account suspension lifted by administrator');

        return back()->with('status', $user->name.' has been reactivated.');
    }

    public function destroyUser(User $user)
    {
        if ($user->is_admin) {
            return back()->with('error', 'Administrator accounts cannot be deleted.');
        }

        $name = $user->name;
        $user->delete();

        return redirect()
            ->route('admin.users')
            ->with('status', $name.'’s account has been deleted.');
    }

    public function stocks(Request $request)
    {
        $filterUser = $this->filteredUser($request);

        $ordersQuery = StockOrder::query()
            ->when($filterUser, fn ($query) => $query->where('user_id', $filterUser->id));

        $orders = $ordersQuery->with('user')->latest()->paginate(30)->withQueryString();

        $positions = StockPosition::query()
            ->with('user')
            ->when($filterUser, fn ($query) => $query->where('user_id', $filterUser->id))
            ->orderByDesc('opened_at')
            ->get();

        return view('admin.stocks', [
            'orders' => $orders,
            'positions' => $positions,
            'filterUser' => $filterUser,
            'totals' => [
                'orders' => (clone $ordersQuery)->count(),
                'volume' => (float) (clone $ordersQuery)->sum('notional'),
                'fees' => (float) (clone $ordersQuery)->sum('fee'),
                'realized' => (float) (clone $ordersQuery)->whereNotNull('realized_pnl')->sum('realized_pnl'),
                'open_positions' => $positions->count(),
            ],
        ]);
    }

    public function trades(Request $request)
    {
        $filterUser = $this->filteredUser($request);

        $trades = Trade::query()
            ->with('user')
            ->when($filterUser, fn ($query) => $query->where('user_id', $filterUser->id))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.trades', [
            'trades' => $trades,
            'filterUser' => $filterUser,
        ]);
    }

    public function options(Request $request)
    {
        $filterUser = $this->filteredUser($request);

        $optionOrders = OptionOrder::query()
            ->with('user')
            ->when($filterUser, fn ($query) => $query->where('user_id', $filterUser->id))
            ->latest()
            ->paginate(30)
            ->withQueryString();

        return view('admin.options', [
            'optionOrders' => $optionOrders,
            'filterUser' => $filterUser,
        ]);
    }

    public function investments(Request $request)
    {
        $filterUser = $this->filteredUser($request);

        $query = Investment::query()
            ->when($filterUser, fn ($query) => $query->where('user_id', $filterUser->id));

        $activeTotal = (float) (clone $query)->where('status', 'Active')->sum('amount');
        $pending = (clone $query)->where('status', 'Pending')->count();
        $investments = $query->with('user')->latest()->paginate(30)->withQueryString();

        return view('admin.investments', [
            'investments' => $investments,
            'filterUser' => $filterUser,
            'activeTotal' => $activeTotal,
            'pending' => $pending,
        ]);
    }

    public function deposits(Request $request)
    {
        $filterUser = $this->filteredUser($request);

        $query = Deposit::query()
            ->when($filterUser, fn ($query) => $query->where('user_id', $filterUser->id));

        $total = (float) (clone $query)->sum('amount');
        $deposits = $query->with('user')->latest()->paginate(30)->withQueryString();

        return view('admin.deposits', [
            'deposits' => $deposits,
            'filterUser' => $filterUser,
            'total' => $total,
        ]);
    }

    public function withdrawals(Request $request)
    {
        $filterUser = $this->filteredUser($request);

        $query = Withdrawal::query()
            ->when($filterUser, fn ($query) => $query->where('user_id', $filterUser->id));

        $total = (float) (clone $query)->sum('amount');
        $pending = (clone $query)->where('status', 'Pending')->count();
        $withdrawals = $query->with('user')->latest()->paginate(30)->withQueryString();

        return view('admin.withdrawals', [
            'withdrawals' => $withdrawals,
            'filterUser' => $filterUser,
            'total' => $total,
            'pending' => $pending,
        ]);
    }

    private function filteredUser(Request $request): ?User
    {
        $userId = $request->integer('user');

        return $userId > 0 ? User::find($userId) : null;
    }

    private function adminUser(): ?User
    {
        $adminId = session('profitmasstradepro_admin.id');

        return $adminId ? User::whereKey($adminId)->where('is_admin', true)->first() : null;
    }

    private function recentActivity(int $limit): array
    {
        $items = collect();

        Deposit::with('user')->latest()->limit($limit)->get()->each(function (Deposit $deposit) use ($items) {
            $items->push([
                'type' => 'Deposit',
                'user' => $deposit->user?->name ?? 'Deleted user',
                'user_id' => $deposit->user_id,
                'title' => $deposit->method.' deposit',
                'detail' => $deposit->status === 'Pending' ? 'Awaiting blockchain confirmation' : 'Deposit '.$deposit->status,
                'amount' => (float) $deposit->amount,
                'amount_label' => 'Deposit',
                'status' => $deposit->status,
                'at' => $deposit->created_at,
                'url' => route('admin.deposits', ['user' => $deposit->user_id]),
            ]);
        });

        Withdrawal::with('user')->latest()->limit($limit)->get()->each(function (Withdrawal $withdrawal) use ($items) {
            $items->push([
                'type' => 'Withdrawal',
                'user' => $withdrawal->user?->name ?? 'Deleted user',
                'user_id' => $withdrawal->user_id,
                'title' => $withdrawal->method.' withdrawal',
                'detail' => $withdrawal->wallet_address,
                'amount' => (float) $withdrawal->amount,
                'amount_label' => 'Requested',
                'status' => $withdrawal->status,
                'at' => $withdrawal->created_at,
                'url' => route('admin.withdrawals', ['user' => $withdrawal->user_id]),
            ]);
        });

        Trade::with('user')->latest()->limit($limit)->get()->each(function (Trade $trade) use ($items) {
            $isClose = $trade->action === 'close';

            $items->push([
                'type' => 'Trade',
                'user' => $trade->user?->name ?? 'Deleted user',
                'user_id' => $trade->user_id,
                'title' => $trade->symbol.' '.strtoupper($trade->side).' '.strtoupper((string) $trade->market),
                'detail' => ($isClose ? 'Position closed' : 'Position opened').' - '.$trade->amount.' @ $'.number_format((float) $trade->price, 2),
                'amount' => $isClose ? (float) $trade->realized_pnl : (float) $trade->margin,
                'amount_label' => $isClose ? 'Realized P&L' : 'Margin',
                'status' => $trade->status,
                'at' => $trade->created_at,
                'url' => route('admin.trades', ['user' => $trade->user_id]),
            ]);
        });

        OptionOrder::with('user')->latest()->limit($limit)->get()->each(function (OptionOrder $order) use ($items) {
            $isClose = $order->action === 'close';

            $items->push([
                'type' => 'Option',
                'user' => $order->user?->name ?? 'Deleted user',
                'user_id' => $order->user_id,
                'title' => $order->underlying.' $'.number_format((float) $order->strike, 2).' '.strtoupper($order->type),
                'detail' => strtoupper($order->side).' '.$order->quantity.' contract'.($order->quantity === 1 ? '' : 's'),
                'amount' => $isClose ? (float) $order->realized_pnl : (float) $order->total,
                'amount_label' => $isClose ? 'Realized P&L' : 'Order value',
                'status' => $order->status,
                'at' => $order->created_at,
                'url' => route('admin.options', ['user' => $order->user_id]),
            ]);
        });

        StockOrder::with('user')->latest()->limit($limit)->get()->each(function (StockOrder $order) use ($items) {
            $isClose = $order->action === 'close';

            $items->push([
                'type' => 'Stock',
                'user' => $order->user?->name ?? 'Deleted user',
                'user_id' => $order->user_id,
                'title' => $order->symbol.' '.strtoupper($order->side).' '.strtoupper((string) $order->type),
                'detail' => ($isClose ? 'Position closed' : 'Position opened').' - '.rtrim(rtrim(number_format((float) $order->quantity, 8, '.', ''), '0'), '.').' shares @ $'.number_format((float) $order->price, 2),
                'amount' => $isClose ? (float) $order->realized_pnl : (float) $order->notional,
                'amount_label' => $isClose ? 'Realized P&L' : 'Order value',
                'status' => $order->status,
                'at' => $order->created_at,
                'url' => route('admin.stocks', ['user' => $order->user_id]),
            ]);
        });

        return $items
            ->sortByDesc(fn (array $item) => $item['at']->getTimestamp())
            ->take($limit)
            ->values()
            ->all();
    }
}
