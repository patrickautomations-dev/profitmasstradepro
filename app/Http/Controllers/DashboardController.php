<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\TradingWallet;

class DashboardController extends Controller
{
    public function __construct(private readonly TradingWallet $wallet) {}

    public function index()
    {
        if (! session('profitmasstradepro_user')) {
            return redirect()->route('login');
        }

        if (! session('onboarding.completed')) {
            return redirect()->route('onboarding');
        }

        $user = session('profitmasstradepro_user');
        $record = User::where('email', $user['email'])->first();

        if (! $record) {
            session()->forget(['profitmasstradepro_user', 'profitmasstradepro_kyc', 'onboarding.completed']);

            return redirect()
                ->route('login')
                ->with('error', 'Your account is no longer available. Please sign in again.');
        }

        if ($record->suspended_at) {
            session()->forget(['profitmasstradepro_user', 'profitmasstradepro_kyc', 'onboarding.completed']);

            return redirect()
                ->route('login')
                ->with('error', 'Your account has been suspended. Please contact support.');
        }

        if ($record) {
            session(['profitmasstradepro_kyc' => $record->kycSummary()]);

            if ($record->kyc_status === 'verified' && ! $record->kyc_celebrated_at) {
                $record->forceFill(['kyc_celebrated_at' => now()])->save();
                session()->flash('kyc_approved_confetti', true);
            }
        }

        $lastDeposit = $record?->deposits()->latest()->first();
        $lastWithdrawal = $record?->withdrawals()->latest()->first();

        return view('dashboard', [
            'user' => $user,
            'tradeType' => session('onboarding.trade_type', 'Forex'),
            'amount' => (float) session('onboarding.amount', 0),
            'referralCode' => strtoupper(substr(md5($user['email']), 0, 8)),
            'available' => $this->wallet->balance(),
            'realizedPnl' => $this->wallet->realizedPnl(),
            'openPositions' => count($this->wallet->positions()) + count($this->wallet->optionPositions()) + count($this->wallet->stockPositions()),
            'lastDeposit' => $lastDeposit ? [
                'amount' => (float) $lastDeposit->amount,
                'status' => $lastDeposit->status,
                'date' => $lastDeposit->created_at->format('Y-m-d H:i:s'),
            ] : null,
            'lastWithdrawal' => $lastWithdrawal ? [
                'amount' => (float) $lastWithdrawal->amount,
                'status' => $lastWithdrawal->status,
                'date' => $lastWithdrawal->created_at->format('Y-m-d H:i:s'),
            ] : null,
        ]);
    }
}
