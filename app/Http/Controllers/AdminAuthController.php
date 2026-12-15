<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AdminAuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->has('profitmasstradepro_user')) {
            $request->session()->forget('profitmasstradepro_admin');

            return view('admin.login', [
                'error' => 'Sign out of your member account before signing in as an administrator.',
                'firstAdmin' => $this->firstAdminSetupPending(),
            ]);
        }

        if ($this->adminFromSession()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.login', ['firstAdmin' => $this->firstAdminSetupPending()]);
    }

    public function login(Request $request)
    {
        if ($request->session()->has('profitmasstradepro_user')) {
            throw ValidationException::withMessages([
                'email' => 'Sign out of your member account before signing in as an administrator.',
            ]);
        }

        $credentials = $request->validate([
            'email' => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ]);

        $admin = $this->resolveAdministrator(
            strtolower($credentials['email']),
            $credentials['password'],
        );

        if (! $admin) {
            throw ValidationException::withMessages([
                'email' => 'These administrator credentials do not match our records.',
            ]);
        }

        $request->session()->regenerate();
        $request->session()->put('profitmasstradepro_admin', [
            'id' => $admin->id,
            'name' => $admin->name,
            'email' => $admin->email,
        ]);

        return redirect()->intended(route('admin.dashboard'));
    }

    public function logout(Request $request)
    {
        $request->session()->forget('profitmasstradepro_admin');
        $request->session()->regenerateToken();

        return redirect()
            ->route('admin.login')
            ->with('status', 'Administrator session ended.');
    }

    private function resolveAdministrator(string $email, string $password): ?User
    {
        $admin = User::where('email', $email)->where('is_admin', true)->first();

        if ($admin) {
            return Hash::check($password, $admin->password) ? $admin : null;
        }

        $candidate = User::where('email', $email)->first();

        if ($candidate) {
            if (! Hash::check($password, $candidate->password)) {
                return null;
            }

            DB::transaction(function () use ($candidate) {
                if (! User::where('is_admin', true)->lockForUpdate()->exists()) {
                    $candidate->forceFill(['is_admin' => true])->save();
                }
            });

            return User::whereKey($candidate->id)->where('is_admin', true)->first();
        }

        if (User::where('is_admin', true)->exists()) {
            return null;
        }

        return DB::transaction(function () use ($email, $password) {
            if (User::where('is_admin', true)->lockForUpdate()->exists()) {
                return null;
            }

            return User::create([
                'name' => 'Administrator',
                'email' => $email,
                'password' => $password,
                'is_admin' => true,
                'kyc_status' => 'verified',
                'email_verified_at' => now(),
                'remember_token' => Str::random(10),
            ]);
        });
    }

    private function adminFromSession(): ?User
    {
        $adminId = session('profitmasstradepro_admin.id');

        return $adminId
            ? User::whereKey($adminId)->where('is_admin', true)->first()
            : null;
    }

    private function firstAdminSetupPending(): bool
    {
        return ! User::where('is_admin', true)->exists();
    }
}
