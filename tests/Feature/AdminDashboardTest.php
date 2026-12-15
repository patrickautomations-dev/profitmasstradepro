<?php

namespace Tests\Feature;

use App\Models\AccountAdjustment;
use App\Models\Deposit;
use App\Models\Investment;
use App\Models\OptionOrder;
use App\Models\StockOrder;
use App\Models\StockPosition;
use App\Models\Trade;
use App\Models\User;
use App\Models\UserActivity;
use App\Models\Withdrawal;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminDashboardTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $member;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Profit Mass Trade Pro Administrator',
            'email' => 'admin@profitmasstradepro.test',
            'password' => 'password',
            'is_admin' => true,
        ]);

        $this->member = User::create([
            'name' => 'Jordan Member',
            'email' => 'jordan@example.com',
            'phone' => '+1 5550001111',
            'country' => 'United States',
            'password' => 'secret123',
            'kyc_status' => 'verified',
        ]);
    }

    private function adminSession(): array
    {
        return [
            'profitmasstradepro_admin' => [
                'id' => $this->admin->id,
                'name' => $this->admin->name,
                'email' => $this->admin->email,
            ],
        ];
    }

    private function memberSession(): array
    {
        return [
            'profitmasstradepro_user' => [
                'name' => $this->member->name,
                'email' => $this->member->email,
                'phone' => $this->member->phone,
                'country' => $this->member->country,
            ],
            'onboarding.completed' => true,
            'profitmasstradepro_kyc' => ['status' => $this->member->kyc_status],
        ];
    }

    public function test_guests_are_redirected_to_the_admin_login(): void
    {
        $this->get('/admin')
            ->assertRedirect(route('admin.login'));
    }

    public function test_non_admin_accounts_cannot_access_the_control_center(): void
    {
        $this->withSession([
            'profitmasstradepro_admin' => [
                'id' => $this->member->id,
                'name' => $this->member->name,
                'email' => $this->member->email,
            ],
        ])
            ->get('/admin')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('error');
    }

    public function test_an_administrator_can_sign_in(): void
    {
        $this->post('/admin/login', [
            'email' => $this->admin->email,
            'password' => 'password',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('profitmasstradepro_admin.id', $this->admin->id);

        $this->get('/admin')
            ->assertOk()
            ->assertSee('Platform overview');
    }

    public function test_non_admin_credentials_are_rejected(): void
    {
        $this->post('/admin/login', [
            'email' => $this->member->email,
            'password' => 'secret123',
        ])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_the_first_valid_admin_login_becomes_the_only_administrator(): void
    {
        $this->admin->update(['is_admin' => false]);

        $this->post('/admin/login', [
            'email' => $this->member->email,
            'password' => 'secret123',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('profitmasstradepro_admin.id', $this->member->id);

        $this->assertTrue($this->member->fresh()->is_admin);

        $this->flushSession();

        $outsider = User::create([
            'name' => 'Outside User',
            'email' => 'outside@example.com',
            'password' => 'secret123',
        ]);

        $this->post('/admin/login', [
            'email' => $outsider->email,
            'password' => 'secret123',
        ])
            ->assertSessionHasErrors('email');

        $this->assertFalse($outsider->fresh()->is_admin);
    }


    public function test_first_admin_login_creates_admin_account_when_none_exists(): void
    {
        User::query()->update(['is_admin' => false]);

        $this->post('/admin/login', [
            'email' => 'owner@profitmasstradepro.test',
            'password' => 'StrongPass123',
        ])
            ->assertRedirect(route('admin.dashboard'))
            ->assertSessionHas('profitmasstradepro_admin.email', 'owner@profitmasstradepro.test');

        $owner = User::where('email', 'owner@profitmasstradepro.test')->first();

        $this->assertNotNull($owner);
        $this->assertTrue($owner->is_admin);
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('StrongPass123', $owner->password));
    }
    public function test_administrators_cannot_sign_in_while_a_member_is_signed_in(): void
    {
        $this->withSession($this->memberSession())
            ->post('/admin/login', [
                'email' => $this->admin->email,
                'password' => 'password',
            ])
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('profitmasstradepro_admin');
    }

    public function test_member_sessions_cannot_access_the_admin_area(): void
    {
        $this->withSession(array_merge($this->adminSession(), $this->memberSession()))
            ->get('/admin')
            ->assertRedirect(route('admin.login'))
            ->assertSessionHas('error')
            ->assertSessionMissing('profitmasstradepro_admin');
    }

    public function test_signing_in_as_a_member_ends_the_administrator_session(): void
    {
        $this->withSession($this->adminSession())
            ->post('/sign-in', [
                'email' => $this->member->email,
                'password' => 'secret123',
            ])
            ->assertRedirect(route('dashboard'))
            ->assertSessionHas('profitmasstradepro_user.email', $this->member->email)
            ->assertSessionMissing('profitmasstradepro_admin');
    }

    public function test_administrators_can_see_all_member_activity(): void
    {
        Deposit::create([
            'user_id' => $this->member->id,
            'method' => 'USDT',
            'amount' => 5000,
            'status' => 'Pending',
        ]);

        Withdrawal::create([
            'user_id' => $this->member->id,
            'method' => 'Bitcoin',
            'wallet_address' => 'bc1qadminaudit',
            'network' => 'Bitcoin',
            'amount' => 1200,
            'status' => 'Pending',
        ]);

        Trade::create([
            'user_id' => $this->member->id,
            'symbol' => 'BTC',
            'market' => 'spot',
            'side' => 'buy',
            'action' => 'open',
            'type' => 'market',
            'amount' => 0.1,
            'price' => 70000,
            'leverage' => 1,
            'fee' => 4.2,
            'margin' => 7000,
            'status' => 'Filled',
        ]);

        OptionOrder::create([
            'user_id' => $this->member->id,
            'underlying' => 'AAPL',
            'side' => 'buy',
            'type' => 'call',
            'action' => 'open',
            'strike' => 230,
            'expiry' => now()->addWeek(),
            'premium' => 5,
            'quantity' => 2,
            'multiplier' => 100,
            'cost' => 1000,
            'fee' => 1.3,
            'total' => 1001.3,
            'status' => 'Filled',
        ]);

        $this->withSession($this->adminSession())
            ->get('/admin')
            ->assertOk()
            ->assertSee('Platform overview');

        $this->withSession($this->adminSession())
            ->get('/admin/users')
            ->assertOk()
            ->assertSee('Jordan Member')
            ->assertSee('jordan@example.com');

        $this->withSession($this->adminSession())
            ->get('/admin/users/'.$this->member->id)
            ->assertOk()
            ->assertSee('BTC')
            ->assertSee('AAPL $230.00')
            ->assertSee('bc1qadminaudit');

        $this->withSession($this->adminSession())
            ->get('/admin/trades')
            ->assertOk()
            ->assertSee('BTC');

        $this->withSession($this->adminSession())
            ->get('/admin/options')
            ->assertOk()
            ->assertSee('AAPL $230.00');

        $this->withSession($this->adminSession())
            ->get('/admin/deposits')
            ->assertOk()
            ->assertSee('USDT')
            ->assertSee('$5,000.00');

        $this->withSession($this->adminSession())
            ->get('/admin/withdrawals')
            ->assertOk()
            ->assertSee('bc1qadminaudit')
            ->assertSee('$1,200.00');
    }

    public function test_admin_notification_feed_reports_new_member_activity(): void
    {
        UserActivity::create([
            'user_id' => $this->member->id,
            'type' => 'deposit.request',
            'description' => 'Requested a $500.00 BTC deposit',
        ]);

        $this->withSession($this->adminSession())
            ->getJson(route('admin.notifications', ['since' => now()->subMinute()->toIso8601String()]))
            ->assertOk()
            ->assertJsonPath('count', 1)
            ->assertJsonPath('deposit_count', 1)
            ->assertJsonPath('items.0.name', $this->member->name)
            ->assertJsonPath('items.0.description', 'Requested a $500.00 BTC deposit');
    }

    public function test_administrators_can_approve_and_reject_deposits(): void
    {
        $deposit = Deposit::create([
            'user_id' => $this->member->id,
            'method' => 'ETH',
            'amount' => 5000,
            'status' => 'Pending',
        ]);

        $this->withSession($this->adminSession())
            ->from('/admin/deposits')
            ->post(route('admin.deposits.approve', $deposit))
            ->assertRedirect('/admin/deposits')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('deposits', [
            'id' => $deposit->id,
            'status' => 'Approved',
        ]);
        $this->assertSame(5000.0, (float) $this->member->fresh()->trading_balance);
        $this->assertDatabaseHas('account_adjustments', [
            'user_id' => $this->member->id,
            'type' => 'deposit',
            'amount' => 5000,
        ]);

        $rejected = Deposit::create([
            'user_id' => $this->member->id,
            'method' => 'USDT',
            'amount' => 2500,
            'status' => 'Pending',
        ]);

        $this->withSession($this->adminSession())
            ->from('/admin/deposits')
            ->post(route('admin.deposits.reject', $rejected))
            ->assertRedirect('/admin/deposits')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('deposits', [
            'id' => $rejected->id,
            'status' => 'Rejected',
        ]);
        $this->assertSame(5000.0, (float) $this->member->fresh()->trading_balance);
    }

    public function test_administrators_can_approve_and_refund_withdrawals(): void
    {
        $this->member->update(['trading_balance' => 10000]);

        $approved = Withdrawal::create([
            'user_id' => $this->member->id,
            'method' => 'Bitcoin',
            'wallet_address' => 'bc1qapproved',
            'network' => 'Bitcoin',
            'amount' => 1500,
            'status' => 'Pending',
        ]);

        $this->withSession($this->adminSession())
            ->from('/admin/withdrawals')
            ->post(route('admin.withdrawals.approve', $approved))
            ->assertRedirect('/admin/withdrawals')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('withdrawals', [
            'id' => $approved->id,
            'status' => 'Approved',
        ]);
        $this->assertSame(10000.0, (float) $this->member->fresh()->trading_balance);

        $rejected = Withdrawal::create([
            'user_id' => $this->member->id,
            'method' => 'USDT',
            'wallet_address' => '0xrejected',
            'network' => 'ERC20',
            'amount' => 2000,
            'status' => 'Pending',
        ]);

        $this->withSession($this->adminSession())
            ->from('/admin/withdrawals')
            ->post(route('admin.withdrawals.reject', $rejected))
            ->assertRedirect('/admin/withdrawals')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('withdrawals', [
            'id' => $rejected->id,
            'status' => 'Rejected',
        ]);
        $this->assertSame(12000.0, (float) $this->member->fresh()->trading_balance);
    }

    public function test_administrators_can_adjust_balances_and_profit(): void
    {
        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->member->id)
            ->post(route('admin.adjustments.store', $this->member), [
                'type' => 'credit',
                'amount' => 500,
                'note' => 'Manual funding',
            ])
            ->assertRedirect('/admin/users/'.$this->member->id)
            ->assertSessionHas('status');

        $this->assertSame(500.0, (float) $this->member->fresh()->trading_balance);
        $this->assertSame(0.0, (float) $this->member->fresh()->realized_pnl);

        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->member->id)
            ->post(route('admin.adjustments.store', $this->member), [
                'type' => 'profit',
                'amount' => 250,
            ])
            ->assertRedirect('/admin/users/'.$this->member->id);

        $this->member->refresh();

        $this->assertSame(750.0, (float) $this->member->trading_balance);
        $this->assertSame(250.0, (float) $this->member->realized_pnl);
        $this->assertSame(2, AccountAdjustment::where('user_id', $this->member->id)->count());

        $this->withSession($this->adminSession())
            ->get('/admin/users/'.$this->member->id)
            ->assertOk()
            ->assertSee('Account balance')
            ->assertSee('$750.00')
            ->assertSee('Manual funding');
    }

    public function test_administrators_can_approve_or_reject_kyc_and_members_see_the_approval_effect(): void
    {
        $this->member->update(['kyc_status' => 'pending']);

        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->member->id)
            ->post(route('admin.kyc.approve', $this->member))
            ->assertRedirect('/admin/users/'.$this->member->id)
            ->assertSessionHas('status');

        $this->member->refresh();

        $this->assertSame('verified', $this->member->kyc_status);
        $this->assertNotNull($this->member->kyc_approved_at);
        $this->assertNull($this->member->kyc_celebrated_at);

        $this->withSession([
            'profitmasstradepro_user' => [
                'name' => $this->member->name,
                'email' => $this->member->email,
                'phone' => $this->member->phone,
                'country' => $this->member->country,
            ],
            'onboarding.completed' => true,
            'profitmasstradepro_kyc' => $this->member->kycSummary(),
        ])
            ->get('/dashboard')
            ->assertOk()
            ->assertSessionHas('kyc_approved_confetti', true);

        $this->assertNotNull($this->member->fresh()->kyc_celebrated_at);

        $this->flushSession();

        $this->member->update(['kyc_status' => 'pending']);

        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->member->id)
            ->post(route('admin.kyc.reject', $this->member), ['reason' => 'Document expired'])
            ->assertRedirect('/admin/users/'.$this->member->id)
            ->assertSessionHas('status');

        $this->assertSame('rejected', $this->member->fresh()->kyc_status);
    }

    public function test_members_can_no_longer_self_approve_kyc(): void
    {
        $this->post('/kyc/approve')->assertNotFound();
    }

    public function test_administrators_can_see_stock_orders_and_positions(): void
    {
        StockOrder::create([
            'user_id' => $this->member->id,
            'symbol' => 'AAPL',
            'side' => 'buy',
            'action' => 'open',
            'type' => 'market',
            'quantity' => 2,
            'price' => 231.65,
            'notional' => 463.30,
            'fee' => 0.28,
            'position_id' => 'stock_adminaudit',
            'status' => 'Filled',
        ]);

        StockPosition::create([
            'user_id' => $this->member->id,
            'position_id' => 'stock_adminaudit',
            'symbol' => 'AAPL',
            'quantity' => 2,
            'entry_price' => 231.65,
            'fee' => 0.28,
            'opened_at' => now(),
        ]);

        $this->withSession($this->adminSession())
            ->get('/admin')
            ->assertOk()
            ->assertSee('stocks');

        $this->withSession($this->adminSession())
            ->get('/admin/stocks')
            ->assertOk()
            ->assertSee('Stock trading')
            ->assertSee('AAPL')
            ->assertSee('stock_adminaudit')
            ->assertSee('$463.30');

        $this->withSession($this->adminSession())
            ->get('/admin/stocks?user='.$this->member->id)
            ->assertOk()
            ->assertSee('Filtered: Jordan Member')
            ->assertSee('AAPL');

        $this->withSession($this->adminSession())
            ->get('/admin/users/'.$this->member->id)
            ->assertOk()
            ->assertSee('Stock orders')
            ->assertSee('Open stock positions')
            ->assertSee('AAPL');
    }

    public function test_administrators_can_suspend_reactivate_and_delete_members(): void
    {
        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->member->id)
            ->post(route('admin.users.suspend', $this->member), ['reason' => 'Chargeback investigation'])
            ->assertRedirect('/admin/users/'.$this->member->id)
            ->assertSessionHas('status');

        $this->member->refresh();

        $this->assertNotNull($this->member->suspended_at);
        $this->assertSame('Chargeback investigation', $this->member->suspension_reason);

        $this->post('/sign-in', [
            'email' => $this->member->email,
            'password' => 'secret123',
        ])
            ->assertSessionHasErrors('email')
            ->assertSessionMissing('profitmasstradepro_user');

        $this->withSession($this->memberSession())
            ->get('/dashboard')
            ->assertRedirect(route('login'))
            ->assertSessionHas('error')
            ->assertSessionMissing('profitmasstradepro_user');

        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->member->id)
            ->post(route('admin.users.unsuspend', $this->member))
            ->assertRedirect('/admin/users/'.$this->member->id)
            ->assertSessionHas('status');

        $this->member->refresh();

        $this->assertNull($this->member->suspended_at);
        $this->assertNull($this->member->suspension_reason);

        $this->withSession($this->adminSession())
            ->delete(route('admin.users.destroy', $this->member))
            ->assertRedirect(route('admin.users'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('users', ['id' => $this->member->id]);
    }

    public function test_administrators_cannot_suspend_or_delete_administrator_accounts(): void
    {
        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->admin->id)
            ->post(route('admin.users.suspend', $this->admin))
            ->assertRedirect('/admin/users/'.$this->admin->id)
            ->assertSessionHas('error');

        $this->assertNull($this->admin->fresh()->suspended_at);

        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->admin->id)
            ->delete(route('admin.users.destroy', $this->admin))
            ->assertRedirect('/admin/users/'.$this->admin->id)
            ->assertSessionHas('error');

        $this->assertDatabaseHas('users', ['id' => $this->admin->id]);
    }

    public function test_administrators_can_approve_and_reject_investment_plans(): void
    {
        $this->member->update(['trading_balance' => 1000]);

        $pending = Investment::create([
            'user_id' => $this->member->id,
            'plan' => 'beginner',
            'plan_name' => 'Beginner Plan',
            'amount' => 1000,
            'status' => 'Pending',
        ]);

        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->member->id)
            ->post(route('admin.investments.approve', $pending))
            ->assertRedirect('/admin/users/'.$this->member->id)
            ->assertSessionHas('status');

        $this->assertSame('Active', $pending->fresh()->status);
        $this->assertSame(1000.0, (float) $this->member->fresh()->trading_balance);

        $rejected = Investment::create([
            'user_id' => $this->member->id,
            'plan' => 'beginner',
            'plan_name' => 'Beginner Plan',
            'amount' => 1000,
            'status' => 'Pending',
        ]);

        $this->withSession($this->adminSession())
            ->from('/admin/users/'.$this->member->id)
            ->post(route('admin.investments.reject', $rejected))
            ->assertRedirect('/admin/users/'.$this->member->id)
            ->assertSessionHas('status');

        $this->member->refresh();
        $rejected->refresh();

        $this->assertSame('Rejected', $rejected->status);
        $this->assertSame(2000.0, (float) $this->member->trading_balance);

        $this->assertDatabaseHas('account_adjustments', [
            'user_id' => $this->member->id,
            'type' => 'investment_refund',
            'amount' => 1000.00,
        ]);
    }
}
