<?php

namespace App\Http\Controllers;

use App\Models\User;

class DashboardController extends Controller
{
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

        return view('dashboard', [
            'user' => $user,
            'tradeType' => session('onboarding.trade_type', 'Forex'),
            'amount' => (float) session('onboarding.amount', 0),
            'referralCode' => strtoupper(substr(md5($user['email']), 0, 8)),
        ]);
    }
}
