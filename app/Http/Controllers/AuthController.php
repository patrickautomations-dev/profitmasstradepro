<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function __construct(private readonly ActivityLogger $activities) {}

    public function signIn(Request $request)
    {
        $data = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', Str::lower($data['email']))->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => 'These credentials do not match our records.',
            ]);
        }

        if ($user->suspended_at) {
            throw ValidationException::withMessages([
                'email' => 'Invalid Credentials. Please contact support.',
            ]);
        }

        $request->session()->put('profitmasstradepro_user', [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'country' => $user->country,
        ]);

        $request->session()->put('profitmasstradepro_kyc', $user->kycSummary());

        $request->session()->forget([
            'onboarding.trade_type',
            'onboarding.amount',
            'profitmasstradepro_wallet_balance',
            'profitmasstradepro_positions',
            'profitmasstradepro_option_positions',
            'profitmasstradepro_positions_restored',
            'profitmasstradepro_option_positions_restored',
            'profitmasstradepro_realized_pnl',
            'profitmasstradepro_trades',
            'profitmasstradepro_option_orders',
            'profitmasstradepro_admin',
            'profitmasstradepro_withdraw_confirmed_at',
        ]);

        $request->session()->put('onboarding.completed', true);

        $this->activities->log($user, 'auth.login', 'Signed in to the dashboard');

        return redirect()->route('dashboard');
    }

    public function signUp(Request $request)
    {
        $request->merge([
            'email' => Str::lower((string) $request->input('email')),
        ]);

        $data = $request->validate([
            'first_name' => ['required', 'string', 'max:50'],
            'last_name' => ['required', 'string', 'max:50'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')],
            'country' => ['required', 'string', 'max:100'],
            'phone_code' => ['required', 'string', 'max:10'],
            'phone' => ['required', 'string', 'max:30', 'regex:/[0-9]/'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'email.unique' => 'This email address is already registered.',
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $localPhone = preg_replace('/[^0-9]/', '', $data['phone']);
        $phone = $data['phone_code'].$localPhone;

        if (User::where('phone', $phone)->exists()) {
            throw ValidationException::withMessages([
                'phone' => 'This phone number is already registered.',
            ]);
        }

        $name = trim($data['first_name'].' '.$data['last_name']);

        $user = User::create([
            'name' => $name,
            'email' => $data['email'],
            'phone' => $phone,
            'country' => $data['country'],
            'password' => $data['password'],
        ]);

        $this->activities->log($user, 'account.create', 'Created a Profit Mass Trade Pro account', [
            'country' => $data['country'],
        ]);

        $request->session()->put('profitmasstradepro_user', [
            'name' => $name,
            'email' => $data['email'],
            'phone' => trim($data['phone_code'].' '.$localPhone),
            'country' => $data['country'],
        ]);

        $request->session()->put('profitmasstradepro_kyc', [
            'status' => 'not_submitted',
        ]);

        $request->session()->forget([
            'onboarding.trade_type',
            'onboarding.amount',
            'onboarding.completed',
            'profitmasstradepro_wallet_balance',
            'profitmasstradepro_positions',
            'profitmasstradepro_option_positions',
            'profitmasstradepro_positions_restored',
            'profitmasstradepro_option_positions_restored',
            'profitmasstradepro_realized_pnl',
            'profitmasstradepro_trades',
            'profitmasstradepro_option_orders',
            'profitmasstradepro_admin',
            'profitmasstradepro_withdraw_confirmed_at',
        ]);

        return redirect()->route('onboarding');
    }

    public function logout(Request $request)
    {
        $user = User::where('email', session('profitmasstradepro_user.email'))->first();

        $this->activities->log($user, 'auth.logout', 'Signed out of the dashboard');

        $request->session()->flush();

        return redirect()->route('login');
    }
}
