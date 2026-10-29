<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TradingWallet;

class DashboardController extends Controller
{
    public function __construct(private readonly TradingWallet $wallet) {}

    public function index()
    {
        if (! session('orbitx_user')) {
            return redirect()->route('login');
        }

        if (! session('onboarding.completed')) {
            return redirect()->route('onboarding');
        }

        $user = session('orbitx_user');
        $record = User::where('email', $user['email'])->first();

        if ($record) {
            session(['orbitx_kyc' => $record->kycSummary()]);
        }

        $deposits = session('orbitx_deposits', []);
        $withdrawals = session('orbitx_withdrawals', []);

        return view('dashboard', [
            'user' => $user,
            'tradeType' => session('onboarding.trade_type', 'Forex'),
            'amount' => (float) session('onboarding.amount', 0),
            'referralCode' => strtoupper(substr(md5($user['email']), 0, 8)),
            'available' => $this->wallet->balance(),
            'realizedPnl' => $this->wallet->realizedPnl(),
            'openPositions' => count($this->wallet->positions()) + count($this->wallet->optionPositions()),
            'lastDeposit' => $deposits[0] ?? null,
            'lastWithdrawal' => $withdrawals[0] ?? null,
        ]);
    }
}
