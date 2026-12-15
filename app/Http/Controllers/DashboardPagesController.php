<?php

namespace App\Http\Controllers;

use App\Models\AccountAdjustment;
use App\Models\Deposit;
use App\Models\Investment;
use App\Models\OptionOrder;
use App\Models\StockOrder;
use App\Models\Trade;
use App\Models\User;
use App\Models\Withdrawal;
use App\Services\ActivityLogger;
use App\Services\InvestmentPlans;
use App\Services\StockMarket;
use App\Services\TradingWallet;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DashboardPagesController extends Controller
{
    public function __construct(
        private readonly TradingWallet $wallet,
        private readonly StockMarket $stocks,
        private readonly ActivityLogger $activities,
    ) {}

    public function deposit(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $plan = InvestmentPlans::find($request->query('plan'));

        return view('dashboard.deposit', [
            'user' => session('profitmasstradepro_user'),
            'plan' => $plan,
            'amount' => $plan['minimum'] ?? null,
            'minimum' => $plan['minimum'] ?? 500,
        ]);
    }

    public function investmentPlans()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return view('dashboard.investment-plan', [
            'user' => session('profitmasstradepro_user'),
            'plans' => InvestmentPlans::all(),
            'availableBalance' => $this->wallet->balance(),
        ]);
    }

    public function investFromBalance(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $plan = InvestmentPlans::find((string) $request->input('plan'));

        if (! $plan) {
            return redirect()->route('investment.plan')->with('error', 'That investment plan could not be found.');
        }

        $amount = (float) $plan['minimum'];

        if (! $this->wallet->has($amount)) {
            return redirect()
                ->route('investment.plan')
                ->with('error', 'You need at least $'.number_format($amount, 2).' available balance to invest in the '.$plan['name'].'.');
        }

        $this->wallet->debit($amount);

        $user = $this->currentUser();

        $user?->investments()->create([
            'plan' => $plan['slug'],
            'plan_name' => $plan['name'],
            'amount' => $amount,
            'status' => 'Pending',
        ]);

        if ($user) {
            $this->activities->log($user, 'investment.request', 'Requested the '.$plan['name'].' with $'.number_format($amount, 2).' from balance', [
                'plan' => $plan['slug'],
                'amount' => $amount,
            ]);
        }

        return redirect()
            ->route('investment.plan')
            ->with('status', 'Your '.$plan['name'].' investment of $'.number_format($amount, 2).' has been submitted for approval.');
    }

    public function depositPayment(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $methods = [
            'btc' => [
                'id' => 'BTC',
                'mode' => 'BTC',
                'name' => 'Bitcoin',
                'network' => 'Bitcoin',
                'address' => 'bc1qprofitmasstradeprodemo0wallet0address0preview000000',
            ],
            'xrpl' => [
                'id' => 'XRPL',
                'mode' => 'XRP',
                'name' => 'XRPL',
                'network' => 'XRP Ledger',
                'address' => 'rprofitmasstradeproDemoWalletAddressPreview000000',
            ],
            'eth' => [
                'id' => 'ETH',
                'mode' => 'ETH',
                'name' => 'Ethereum',
                'network' => 'ERC-20',
                'address' => '0xprofitmasstradeproDemoWalletAddressPreview0000000000',
            ],
            'usdt' => [
                'id' => 'USDT',
                'mode' => 'USDT',
                'name' => 'Tether (USDT - TRC20)',
                'network' => 'TRON (TRC-20)',
                'address' => 'TprofitmasstradeproDemoWalletAddressPreview00000000',
            ],
            'usdt_erc20' => [
                'id' => 'USDT_ERC20',
                'mode' => 'USDT',
                'name' => 'Tether (USDT - ERC20)',
                'network' => 'ERC-20',
                'address' => '0xprofitmasstradeproDemoWalletAddressPreview0000000001',
            ],
            'sol' => [
                'id' => 'SOL',
                'mode' => 'SOL',
                'name' => 'Solana',
                'network' => 'Solana',
                'address' => 'profitmasstradeproDemoWalletAddressPreview111111111111',
            ],
        ];

        $key = strtolower((string) $request->query('method', 'btc'));
        $method = $methods[$key] ?? $methods['btc'];

        $amount = (float) $request->query('amount', 500);
        if ($amount <= 0) {
            $amount = 500;
        }

        return view('dashboard.deposit-payment', [
            'user' => session('profitmasstradepro_user'),
            'method' => $method,
            'amount' => $amount,
            'amountLabel' => $amount == floor($amount) ? number_format($amount, 0) : number_format($amount, 2),
        ]);
    }

    public function storeDeposit(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $data = $request->validate([
            'method' => ['required', 'string', 'in:BTC,XRPL,ETH,USDT,USDT_ERC20,SOL'],
            'amount' => ['required', 'numeric', 'min:500', 'max:100000'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'amount.min' => 'The minimum deposit is $500.',
            'amount.max' => 'The maximum deposit is $100,000.',
        ]);

        $amount = (float) $data['amount'];
        $user = $this->currentUser();

        if ($user) {
            $deposit = Deposit::create([
                'user_id' => $user->id,
                'method' => $data['method'],
                'amount' => $amount,
                'status' => 'Pending',
            ]);

            $this->activities->log($user, 'deposit.request', 'Requested a $'.number_format($amount, 2).' '.$data['method'].' deposit', [
                'deposit_id' => $deposit->id,
                'amount' => $amount,
                'method' => $data['method'],
                'status' => 'Pending',
            ]);
        }

        $deposits = $request->session()->get('profitmasstradepro_deposits', []);
        array_unshift($deposits, [
            'date' => now()->format('Y-m-d H:i:s'),
            'method' => $data['method'],
            'amount' => $amount,
            'status' => 'Pending',
        ]);
        $request->session()->put('profitmasstradepro_deposits', $deposits);

        return redirect()
            ->route('transactions.deposits')
            ->with('status', 'Deposit request submitted. $'.number_format($amount, 2).' is waiting to reflect on the blockchain.');
    }

    public function withdraw()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($this->kycVerified() && ! $this->withdrawConfirmed()) {
            return redirect()->route('withdraw.confirm');
        }

        return view('dashboard.withdraw', [
            'user' => session('profitmasstradepro_user'),
            'available' => $this->wallet->balance(),
            'kycVerified' => $this->kycVerified(),
        ]);
    }

    public function confirmWithdrawPassword()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($this->withdrawConfirmed()) {
            return redirect()->route('withdraw.show');
        }

        return view('dashboard.confirm-withdraw-password', [
            'user' => session('profitmasstradepro_user'),
        ]);
    }

    public function verifyWithdrawPassword(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $data = $request->validate([
            'password' => ['required', 'string'],
        ]);

        $user = $this->currentUser();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'password' => 'The password you entered is incorrect.',
            ]);
        }

        $request->session()->put('profitmasstradepro_withdraw_confirmed_at', now()->timestamp);

        return redirect()->route('withdraw.show');
    }

    public function storeWithdrawal(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('withdraw funds')) {
            return $response;
        }

        if (! $this->withdrawConfirmed()) {
            return redirect()
                ->route('withdraw.confirm')
                ->with('error', 'Please confirm your password to continue to withdrawals.');
        }

        $data = $request->validate([
            'method' => ['required', 'string', 'in:Bitcoin,Ethereum,USDT,Solana,Bank Transfer'],
            'wallet_address' => ['required', 'string', 'max:255'],
            'network' => ['required', 'string', 'max:50'],
            'amount' => ['required', 'numeric', 'min:1000', 'max:500000'],
        ], [
            'amount.min' => 'The minimum withdrawal is $1,000.',
            'amount.max' => 'The maximum withdrawal per request is $500,000.',
        ]);

        $amount = (float) $data['amount'];

        if (! $this->wallet->has($amount)) {
            return redirect()
                ->route('withdraw.show')
                ->with('error', 'Insufficient funds. Your available balance is $'.number_format($this->wallet->balance(), 2).'.');
        }

        $this->wallet->debit($amount);

        $user = $this->currentUser();

        if ($user) {
            $withdrawal = Withdrawal::create([
                'user_id' => $user->id,
                'method' => $data['method'],
                'wallet_address' => $data['wallet_address'],
                'network' => $data['network'],
                'amount' => $amount,
                'status' => 'Pending',
            ]);

            $this->activities->log($user, 'withdrawal.request', 'Requested a $'.number_format($amount, 2).' '.$data['method'].' withdrawal', [
                'withdrawal_id' => $withdrawal->id,
                'amount' => $amount,
                'method' => $data['method'],
                'status' => 'Pending',
            ]);
        }

        $withdrawals = $request->session()->get('profitmasstradepro_withdrawals', []);
        array_unshift($withdrawals, [
            'date' => now()->format('Y-m-d H:i:s'),
            'method' => $data['method'],
            'wallet' => $data['wallet_address'],
            'network' => $data['network'],
            'amount' => $amount,
            'status' => 'Pending',
        ]);
        $request->session()->put('profitmasstradepro_withdrawals', $withdrawals);

        return redirect()
            ->route('transactions.withdrawals')
            ->with('status', 'Withdrawal request submitted. $'.number_format($amount, 2).' has been reserved from your available balance.');
    }

    public function buyCrypto()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return view('dashboard.buy-crypto', [
            'user' => session('profitmasstradepro_user'),
            'kycVerified' => $this->kycVerified(),
        ]);
    }

    public function stockTrading()
    {
        if ($response = $this->guard()) {
            return $response;
        }

          $markets = $this->stocks->markets();
          $quotes = collect($markets)->keyBy('symbol');
          $positions = $this->wallet->stockPositions();
          $holdings = $this->stockHoldings($positions, $quotes);
          $member = $this->currentUser();
          $realizedStockPnl = $member
              ? (float) $member->stockOrders()->whereNotNull('realized_pnl')->sum('realized_pnl')
              : 0.0;

          return view('dashboard.stock-trading', [
              'user' => session('profitmasstradepro_user'),
              'available' => $this->wallet->balance(),
              'realizedPnl' => round($realizedStockPnl, 2),
              'kycVerified' => $this->kycVerified(),
            'markets' => $markets,
            'holdings' => $holdings,
            'orders' => $this->stockOrders(),
            'portfolioValue' => round(collect($holdings)->sum('market_value'), 2),
            'investedValue' => round(collect($holdings)->sum('cost_basis'), 2),
            'unrealizedPnl' => round(collect($holdings)->sum('unrealized_pnl'), 2),
            'marketOpen' => $this->stocks->isMarketOpen(),
        ]);
    }

    public function stockQuotes()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return response()->json([
            'quotes' => $this->stocks->quotes(),
            'as_of' => now()->toIso8601String(),
        ]);
    }

    public function storeStockTrade(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('trade stocks')) {
            return $response;
        }

        $data = $request->validate([
            'symbol' => ['required', 'string', Rule::in($this->stocks->symbols())],
            'side' => ['required', 'string', 'in:buy,sell'],
            'type' => ['required', 'string', 'in:market,limit'],
            'quantity' => ['required', 'numeric', 'gt:0', 'max:1000000'],
            'limit_price' => ['nullable', 'required_if:type,limit', 'numeric', 'gt:0'],
        ]);

        $symbol = strtoupper($data['symbol']);
        $market = $this->stocks->find($symbol);

        if (! $market) {
            return redirect()
                ->route('stock-trading')
                ->with('error', 'That stock is not available for trading.');
        }

        $quantity = (float) $data['quantity'];
        $price = $data['type'] === 'limit'
            ? (float) $data['limit_price']
            : (float) $market['price'];
        $notional = round($quantity * $price, 2);
        $fee = round($notional * 0.0006, 2);
        $user = $this->currentUser();

        if ($data['side'] === 'sell') {
            $holdings = $this->wallet->openStockQuantity($symbol);

            if ($holdings + 0.00000001 < $quantity) {
                return redirect()
                    ->route('stock-trading')
                    ->with('error', 'You do not have enough '.$symbol.' shares to sell. Available: '.rtrim(rtrim(number_format($holdings, 8, '.', ''), '0'), '.').'.');
            }

            $result = $this->wallet->closeStockBySymbol($symbol, $quantity, $price);

            if ($user) {
                $order = StockOrder::create([
                    'user_id' => $user->id,
                    'symbol' => $symbol,
                    'side' => 'sell',
                    'action' => 'close',
                    'type' => $data['type'],
                    'quantity' => $quantity,
                    'price' => $price,
                    'notional' => $notional,
                    'fee' => $fee,
                    'realized_pnl' => $result['realized'],
                    'position_id' => null,
                    'status' => 'Filled',
                ]);

                $this->activities->log($user, 'stock.sell', 'Sold '.$quantity.' '.$symbol.' shares', [
                    'stock_order_id' => $order->id,
                    'symbol' => $symbol,
                    'quantity' => $quantity,
                    'price' => $price,
                    'realized_pnl' => $result['realized'],
                ]);
            }

            return redirect()
                ->route('stock-trading')
                ->with('status', 'Sold '.$quantity.' '.$symbol.' at $'.number_format($price, 2).'. Realized P&L $'.number_format($result['realized'], 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
        }

        $required = round($notional + $fee, 2);

        if (! $this->wallet->has($required)) {
            return redirect()
                ->route('stock-trading')
                ->with('error', 'Insufficient funds. This order requires $'.number_format($required, 2).' but your available balance is $'.number_format($this->wallet->balance(), 2).'.');
        }

        $this->wallet->debit($required);

        $position = $this->wallet->openStockPosition([
            'symbol' => $symbol,
            'quantity' => $quantity,
            'entry_price' => $price,
            'fee' => $fee,
        ]);

        if ($user) {
            $order = StockOrder::create([
                'user_id' => $user->id,
                'symbol' => $symbol,
                'side' => 'buy',
                'action' => 'open',
                'type' => $data['type'],
                'quantity' => $quantity,
                'price' => $price,
                'notional' => $notional,
                'fee' => $fee,
                'realized_pnl' => null,
                'position_id' => $position['id'],
                'status' => 'Filled',
            ]);

            $this->activities->log($user, 'stock.buy', 'Bought '.$quantity.' '.$symbol.' shares', [
                'stock_order_id' => $order->id,
                'symbol' => $symbol,
                'quantity' => $quantity,
                'price' => $price,
                'notional' => $notional,
                'position_id' => $position['id'],
            ]);
        }

        return redirect()
            ->route('stock-trading')
            ->with('status', 'Bought '.$quantity.' '.$symbol.' at $'.number_format($price, 2).'. Total $'.number_format($required, 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function closeStockPosition(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('close stock positions')) {
            return $response;
        }

        $data = $request->validate([
            'position_id' => ['required', 'string', 'max:50'],
            'quantity' => ['nullable', 'numeric', 'gt:0'],
        ]);

        $position = collect($this->wallet->stockPositions())
            ->firstWhere('id', $data['position_id']);

        if (! $position) {
            return redirect()
                ->route('stock-trading')
                ->with('error', 'That stock position is no longer open.');
        }

        $price = $this->stocks->price($position['symbol']);

        if (! $price) {
            return redirect()
                ->route('stock-trading')
                ->with('error', 'A current market price is unavailable for this stock.');
        }

        $result = $this->wallet->closeStockPosition(
            $data['position_id'],
            $price,
            isset($data['quantity']) ? (float) $data['quantity'] : null,
        );

        if (! $result) {
            return redirect()
                ->route('stock-trading')
                ->with('error', 'That stock position is no longer open.');
        }

        $user = $this->currentUser();

        if ($user) {
            StockOrder::create([
                'user_id' => $user->id,
                'symbol' => $result['position']['symbol'],
                'side' => 'sell',
                'action' => 'close',
                'type' => 'market',
                'quantity' => $result['quantity'],
                'price' => $price,
                'notional' => round($result['quantity'] * $price, 2),
                'fee' => round($result['quantity'] * $price * 0.0006, 2),
                'realized_pnl' => $result['realized'],
                'position_id' => $result['position']['id'],
                'status' => 'Closed',
            ]);

            $this->activities->log($user, 'stock.close', 'Closed a '.$result['position']['symbol'].' stock position', [
                'symbol' => $result['position']['symbol'],
                'quantity' => $result['quantity'],
                'exit_price' => $price,
                'realized_pnl' => $result['realized'],
                'position_id' => $result['position']['id'],
            ]);
        }

        return redirect()
            ->route('stock-trading')
            ->with('status', 'Stock position closed. Realized P&L $'.number_format($result['realized'], 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function trade()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $user = session('profitmasstradepro_user');

        return view('dashboard.trade', [
            'user' => $user,
            'available' => $this->wallet->balance(),
            'realizedPnl' => $this->wallet->realizedPnl(),
            'positions' => $this->wallet->positions(),
            'orders' => $this->tradeOrders(),
            'kycVerified' => $this->kycVerified(),
        ]);
    }

    public function storeTrade(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('place trades')) {
            return $response;
        }

        $data = $request->validate([
            'symbol' => ['required', 'string', 'in:BTC,ETH,SOL,BNB,XRP'],
            'market' => ['required', 'string', 'in:spot,futures'],
            'side' => ['required', 'string', 'in:buy,sell'],
            'type' => ['required', 'string', 'in:market,limit,stop'],
            'amount' => ['required', 'numeric', 'gt:0', 'max:100000000'],
            'price' => ['nullable', 'required_if:type,limit,stop', 'numeric', 'gt:0'],
            'reference_price' => ['nullable', 'numeric', 'gt:0'],
            'leverage' => ['nullable', 'integer', 'min:1', 'max:20'],
            'take_profit' => ['nullable', 'numeric', 'gt:0'],
            'stop_loss' => ['nullable', 'numeric', 'gt:0'],
        ]);

        $amount = (float) $data['amount'];
        $price = (float) ($data['price'] ?? $data['reference_price'] ?? 0);

        if ($price <= 0) {
            return redirect()
                ->route('trade')
                ->with('error', 'A valid market price is required before placing this order.');
        }

        $leverage = $data['market'] === 'futures' ? max(1, (int) ($data['leverage'] ?? 1)) : 1;
        $notional = $amount * $price;
        $fee = round($notional * 0.0006, 2);
        $isSpotSell = $data['market'] === 'spot' && $data['side'] === 'sell';
        $user = $this->currentUser();

        if ($isSpotSell) {
            $holdings = $this->wallet->openQuantity($data['symbol'], 'spot');

            if ($holdings + 0.00000001 < $amount) {
                return redirect()
                    ->route('trade')
                    ->with('error', 'You do not have enough '.$data['symbol'].' to sell. Available spot holdings: '.rtrim(rtrim(number_format($holdings, 8, '.', ''), '0'), '.').'.');
            }

            $result = $this->wallet->closeCryptoBySymbol($data['symbol'], 'spot', $amount, $price);

            if ($user) {
                $trade = Trade::create([
                    'user_id' => $user->id,
                    'symbol' => $data['symbol'],
                    'market' => $data['market'],
                    'side' => $data['side'],
                    'action' => 'close',
                    'type' => $data['type'],
                    'amount' => $amount,
                    'price' => $price,
                    'leverage' => 1,
                    'fee' => $fee,
                    'margin' => null,
                    'realized_pnl' => $result['realized'],
                    'position_id' => null,
                    'status' => 'Filled',
                ]);

                $this->activities->log($user, 'trade.close', 'Sold '.$amount.' '.$data['symbol'].' on the spot market', [
                    'trade_id' => $trade->id,
                    'symbol' => $data['symbol'],
                    'quantity' => $amount,
                    'price' => $price,
                    'realized_pnl' => $result['realized'],
                ]);
            }

            $trades = $request->session()->get('profitmasstradepro_trades', []);
            array_unshift($trades, [
                'date' => now()->format('Y-m-d H:i:s'),
                'symbol' => $data['symbol'],
                'market' => $data['market'],
                'side' => $data['side'],
                'type' => $data['type'],
                'amount' => $amount,
                'price' => $price,
                'leverage' => 1,
                'fee' => round($amount * $price * 0.0006, 2),
                'margin' => null,
                'realized_pnl' => $result['realized'],
                'take_profit' => isset($data['take_profit']) ? (float) $data['take_profit'] : null,
                'stop_loss' => isset($data['stop_loss']) ? (float) $data['stop_loss'] : null,
                'status' => 'Filled',
            ]);
            $request->session()->put('profitmasstradepro_trades', array_slice($trades, 0, 50));

            return redirect()
                ->route('trade')
                ->with('status', 'Sold '.$amount.' '.$data['symbol'].'. Realized P&L $'.number_format($result['realized'], 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
        }

        $margin = $data['market'] === 'futures' ? round($notional / $leverage, 2) : round($notional, 2);
        $required = round($margin + $fee, 2);

        if (! $this->wallet->has($required)) {
            return redirect()
                ->route('trade')
                ->with('error', 'Insufficient funds. This order requires $'.number_format($required, 2).' but your available balance is $'.number_format($this->wallet->balance(), 2).'.');
        }

        $this->wallet->debit($required);

        $direction = $data['market'] === 'futures' && $data['side'] === 'sell' ? 'short' : 'long';
        $position = $this->wallet->openCryptoPosition([
            'symbol' => $data['symbol'],
            'market' => $data['market'],
            'direction' => $direction,
            'quantity' => $amount,
            'entry_price' => $price,
            'leverage' => $leverage,
            'margin' => $margin,
            'fee' => $fee,
        ]);

        if ($user) {
            $trade = Trade::create([
                'user_id' => $user->id,
                'symbol' => $data['symbol'],
                'market' => $data['market'],
                'side' => $data['side'],
                'action' => 'open',
                'type' => $data['type'],
                'amount' => $amount,
                'price' => $price,
                'leverage' => $leverage,
                'fee' => $fee,
                'margin' => $margin,
                'realized_pnl' => null,
                'position_id' => $position['id'],
                'status' => 'Filled',
            ]);

            $this->activities->log($user, 'trade.open', 'Opened a '.$direction.' '.$data['symbol'].' '.$data['market'].' position', [
                'trade_id' => $trade->id,
                'symbol' => $data['symbol'],
                'side' => $data['side'],
                'market' => $data['market'],
                'quantity' => $amount,
                'price' => $price,
                'leverage' => $leverage,
                'margin' => $margin,
                'position_id' => $position['id'],
            ]);
        }

        $trades = $request->session()->get('profitmasstradepro_trades', []);
        array_unshift($trades, [
            'date' => now()->format('Y-m-d H:i:s'),
            'symbol' => $data['symbol'],
            'market' => $data['market'],
            'side' => $data['side'],
            'type' => $data['type'],
            'amount' => $amount,
            'price' => $price,
            'leverage' => $leverage,
            'fee' => $fee,
            'margin' => $margin,
            'realized_pnl' => null,
            'position_id' => $position['id'],
            'take_profit' => isset($data['take_profit']) ? (float) $data['take_profit'] : null,
            'stop_loss' => isset($data['stop_loss']) ? (float) $data['stop_loss'] : null,
            'status' => 'Filled',
        ]);

        $request->session()->put('profitmasstradepro_trades', array_slice($trades, 0, 50));

        return redirect()
            ->route('trade')
            ->with('status', ucfirst($direction).' position opened: '.$amount.' '.$data['symbol'].' at $'.number_format($price, 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function closeTradePosition(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('close trades')) {
            return $response;
        }

        $data = $request->validate([
            'position_id' => ['required', 'string', 'max:50'],
            'exit_price' => ['required', 'numeric', 'gt:0'],
            'quantity' => ['nullable', 'numeric', 'gt:0'],
        ]);

        $result = $this->wallet->closeCryptoPosition(
            $data['position_id'],
            (float) $data['exit_price'],
            isset($data['quantity']) ? (float) $data['quantity'] : null,
        );

        if (! $result) {
            return redirect()
                ->route('trade')
                ->with('error', 'That position is no longer open.');
        }

        $user = $this->currentUser();
        $position = $result['position'];

        if ($user) {
            $trade = Trade::create([
                'user_id' => $user->id,
                'symbol' => $position['symbol'],
                'market' => $position['market'],
                'side' => $position['direction'] === 'long' ? 'sell' : 'buy',
                'action' => 'close',
                'type' => 'market',
                'amount' => $result['quantity'],
                'price' => $result['exit_price'],
                'leverage' => $position['leverage'],
                'fee' => 0,
                'margin' => null,
                'realized_pnl' => $result['realized'],
                'position_id' => $position['id'],
                'status' => 'Closed',
            ]);

            $this->activities->log($user, 'trade.close', 'Closed a '.$position['symbol'].' '.$position['market'].' position', [
                'trade_id' => $trade->id,
                'symbol' => $position['symbol'],
                'quantity' => $result['quantity'],
                'exit_price' => $result['exit_price'],
                'realized_pnl' => $result['realized'],
                'position_id' => $position['id'],
            ]);
        }

        return redirect()
            ->route('trade')
            ->with('status', 'Position closed. Realized P&L $'.number_format($result['realized'], 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function options()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $user = session('profitmasstradepro_user');

        return view('dashboard.options', [
            'user' => $user,
            'available' => $this->wallet->balance(),
            'realizedPnl' => $this->wallet->realizedPnl(),
            'underlyings' => $this->optionUnderlyings(),
            'expiries' => $this->optionExpiries(),
            'positions' => $this->wallet->optionPositions(),
            'orders' => session('profitmasstradepro_option_orders', []),
            'kycVerified' => $this->kycVerified(),
        ]);
    }

    public function storeOptionOrder(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('place options orders')) {
            return $response;
        }

        $data = $request->validate([
            'underlying' => ['required', 'string', 'in:SPY,AAPL,NVDA,TSLA,MSFT,AMZN,META,GOOGL'],
            'type' => ['required', 'string', 'in:call,put'],
            'strike' => ['required', 'numeric', 'gt:0', 'max:100000'],
            'expiry' => ['required', 'date'],
            'premium' => ['required', 'numeric', 'gt:0', 'max:1000000'],
            'quantity' => ['required', 'integer', 'min:1', 'max:10000'],
        ]);

        $multiplier = 100;
        $cost = round($data['premium'] * $multiplier * $data['quantity'], 2);
        $fee = round(max(0.65 * $data['quantity'], $cost * 0.0006), 2);
        $required = round($cost + $fee, 2);

        if (! $this->wallet->has($required)) {
            return redirect()
                ->route('options')
                ->with('error', 'Insufficient funds. This option order requires $'.number_format($required, 2).' but your available balance is $'.number_format($this->wallet->balance(), 2).'.');
        }

        $this->wallet->debit($required);

        $position = $this->wallet->openOptionPosition([
            'underlying' => $data['underlying'],
            'type' => $data['type'],
            'strike' => $data['strike'],
            'expiry' => $data['expiry'],
            'quantity' => $data['quantity'],
            'entry_premium' => $data['premium'],
            'multiplier' => $multiplier,
            'fee' => $fee,
        ]);

        $user = $this->currentUser();

        if ($user) {
            $order = OptionOrder::create([
                'user_id' => $user->id,
                'underlying' => $data['underlying'],
                'side' => 'buy',
                'type' => $data['type'],
                'action' => 'open',
                'strike' => $data['strike'],
                'expiry' => $data['expiry'],
                'premium' => $data['premium'],
                'quantity' => $data['quantity'],
                'multiplier' => $multiplier,
                'cost' => $cost,
                'fee' => $fee,
                'total' => $required,
                'realized_pnl' => null,
                'position_id' => $position['id'],
                'status' => 'Filled',
            ]);

            $this->activities->log($user, 'option.open', 'Bought '.$data['quantity'].' '.$data['underlying'].' '.strtoupper($data['type']).' option contracts', [
                'option_order_id' => $order->id,
                'underlying' => $data['underlying'],
                'type' => $data['type'],
                'strike' => (float) $data['strike'],
                'expiry' => $data['expiry'],
                'quantity' => (int) $data['quantity'],
                'total' => $required,
                'position_id' => $position['id'],
            ]);
        }

        $orders = $request->session()->get('profitmasstradepro_option_orders', []);
        array_unshift($orders, [
            'date' => now()->format('Y-m-d H:i:s'),
            'side' => 'buy',
            'underlying' => $data['underlying'],
            'type' => $data['type'],
            'strike' => (float) $data['strike'],
            'expiry' => $data['expiry'],
            'premium' => (float) $data['premium'],
            'quantity' => (int) $data['quantity'],
            'multiplier' => $multiplier,
            'cost' => $cost,
            'fee' => $fee,
            'total' => $required,
            'realized_pnl' => null,
            'position_id' => $position['id'],
            'status' => 'Filled',
        ]);

        $request->session()->put('profitmasstradepro_option_orders', array_slice($orders, 0, 50));

        return redirect()
            ->route('options')
            ->with('status', 'Option filled: BUY '.$data['quantity'].' '.$data['underlying'].' $'.$data['strike'].' '.strtoupper($data['type']).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function closeOptionPosition(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('close options positions')) {
            return $response;
        }

        $data = $request->validate([
            'position_id' => ['required', 'string', 'max:50'],
            'mark' => ['required', 'numeric', 'gt:0'],
            'quantity' => ['nullable', 'integer', 'min:1'],
        ]);

        $result = $this->wallet->closeOptionPosition(
            $data['position_id'],
            (float) $data['mark'],
            isset($data['quantity']) ? (int) $data['quantity'] : null,
        );

        if (! $result) {
            return redirect()
                ->route('options')
                ->with('error', 'That option position is no longer open.');
        }

        $position = $result['position'];
        $proceeds = $result['payout'];
        $closeFee = round(max(0.65 * $result['quantity'], (float) $result['mark'] * (int) $position['multiplier'] * (int) $result['quantity'] * 0.0006), 2);
        $user = $this->currentUser();

        if ($user) {
            $order = OptionOrder::create([
                'user_id' => $user->id,
                'underlying' => $position['underlying'],
                'side' => 'sell',
                'type' => $position['type'],
                'action' => 'close',
                'strike' => $position['strike'],
                'expiry' => $position['expiry'],
                'premium' => $result['mark'],
                'quantity' => $result['quantity'],
                'multiplier' => $position['multiplier'],
                'cost' => round((float) $result['mark'] * (int) $position['multiplier'] * (int) $result['quantity'], 2),
                'fee' => $closeFee,
                'total' => $proceeds,
                'realized_pnl' => $result['realized'],
                'position_id' => $position['id'],
                'status' => 'Filled',
            ]);

            $this->activities->log($user, 'option.close', 'Closed '.$result['quantity'].' '.$position['underlying'].' '.strtoupper($position['type']).' option contracts', [
                'option_order_id' => $order->id,
                'underlying' => $position['underlying'],
                'type' => $position['type'],
                'quantity' => (int) $result['quantity'],
                'mark' => $result['mark'],
                'realized_pnl' => $result['realized'],
                'position_id' => $position['id'],
            ]);
        }

        $orders = $request->session()->get('profitmasstradepro_option_orders', []);
        array_unshift($orders, [
            'date' => now()->format('Y-m-d H:i:s'),
            'side' => 'sell',
            'underlying' => $position['underlying'],
            'type' => $position['type'],
            'strike' => (float) $position['strike'],
            'expiry' => $position['expiry'],
            'premium' => (float) $result['mark'],
            'quantity' => (int) $result['quantity'],
            'multiplier' => (int) $position['multiplier'],
            'cost' => round((float) $result['mark'] * (int) $position['multiplier'] * (int) $result['quantity'], 2),
            'fee' => 0,
            'total' => $proceeds,
            'realized_pnl' => $result['realized'],
            'position_id' => $position['id'],
            'status' => 'Filled',
        ]);

        $request->session()->put('profitmasstradepro_option_orders', array_slice($orders, 0, 50));

        return redirect()
            ->route('options')
            ->with('status', 'Option position closed. Realized P&L $'.number_format($result['realized'], 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function transactions(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $user = $this->currentUser();

        $deposits = $user
            ? $user->deposits()->latest()->get()->map(fn (Deposit $deposit) => [
                'date' => $deposit->created_at->format('Y-m-d H:i:s'),
                'method' => $deposit->method,
                'amount' => (float) $deposit->amount,
                'status' => match ($deposit->status) {
                    'Pending' => 'Confirming',
                    'Approved' => 'Confirmed',
                    default => $deposit->status,
                },
            ])->all()
            : session('profitmasstradepro_deposits', []);

        $withdrawals = $user
            ? $user->withdrawals()->latest()->get()->map(fn (Withdrawal $withdrawal) => [
                'date' => $withdrawal->created_at->format('Y-m-d H:i:s'),
                'method' => $withdrawal->method,
                'wallet' => $withdrawal->wallet_address,
                'network' => $withdrawal->network,
                'amount' => (float) $withdrawal->amount,
                'status' => match ($withdrawal->status) {
                    'Pending' => 'Processing',
                    'Approved' => 'Completed',
                    default => $withdrawal->status,
                },
            ])->all()
            : session('profitmasstradepro_withdrawals', []);

        $investments = $user
            ? $user->investments()->latest()->get()->map(fn (Investment $investment) => [
                'date' => $investment->created_at->format('Y-m-d H:i:s'),
                'plan' => $investment->plan_name,
                'amount' => (float) $investment->amount,
                'status' => $investment->status,
            ])->all()
            : session('profitmasstradepro_investments', []);

        return view('dashboard.transactions', [
            'user' => session('profitmasstradepro_user'),
            'tab' => $request->route('tab', 'deposits'),
            'deposits' => $deposits,
            'withdrawals' => $withdrawals,
            'investments' => $investments,
            'earnings' => $this->earningsFor($user),
        ]);
    }

    private function earningsFor(?User $user): array
    {
        if (! $user) {
            return session('profitmasstradepro_earnings', []);
        }

        $trades = $user->trades()
            ->whereNotNull('realized_pnl')
            ->latest()
            ->get()
            ->map(fn (Trade $trade) => [
                'date' => $trade->created_at->format('Y-m-d H:i:s'),
                'source' => $trade->symbol.' '.$trade->market.' position closed',
                'amount' => (float) $trade->realized_pnl,
                'status' => $this->earningStatus((float) $trade->realized_pnl),
                'sort_at' => $trade->created_at,
            ]);

        $options = $user->optionOrders()
            ->whereNotNull('realized_pnl')
            ->latest()
            ->get()
            ->map(fn (OptionOrder $order) => [
                'date' => $order->created_at->format('Y-m-d H:i:s'),
                'source' => $order->underlying.' $'.number_format((float) $order->strike, 2).' '.strtoupper($order->type).' option closed',
                'amount' => (float) $order->realized_pnl,
                'status' => $this->earningStatus((float) $order->realized_pnl),
                'sort_at' => $order->created_at,
            ]);

        $adjustments = $user->accountAdjustments()
            ->whereIn('type', ['profit', 'loss', 'reverse_profit'])
            ->latest()
            ->get()
            ->map(function (AccountAdjustment $adjustment) {
                $amount = in_array($adjustment->type, ['loss', 'reverse_profit'], true)
                    ? -(float) $adjustment->amount
                    : (float) $adjustment->amount;

                return [
                    'date' => $adjustment->created_at->format('Y-m-d H:i:s'),
                    'source' => match ($adjustment->type) {
                        'profit' => 'Made profit',
                        'loss' => 'Encountered a loss',
                        default => 'Profit reversal',
                    },
                    'amount' => $amount,
                    'status' => $adjustment->type === 'reverse_profit'
                        ? 'Profit reversal'
                        : $this->earningStatus($amount),
                    'sort_at' => $adjustment->created_at,
                ];
            });

        return $trades
            ->concat($options)
            ->concat($adjustments)
            ->sortByDesc('sort_at')
            ->values()
            ->map(function (array $earning) {
                unset($earning['sort_at']);

                return $earning;
            })
            ->all();
    }

    private function earningStatus(float $amount): string
    {
        return match (true) {
            $amount > 0 => 'Profit',
            $amount < 0 => 'Loss',
            default => 'Break-even',
        };
    }

    public function kycStatus()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $user = $this->currentUser();

        return view('dashboard.kyc-status', [
            'user' => session('profitmasstradepro_user'),
            'kyc' => $this->kycFor($user),
        ]);
    }

    public function kycForm()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $user = $this->currentUser();

        if ($user && $user->kyc_status === 'verified') {
            return redirect()
                ->route('kyc.status')
                ->with('status', 'Your KYC is already verified.');
        }

        return view('dashboard.kyc-form', [
            'user' => session('profitmasstradepro_user'),
            'kyc' => $this->kycFor($user),
        ]);
    }

    public function submitKyc(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $data = $request->validate([
            'legal_name' => ['required', 'string', 'max:150'],
            'date_of_birth' => ['required', 'date', 'before:today', 'after:1900-01-01'],
            'nationality' => ['required', 'string', 'max:100'],
            'occupation' => ['required', 'string', 'max:100'],
            'source_of_funds' => ['required', 'string', Rule::in(['Salary', 'Business income', 'Investments', 'Savings', 'Family support', 'Other'])],
            'address_line1' => ['required', 'string', 'max:255'],
            'address_line2' => ['nullable', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:100'],
            'state' => ['required', 'string', 'max:100'],
            'postal_code' => ['required', 'string', 'max:20'],
            'kyc_country' => ['required', 'string', 'max:100'],
            'document_type' => ['required', 'string', 'in:passport,drivers_license,national_id'],
            'document_number' => ['required', 'string', 'max:100'],
            'document_expiry' => ['required', 'date', 'after:today'],
            'document_front' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
            'document_back' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'date_of_birth.before' => 'Enter a valid date of birth.',
            'date_of_birth.after' => 'Enter a valid date of birth.',
            'document_expiry.after' => 'Your identity document must not be expired.',
        ]);

        $details = [
            'legal_name' => $data['legal_name'],
            'date_of_birth' => $data['date_of_birth'],
            'nationality' => $data['nationality'],
            'occupation' => $data['occupation'],
            'source_of_funds' => $data['source_of_funds'],
            'address_line1' => $data['address_line1'],
            'address_line2' => $data['address_line2'] ?? null,
            'city' => $data['city'],
            'state' => $data['state'],
            'postal_code' => $data['postal_code'],
            'kyc_country' => $data['kyc_country'],
            'document_number' => $data['document_number'],
            'document_expiry' => $data['document_expiry'],
        ];

        $user = $this->currentUser();

        if ($user) {
            $user->update([
                ...$details,
                'kyc_status' => 'pending',
                'kyc_document_type' => $data['document_type'],
                'kyc_submitted_at' => now(),
                'kyc_approved_at' => null,
            ]);

            $this->syncKycSession($user->refresh());

            $this->activities->log($user, 'kyc.submit', 'Submitted KYC documents for review', [
                'document_type' => $data['document_type'],
            ]);
        } else {
            $request->session()->put('profitmasstradepro_kyc', [
                ...$details,
                'status' => 'pending',
                'document_type' => $data['document_type'],
                'submitted_at' => now()->format('Y-m-d H:i'),
            ]);
        }

        return redirect()
            ->route('kyc.status')
            ->with('status', 'Your KYC documents were submitted for review.');
    }

    public function profile()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $user = session('profitmasstradepro_user');

        return view('dashboard.profile', [
            'user' => $user,
            'referralCode' => strtoupper(substr(md5($user['email']), 0, 8)),
        ]);
    }

    public function updateProfile(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'country' => ['required', 'string', 'max:100'],
        ]);

        $user = session('profitmasstradepro_user');
        $user['name'] = $data['name'];
        $user['country'] = $data['country'];

        $request->session()->put('profitmasstradepro_user', $user);

        $record = User::where('email', $user['email'])->first();
        $record?->update([
            'name' => $data['name'],
            'country' => $data['country'],
        ]);

        $this->activities->log($record, 'profile.update', 'Updated their profile details', [
            'name' => $data['name'],
            'country' => $data['country'],
        ]);

        return redirect()
            ->route('profile')
            ->with('status', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $data = $request->validate([
            'current_password' => ['required', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        $user = session('profitmasstradepro_user');
        $record = User::where('email', $user['email'])->first();

        if (! $record) {
            throw ValidationException::withMessages([
                'current_password' => 'Password changes are only available for registered accounts.',
            ]);
        }

        if (! Hash::check($data['current_password'], $record->password)) {
            throw ValidationException::withMessages([
                'current_password' => 'The current password is incorrect.',
            ]);
        }

        $record->update([
            'password' => $data['password'],
        ]);

        $this->activities->log($record, 'password.update', 'Changed their account password');

        return redirect()
            ->route('profile')
            ->with('status', 'Password updated successfully.');
    }

    private function optionUnderlyings(): array
    {
        return [
            ['symbol' => 'SPY', 'name' => 'SPDR S&P 500 ETF', 'price' => 572.40, 'iv' => 0.16, 'color' => '#2f6b4f'],
            ['symbol' => 'AAPL', 'name' => 'Apple Inc.', 'price' => 231.65, 'iv' => 0.28, 'color' => '#4b5563'],
            ['symbol' => 'NVDA', 'name' => 'NVIDIA Corp.', 'price' => 138.42, 'iv' => 0.48, 'color' => '#5b8c2a'],
            ['symbol' => 'TSLA', 'name' => 'Tesla Inc.', 'price' => 262.18, 'iv' => 0.55, 'color' => '#b3261e'],
            ['symbol' => 'MSFT', 'name' => 'Microsoft Corp.', 'price' => 428.75, 'iv' => 0.24, 'color' => '#2563a8'],
            ['symbol' => 'AMZN', 'name' => 'Amazon.com Inc.', 'price' => 198.34, 'iv' => 0.30, 'color' => '#b7791f'],
            ['symbol' => 'META', 'name' => 'Meta Platforms Inc.', 'price' => 592.10, 'iv' => 0.38, 'color' => '#2563eb'],
            ['symbol' => 'GOOGL', 'name' => 'Alphabet Inc.', 'price' => 176.55, 'iv' => 0.27, 'color' => '#c2410c'],
        ];
    }

    private function optionExpiries(): array
    {
        $today = now()->startOfDay();
        $daysUntilFriday = (5 - $today->dayOfWeek + 7) % 7;
        $firstExpiry = $today->copy()->addDays($daysUntilFriday);

        return collect(range(0, 5))
            ->map(function (int $week) use ($today, $firstExpiry) {
                $date = $firstExpiry->copy()->addWeeks($week);

                return [
                    'date' => $date->format('Y-m-d'),
                    'label' => $date->format('M j'),
                    'dte' => max(0, abs((int) $today->diffInDays($date))),
                ];
            })
            ->all();
    }

    private function currentUser(): ?User
    {
        $email = session('profitmasstradepro_user.email');

        return $email ? User::where('email', $email)->first() : null;
    }

    private function withdrawConfirmed(): bool
    {
        $confirmedAt = (int) session('profitmasstradepro_withdraw_confirmed_at', 0);

        return $confirmedAt > 0 && (now()->timestamp - $confirmedAt) <= 1800;
    }

    private function stockHoldings(array $positions, Collection $quotes): array
    {
        return collect($positions)
            ->map(function (array $position) use ($quotes) {
                $quote = $quotes->get($position['symbol']);
                $price = (float) ($quote['price'] ?? $position['entry_price']);
                $quantity = (float) $position['quantity'];
                $costBasis = round($quantity * (float) $position['entry_price'], 2);
                $marketValue = round($quantity * $price, 2);
                $unrealized = round($marketValue - $costBasis, 2);

                return [
                    ...$position,
                    'name' => $quote['name'] ?? $position['symbol'],
                    'exchange' => $quote['exchange'] ?? 'NASDAQ',
                    'color' => $quote['color'] ?? '#256A46',
                    'price' => $price,
                    'change' => (float) ($quote['change'] ?? 0),
                    'change_percent' => (float) ($quote['change_percent'] ?? 0),
                    'cost_basis' => $costBasis,
                    'market_value' => $marketValue,
                    'unrealized_pnl' => $unrealized,
                    'unrealized_percent' => $costBasis > 0 ? round(($unrealized / $costBasis) * 100, 2) : 0.0,
                ];
            })
            ->values()
            ->all();
    }

    private function stockOrders(): array
    {
        $user = $this->currentUser();

        if (! $user) {
            return [];
        }

        return $user->stockOrders()
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn (StockOrder $order) => [
                'id' => $order->id,
                'date' => $order->created_at->format('Y-m-d H:i:s'),
                'symbol' => $order->symbol,
                'side' => $order->side,
                'action' => $order->action,
                'type' => $order->type,
                'quantity' => (float) $order->quantity,
                'price' => (float) $order->price,
                'notional' => (float) $order->notional,
                'fee' => (float) $order->fee,
                'realized_pnl' => $order->realized_pnl !== null ? (float) $order->realized_pnl : null,
                'status' => $order->status,
            ])
            ->all();
    }

    private function tradeOrders(): array
    {
        $user = $this->currentUser();

        if (! $user) {
            return session('profitmasstradepro_trades', []);
        }

        return $user->trades()
            ->latest()
            ->limit(50)
            ->get()
            ->map(fn (Trade $trade) => [
                'date' => $trade->created_at->format('Y-m-d H:i:s'),
                'symbol' => $trade->symbol,
                'side' => $trade->side,
                'market' => $trade->market,
                'type' => $trade->type,
                'amount' => (float) $trade->amount,
                'price' => (float) $trade->price,
                'status' => $trade->status,
            ])
            ->all();
    }

    private function kycFor(?User $user): array
    {
        if (! $user) {
            return session('profitmasstradepro_kyc', ['status' => 'not_submitted']);
        }

        return $user->kycSummary();
    }

    private function syncKycSession(User $user): void
    {
        session(['profitmasstradepro_kyc' => $this->kycFor($user)]);
    }

    private function kycVerified(): bool
    {
        return session('profitmasstradepro_kyc.status', 'not_submitted') === 'verified';
    }

    private function requireVerifiedKyc(string $action)
    {
        $user = $this->currentUser();

        if (! $user || $user->kyc_status !== 'verified') {
            return redirect()
                ->route('kyc.status')
                ->with('error', "Complete KYC verification before you can {$action}.");
        }

        return null;
    }

    private function guard()
    {
        if (! session('profitmasstradepro_user')) {
            return redirect()->route('login');
        }

        if (! session('onboarding.completed')) {
            return redirect()->route('onboarding');
        }

        $user = $this->currentUser();

        if (! $user) {
            session()->forget(['profitmasstradepro_user', 'profitmasstradepro_kyc', 'onboarding.completed']);

            return redirect()
                ->route('login')
                ->with('error', 'Your account is no longer available. Please sign in again.');
        }

        if ($user->suspended_at) {
            session()->forget(['profitmasstradepro_user', 'profitmasstradepro_kyc', 'onboarding.completed']);

            return redirect()
                ->route('login')
                ->with('error', 'Your account has been suspended. Please contact support.');
        }

        if ($user) {
            $this->syncKycSession($user);
            $this->celebrateKycIfNeeded($user);
        }

        return null;
    }

    private function celebrateKycIfNeeded(User $user): void
    {
        if ($user->kyc_status !== 'verified' || $user->kyc_celebrated_at) {
            return;
        }

        $user->forceFill(['kyc_celebrated_at' => now()])->save();

        session()->flash('kyc_approved_confetti', true);
    }
}
