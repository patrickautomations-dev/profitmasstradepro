<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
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

        $request->session()->put('orbitx_user', [
            'name' => $user->name,
            'email' => $user->email,
            'phone' => $user->phone,
            'country' => $user->country,
        ]);

        $request->session()->put('orbitx_kyc', $user->kycSummary());

        $request->session()->forget([
            'onboarding.trade_type',
            'onboarding.amount',
            'orbitx_wallet_balance',
            'orbitx_positions',
            'orbitx_option_positions',
            'orbitx_realized_pnl',
            'orbitx_trades',
            'orbitx_option_orders',
        ]);

        $request->session()->put('onboarding.completed', true);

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

        User::create([
            'name' => $name,
            'email' => $data['email'],
            'phone' => $phone,
            'country' => $data['country'],
            'password' => $data['password'],
        ]);

        $request->session()->put('orbitx_user', [
            'name' => $name,
            'email' => $data['email'],
            'phone' => trim($data['phone_code'].' '.$localPhone),
            'country' => $data['country'],
        ]);

        $request->session()->put('orbitx_kyc', [
            'status' => 'not_submitted',
        ]);

        $request->session()->forget([
            'onboarding.trade_type',
            'onboarding.amount',
            'onboarding.completed',
            'orbitx_wallet_balance',
            'orbitx_positions',
            'orbitx_option_positions',
            'orbitx_realized_pnl',
            'orbitx_trades',
            'orbitx_option_orders',
        ]);

        return redirect()->route('onboarding');
    }

    public function logout(Request $request)
    {
        $request->session()->flush();

        return redirect()->route('login');
    }
}
