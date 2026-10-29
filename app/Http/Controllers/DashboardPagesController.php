<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TradingWallet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DashboardPagesController extends Controller
{
    public function __construct(private readonly TradingWallet $wallet) {}

    public function deposit()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return view('dashboard.deposit', [
            'user' => session('orbitx_user'),
        ]);
    }

    public function storeDeposit(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $data = $request->validate([
            'method' => ['required', 'string', 'in:BTC,XRPL,ETH,USDT,USDT_ERC20,SOL'],
            'amount' => ['required', 'numeric', 'min:3000', 'max:100000'],
            'proof' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'amount.min' => 'The minimum deposit is $3,000.',
            'amount.max' => 'The maximum deposit is $100,000.',
        ]);

        $amount = (float) $data['amount'];
        $this->wallet->credit($amount);

        $deposits = $request->session()->get('orbitx_deposits', []);
        array_unshift($deposits, [
            'date' => now()->format('Y-m-d H:i:s'),
            'method' => $data['method'],
            'amount' => $amount,
            'status' => 'Credited',
        ]);
        $request->session()->put('orbitx_deposits', $deposits);

        return redirect()
            ->route('transactions.deposits')
            ->with('status', 'Deposit of $'.number_format($amount, 2).' credited. Your available balance is now $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function withdraw()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('withdraw funds')) {
            return $response;
        }

        return view('dashboard.withdraw', [
            'user' => session('orbitx_user'),
            'available' => $this->wallet->balance(),
        ]);
    }

    public function storeWithdrawal(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('withdraw funds')) {
            return $response;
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
                ->route('withdraw')
                ->with('error', 'Insufficient funds. Your available balance is $'.number_format($this->wallet->balance(), 2).'.');
        }

        $this->wallet->debit($amount);

        $withdrawals = $request->session()->get('orbitx_withdrawals', []);
        array_unshift($withdrawals, [
            'date' => now()->format('Y-m-d H:i:s'),
            'method' => $data['method'],
            'wallet' => $data['wallet_address'],
            'network' => $data['network'],
            'amount' => $amount,
            'status' => 'Pending',
        ]);
        $request->session()->put('orbitx_withdrawals', $withdrawals);

        return redirect()
            ->route('transactions.withdrawals')
            ->with('status', 'Withdrawal request submitted. $'.number_format($amount, 2).' has been reserved from your available balance.');
    }

    public function buyCrypto()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('buy crypto')) {
            return $response;
        }

        return view('dashboard.buy-crypto', [
            'user' => session('orbitx_user'),
        ]);
    }

    public function stockTrading()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('access stock trading')) {
            return $response;
        }

        return view('dashboard.stock-trading', [
            'user' => session('orbitx_user'),
        ]);
    }

    public function trade()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('access the trading terminal')) {
            return $response;
        }

        $user = session('orbitx_user');

        return view('dashboard.trade', [
            'user' => $user,
            'available' => $this->wallet->balance(),
            'realizedPnl' => $this->wallet->realizedPnl(),
            'positions' => $this->wallet->positions(),
            'orders' => session('orbitx_trades', []),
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

        if ($isSpotSell) {
            $holdings = $this->wallet->openQuantity($data['symbol'], 'spot');

            if ($holdings + 0.00000001 < $amount) {
                return redirect()
                    ->route('trade')
                    ->with('error', 'You do not have enough '.$data['symbol'].' to sell. Available spot holdings: '.rtrim(rtrim(number_format($holdings, 8, '.', ''), '0'), '.').'.');
            }

            $result = $this->wallet->closeCryptoBySymbol($data['symbol'], 'spot', $amount, $price);

            $trades = $request->session()->get('orbitx_trades', []);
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
            $request->session()->put('orbitx_trades', array_slice($trades, 0, 50));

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

        $trades = $request->session()->get('orbitx_trades', []);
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

        $request->session()->put('orbitx_trades', array_slice($trades, 0, 50));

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

        return redirect()
            ->route('trade')
            ->with('status', 'Position closed. Realized P&L $'.number_format($result['realized'], 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function options()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        if ($response = $this->requireVerifiedKyc('access options trading')) {
            return $response;
        }

        $user = session('orbitx_user');

        return view('dashboard.options', [
            'user' => $user,
            'available' => $this->wallet->balance(),
            'realizedPnl' => $this->wallet->realizedPnl(),
            'underlyings' => $this->optionUnderlyings(),
            'expiries' => $this->optionExpiries(),
            'positions' => $this->wallet->optionPositions(),
            'orders' => session('orbitx_option_orders', []),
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

        $orders = $request->session()->get('orbitx_option_orders', []);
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

        $request->session()->put('orbitx_option_orders', array_slice($orders, 0, 50));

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
        $orders = $request->session()->get('orbitx_option_orders', []);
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

        $request->session()->put('orbitx_option_orders', array_slice($orders, 0, 50));

        return redirect()
            ->route('options')
            ->with('status', 'Option position closed. Realized P&L $'.number_format($result['realized'], 2).'. Available balance $'.number_format($this->wallet->balance(), 2).'.');
    }

    public function transactions(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        return view('dashboard.transactions', [
            'user' => session('orbitx_user'),
            'tab' => $request->route('tab', 'deposits'),
            'deposits' => session('orbitx_deposits', []),
            'withdrawals' => session('orbitx_withdrawals', []),
            'investments' => session('orbitx_investments', []),
            'earnings' => session('orbitx_earnings', []),
        ]);
    }

    public function kycStatus()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $user = $this->currentUser();

        return view('dashboard.kyc-status', [
            'user' => session('orbitx_user'),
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
            'user' => session('orbitx_user'),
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
        } else {
            $request->session()->put('orbitx_kyc', [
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

    public function approveKyc(Request $request)
    {
        if ($response = $this->guard()) {
            return $response;
        }

        abort_unless(app()->environment('local'), 404);

        $user = $this->currentUser();

        if (! $user || $user->kyc_status !== 'pending') {
            return redirect()
                ->route('kyc.status')
                ->with('error', 'Submit your KYC documents before requesting approval.');
        }

        $user->update([
            'kyc_status' => 'verified',
            'kyc_approved_at' => now(),
        ]);

        $this->syncKycSession($user->refresh());

        return redirect()
            ->route('kyc.status')
            ->with('status', 'KYC approved. Trading, investing, and withdrawals are now unlocked.');
    }

    public function profile()
    {
        if ($response = $this->guard()) {
            return $response;
        }

        $user = session('orbitx_user');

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

        $user = session('orbitx_user');
        $user['name'] = $data['name'];
        $user['country'] = $data['country'];

        $request->session()->put('orbitx_user', $user);

        User::where('email', $user['email'])->update([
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

        $user = session('orbitx_user');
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
        $email = session('orbitx_user.email');

        return $email ? User::where('email', $email)->first() : null;
    }

    private function kycFor(?User $user): array
    {
        if (! $user) {
            return session('orbitx_kyc', ['status' => 'not_submitted']);
        }

        return $user->kycSummary();
    }

    private function syncKycSession(User $user): void
    {
        session(['orbitx_kyc' => $this->kycFor($user)]);
    }

    private function requireVerifiedKyc(string $action)
    {
        $user = $this->currentUser();

        if (! $user || $user->kyc_status !== 'verified') {
            return redirect()
                ->route('kyc.status')
                ->with('error', "Complete KYC verification and wait for approval before you can {$action}.");
        }

        return null;
    }

    private function guard()
    {
        if (! session('orbitx_user')) {
            return redirect()->route('login');
        }

        if (! session('onboarding.completed')) {
            return redirect()->route('onboarding');
        }

        $user = $this->currentUser();

        if ($user) {
            $this->syncKycSession($user);
        }

        return null;
    }
}
