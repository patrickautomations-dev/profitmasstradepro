<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OnboardingController extends Controller
{
    private array $tradeTypes = [
        'Forex' => 'repeat',
        'Shares' => 'chart-line',
        'Indices' => 'bar-chart-3',
        'Crypto' => 'bitcoin',
        'Metals' => 'gem',
        'Energies' => 'fuel',
        'Futures' => 'clock',
    ];

    public function show()
    {
        if (! session('profitmasstradepro_user')) {
            return redirect()->route('login');
        }

        if (session('onboarding.completed')) {
            return redirect()->route('dashboard');
        }

        return view('onboarding', [
            'step' => session('onboarding.trade_type') ? 2 : 1,
            'tradeTypes' => $this->tradeTypes,
            'tradeType' => session('onboarding.trade_type'),
        ]);
    }

    public function saveTrade(Request $request)
    {
        if (! session('profitmasstradepro_user')) {
            return redirect()->route('login');
        }

        $data = $request->validate([
            'trade_type' => ['required', 'string', 'in:'.implode(',', array_keys($this->tradeTypes))],
        ]);

        $request->session()->put('onboarding.trade_type', $data['trade_type']);
        $request->session()->forget(['onboarding.amount', 'onboarding.completed']);

        return redirect()->route('onboarding');
    }

    public function saveAmount(Request $request)
    {
        if (! session('profitmasstradepro_user')) {
            return redirect()->route('login');
        }

        if (! session('onboarding.trade_type')) {
            return redirect()->route('onboarding');
        }

        $data = $request->validate([
            'amount' => ['required', 'numeric', 'min:3000'],
        ], [
            'amount.required' => 'Please enter the amount you intend to invest.',
            'amount.numeric' => 'Please enter a valid investment amount.',
            'amount.min' => 'The minimum deposit for trading with Profit Mass Trade Pro is $3,000.',
        ]);

        $request->session()->put('onboarding.amount', (float) $data['amount']);
        $request->session()->put('onboarding.completed', true);

        return redirect()->route('dashboard');
    }

    public function back(Request $request)
    {
        $request->session()->forget([
            'onboarding.trade_type',
            'onboarding.amount',
            'onboarding.completed',
        ]);

        return redirect()->route('onboarding');
    }
}
