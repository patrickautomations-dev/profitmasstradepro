<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class DashboardPagesController extends Controller
{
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

        $deposits = $request->session()->get('orbitx_deposits', []);
        array_unshift($deposits, [
            'date' => now()->format('Y-m-d H:i:s'),
            'method' => $data['method'],
            'amount' => (float) $data['amount'],
            'status' => 'Pending',
        ]);
        $request->session()->put('orbitx_deposits', $deposits);

        return redirect()
            ->route('transactions.deposits')
            ->with('status', 'Deposit request submitted. Complete KYC verification to unlock trading, investing, and withdrawals.');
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

        $withdrawals = $request->session()->get('orbitx_withdrawals', []);
        array_unshift($withdrawals, [
            'date' => now()->format('Y-m-d H:i:s'),
            'method' => $data['method'],
            'wallet' => $data['wallet_address'],
            'network' => $data['network'],
            'amount' => (float) $data['amount'],
            'status' => 'Pending',
        ]);
        $request->session()->put('orbitx_withdrawals', $withdrawals);

        return redirect()
            ->route('transactions.withdrawals')
            ->with('status', 'Withdrawal request submitted. It will be reviewed shortly.');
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
