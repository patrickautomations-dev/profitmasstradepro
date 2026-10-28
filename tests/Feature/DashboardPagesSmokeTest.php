<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class DashboardPagesSmokeTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+1 5550000000',
            'country' => 'United States',
            'password' => 'secret123',
            'kyc_status' => 'verified',
        ]);
    }

    private function userSession(): array
    {
        return [
            'orbitx_user' => [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'country' => $this->user->country,
                'created_at' => 'Oct 2026',
            ],
            'onboarding.completed' => true,
            'orbitx_kyc' => ['status' => $this->user->kyc_status],
        ];
    }

    public function test_dashboard_pages_render(): void
    {
        $pages = [
            '/dashboard' => 'Identity Verified',
            '/deposit' => 'Make a Deposit',
            '/withdraw' => 'Withdraw Funds',
            '/buy-crypto' => 'Buy Crypto',
            '/stock-trading' => 'Stock Trading',
            '/deposits-history' => 'Transaction History',
            '/withdrawals-history' => 'Transaction History',
            '/investments-history' => 'Transaction History',
            '/earnings-history' => 'Transaction History',
            '/kyc/status' => 'Identity verification',
            '/profile' => 'Profile information',
        ];

        foreach ($pages as $uri => $text) {
            $this->withSession($this->userSession())
                ->get($uri)
                ->assertOk()
                ->assertSee($text);
        }
    }

    public function test_deposit_and_withdrawal_requests_are_stored(): void
    {
        $this->withSession($this->userSession())
            ->post('/deposit', ['method' => 'ETH', 'amount' => 500])
            ->assertRedirect('/deposits-history')
            ->assertSessionHas('status');

        $this->withSession($this->userSession())
            ->post('/withdraw', [
                'method' => 'Bitcoin',
                'wallet_address' => 'bc1qtestaddress',
                'network' => 'Bitcoin',
                'amount' => 1500,
            ])
            ->assertRedirect('/withdrawals-history')
            ->assertSessionHas('status');
    }

    public function test_restricted_pages_require_verified_kyc(): void
    {
        $this->user->update(['kyc_status' => 'not_submitted']);

        $this->withSession($this->userSession())
            ->get('/deposit')
            ->assertOk();

        $this->withSession($this->userSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Identity Not Verified');

        $this->withSession($this->userSession())
            ->get('/kyc/form')
            ->assertOk()
            ->assertSee('Verify Your Identity');

        foreach (['/withdraw', '/buy-crypto', '/stock-trading'] as $uri) {
            $this->withSession($this->userSession())
                ->get($uri)
                ->assertRedirect(route('kyc.status'))
                ->assertSessionHas('error');
        }

        $this->user->update(['kyc_status' => 'verified']);

        foreach (['/withdraw', '/buy-crypto', '/stock-trading'] as $uri) {
            $this->withSession($this->userSession())
                ->get($uri)
                ->assertOk();
        }

        $this->withSession($this->userSession())
            ->get('/kyc/form')
            ->assertRedirect(route('kyc.status'));
    }

    public function test_kyc_submission_marks_the_account_as_pending(): void
    {
        $this->user->update(['kyc_status' => 'not_submitted']);

        $expiry = now()->addYear()->format('Y-m-d');

        $this->withSession($this->userSession())
            ->post('/kyc/submit', [
                'legal_name' => 'Test User',
                'date_of_birth' => '1990-01-01',
                'nationality' => 'United States',
                'occupation' => 'Engineer',
                'source_of_funds' => 'Salary',
                'address_line1' => '123 Main St',
                'address_line2' => 'Apt 4',
                'city' => 'New York',
                'state' => 'NY',
                'postal_code' => '10001',
                'kyc_country' => 'United States',
                'document_type' => 'passport',
                'document_number' => 'P1234567',
                'document_expiry' => $expiry,
                'document_front' => UploadedFile::fake()->image('passport.jpg'),
            ])
            ->assertRedirect(route('kyc.status'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('users', [
            'email' => $this->user->email,
            'legal_name' => 'Test User',
            'nationality' => 'United States',
            'occupation' => 'Engineer',
            'source_of_funds' => 'Salary',
            'address_line1' => '123 Main St',
            'address_line2' => 'Apt 4',
            'city' => 'New York',
            'state' => 'NY',
            'postal_code' => '10001',
            'kyc_country' => 'United States',
            'kyc_status' => 'pending',
            'kyc_document_type' => 'passport',
            'document_number' => 'P1234567',
        ]);

        $this->user->refresh();

        $this->assertSame('1990-01-01', $this->user->date_of_birth->format('Y-m-d'));
        $this->assertSame($expiry, $this->user->document_expiry->format('Y-m-d'));

        $this->withSession($this->userSession())
            ->get('/kyc/status')
            ->assertOk()
            ->assertSee('123 Main St')
            ->assertSee('10001')
            ->assertSee('P1234567');
    }
}
