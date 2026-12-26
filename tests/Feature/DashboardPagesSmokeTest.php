<?php

namespace Tests\Feature;

use App\Models\AccountAdjustment;
use App\Models\Deposit;
use App\Models\OptionOrder;
use App\Models\OptionPosition;
use App\Models\StockOrder;
use App\Models\StockPosition;
use App\Models\Trade;
use App\Models\TradingPosition;
use App\Models\User;
use App\Models\Withdrawal;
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
            'trading_balance' => 100000,
        ]);
    }

    private function userSession(array $overrides = []): array
    {
        return array_merge([
            'profitmasstradepro_user' => [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'country' => $this->user->country,
                'created_at' => 'Oct 2026',
            ],
            'onboarding.completed' => true,
            'profitmasstradepro_kyc' => ['status' => $this->user->kyc_status],
            'profitmasstradepro_wallet_balance' => 100000,
            'profitmasstradepro_withdraw_confirmed_at' => now()->timestamp,
        ], $overrides);
    }

    public function test_dashboard_pages_render(): void
    {
        $pages = [
            '/dashboard' => 'Identity Verified',
            '/deposit' => 'Proceed to Payment',
            '/deposit/payment?amount=100&method=btc' => 'Make Payment',
            '/investment/plan' => 'Investment Plans',
            '/withdraw' => 'Withdraw Funds',
            '/buy-crypto' => 'Buy Crypto',
            '/stock-trading' => 'Stock Trading',
            '/trade' => 'Trading Terminal',
            '/options' => 'Buy calls and puts on US stocks',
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

    public function test_trading_signal_starts_at_zero_and_scales_with_confirmed_deposits_up_to_one_hundred_percent(): void
    {
        $this->withSession($this->userSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Trading Signal')
            ->assertSee('Signal strength grows with every confirmed deposit.')
            ->assertDontSee('up to $100,000')
            ->assertSee('data-signal-strength>0%', false);

        Deposit::create([
            'user_id' => $this->user->id,
            'method' => 'BTC',
            'amount' => 25000,
            'status' => 'Pending',
        ]);

        $this->withSession($this->userSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('data-signal-strength>0%', false);

        Deposit::create([
            'user_id' => $this->user->id,
            'method' => 'BTC',
            'amount' => 50000,
            'status' => 'Approved',
        ]);

        $this->withSession($this->userSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('data-signal-strength>50%', false);

        Deposit::create([
            'user_id' => $this->user->id,
            'method' => 'USDT',
            'amount' => 70000,
            'status' => 'Approved',
        ]);

        $this->withSession($this->userSession())
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('data-signal-strength>100%', false);
    }

    public function test_deposit_payment_page_shows_the_wallet_address(): void
    {
        $this->withSession($this->userSession())
            ->get('/deposit/payment?amount=100&method=btc')
            ->assertOk()
            ->assertSee('Make Payment')
            ->assertSee('bc1qprofitmasstradeprodemo0wallet0address0preview000000')
            ->assertSee('BTC')
            ->assertSee('$100');
    }

    public function test_deposit_page_prefills_the_amount_for_a_selected_plan(): void
    {
        $this->withSession($this->userSession())
            ->get('/deposit?plan=starter-12x')
            ->assertOk()
            ->assertSee('Selected plan: Starter Plan 12x Leverage')
            ->assertSee('value="5000"', false)
            ->assertSee('min="5000"', false);
    }

    public function test_members_can_activate_an_investment_plan_from_balance(): void
    {
        $this->withSession($this->userSession())
            ->post('/investment/plan', ['plan' => 'beginner'])
            ->assertRedirect(route('investment.plan'))
            ->assertSessionHas('status');

        $this->assertSame(99000.0, (float) $this->user->fresh()->trading_balance);
        $this->assertDatabaseHas('investments', [
            'user_id' => $this->user->id,
            'plan' => 'beginner',
            'plan_name' => 'Beginner Plan',
            'amount' => 1000,
            'status' => 'Pending',
        ]);

        $this->withSession($this->userSession())
            ->get('/investments-history')
            ->assertOk()
            ->assertSee('Beginner Plan');
    }

    public function test_balance_investment_requires_sufficient_funds(): void
    {
        $this->user->update(['trading_balance' => 500]);

        $this->withSession(array_merge($this->userSession(), [
            'profitmasstradepro_wallet_balance' => 500,
        ]))
            ->post('/investment/plan', ['plan' => 'beginner'])
            ->assertRedirect(route('investment.plan'))
            ->assertSessionHas('error');

        $this->assertSame(500.0, (float) $this->user->fresh()->trading_balance);
    }

    public function test_withdrawals_require_password_confirmation(): void
    {
        $session = $this->userSession();
        unset($session['profitmasstradepro_withdraw_confirmed_at']);

        $this->withSession($session)
            ->get('/withdraw')
            ->assertRedirect(route('withdraw.confirm'));

        $this->withSession($session)
            ->get('/withdraw/confirm')
            ->assertOk()
            ->assertSee('Confirm Password');

        $this->withSession($session)
            ->post('/withdraw/confirm', ['password' => 'wrong-password'])
            ->assertSessionHasErrors('password');

        $this->withSession($session)
            ->post('/withdraw/confirm', ['password' => 'secret123'])
            ->assertRedirect(route('withdraw.show'))
            ->assertSessionHas('profitmasstradepro_withdraw_confirmed_at');

        $this->withSession(array_merge($session, [
            'profitmasstradepro_withdraw_confirmed_at' => now()->timestamp,
        ]))
            ->get('/withdraw')
            ->assertOk()
            ->assertSee('Withdraw Funds');
    }

    public function test_deposit_and_withdrawal_requests_are_stored(): void
    {
        $this->withSession($this->userSession())
            ->post('/deposit', ['method' => 'ETH', 'amount' => 5000])
            ->assertRedirect('/deposits-history')
            ->assertSessionHas('status')
            ->assertSessionHas('profitmasstradepro_wallet_balance', fn ($balance) => (float) $balance === 100000.0)
            ->assertSessionHas('profitmasstradepro_deposits', fn (array $deposits) => $deposits[0]['status'] === 'Pending');

        $this->withSession($this->userSession())
            ->post('/withdraw', [
                'method' => 'Bitcoin',
                'wallet_address' => 'bc1qtestaddress',
                'network' => 'Bitcoin',
                'amount' => 1500,
            ])
            ->assertRedirect('/withdrawals-history')
            ->assertSessionHas('status')
            ->assertSessionHas('profitmasstradepro_wallet_balance', fn ($balance) => (float) $balance === 98500.0);

        $this->assertDatabaseHas('deposits', [
            'user_id' => $this->user->id,
            'method' => 'ETH',
            'amount' => 5000,
            'status' => 'Pending',
        ]);

        $this->assertDatabaseHas('withdrawals', [
            'user_id' => $this->user->id,
            'method' => 'Bitcoin',
            'wallet_address' => 'bc1qtestaddress',
            'amount' => 1500,
            'status' => 'Pending',
        ]);

        $this->assertSame(1, Deposit::count());
        $this->assertSame(1, Withdrawal::count());
    }

    public function test_trade_orders_are_stored(): void
    {
        $this->withSession($this->userSession())
            ->post('/trade', [
                'symbol' => 'ETH',
                'market' => 'spot',
                'side' => 'buy',
                'type' => 'market',
                'amount' => 0.5,
                'reference_price' => 3500,
            ])
            ->assertRedirect('/trade')
            ->assertSessionHas('status');

        $this->withSession($this->userSession())
            ->post('/trade', [
                'symbol' => 'BTC',
                'market' => 'futures',
                'side' => 'sell',
                'type' => 'limit',
                'amount' => 0.01,
                'price' => 70000,
                'leverage' => 5,
            ])
            ->assertRedirect('/trade')
            ->assertSessionHas('status');

        $this->assertSame(2, Trade::where('user_id', $this->user->id)->where('action', 'open')->count());
        $this->assertDatabaseHas('trades', [
            'user_id' => $this->user->id,
            'symbol' => 'ETH',
            'market' => 'spot',
            'side' => 'buy',
            'amount' => 0.5,
        ]);
        $this->assertDatabaseHas('trades', [
            'user_id' => $this->user->id,
            'symbol' => 'BTC',
            'market' => 'futures',
            'side' => 'sell',
            'leverage' => 5,
        ]);
    }

    public function test_option_orders_are_stored(): void
    {
        $expiry = now()->next('Friday')->format('Y-m-d');

        $this->withSession($this->userSession())
            ->post('/options', [
                'underlying' => 'AAPL',
                'type' => 'call',
                'strike' => 230,
                'expiry' => $expiry,
                'premium' => 6.25,
                'quantity' => 2,
            ])
            ->assertRedirect('/options')
            ->assertSessionHas('status')
            ->assertSessionHas('profitmasstradepro_option_orders', function (array $orders) {
                return count($orders) === 1
                    && $orders[0]['underlying'] === 'AAPL'
                    && $orders[0]['type'] === 'call'
                    && $orders[0]['quantity'] === 2
                    && (float) $orders[0]['cost'] === 1250.0
                    && $orders[0]['status'] === 'Filled';
            });

        $this->assertDatabaseHas('option_positions', [
            'user_id' => $this->user->id,
            'underlying' => 'AAPL',
            'type' => 'call',
            'quantity' => 2,
        ]);

        $this->assertDatabaseHas('option_orders', [
            'user_id' => $this->user->id,
            'underlying' => 'AAPL',
            'type' => 'call',
            'action' => 'open',
            'quantity' => 2,
            'cost' => 1250,
            'status' => 'Filled',
        ]);

        $this->assertSame(1, OptionOrder::count());
    }

    public function test_stock_orders_are_stored_and_positions_can_be_closed(): void
    {
        $this->withSession($this->userSession())
            ->post('/stock-trading', [
                'symbol' => 'AAPL',
                'side' => 'buy',
                'type' => 'market',
                'quantity' => 2,
            ])
            ->assertRedirect('/stock-trading')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('stock_orders', [
            'user_id' => $this->user->id,
            'symbol' => 'AAPL',
            'side' => 'buy',
            'action' => 'open',
            'type' => 'market',
            'quantity' => 2,
            'price' => 231.65,
            'notional' => 463.30,
            'fee' => 0.28,
            'status' => 'Filled',
        ]);

        $position = StockPosition::where('user_id', $this->user->id)->firstOrFail();

        $this->assertSame(2.0, (float) $position->quantity);
        $this->assertSame(231.65, (float) $position->entry_price);
        $this->assertSame(99536.42, (float) $this->user->fresh()->trading_balance);

        $this->withSession($this->userSession())
            ->get('/stock-trading')
            ->assertOk()
            ->assertSee('Stock positions')
            ->assertSee('AAPL');

        $this->withSession(session()->all())
            ->post('/stock-trading/close', [
                'position_id' => $position->position_id,
                'quantity' => 1,
            ])
            ->assertRedirect('/stock-trading')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('stock_orders', [
            'user_id' => $this->user->id,
            'symbol' => 'AAPL',
            'side' => 'sell',
            'action' => 'close',
            'quantity' => 1,
            'realized_pnl' => -0.28,
            'status' => 'Closed',
        ]);

        $this->assertDatabaseHas('stock_positions', [
            'user_id' => $this->user->id,
            'position_id' => $position->position_id,
            'quantity' => 1,
        ]);
    }

    public function test_stock_orders_require_sufficient_funds_and_shares(): void
    {
        $this->user->update(['trading_balance' => 100]);

        $this->withSession($this->userSession(['profitmasstradepro_wallet_balance' => 100]))
            ->post('/stock-trading', [
                'symbol' => 'AAPL',
                'side' => 'buy',
                'type' => 'market',
                'quantity' => 1,
            ])
            ->assertRedirect('/stock-trading')
            ->assertSessionHas('error');

        $this->assertSame(0, StockOrder::count());
        $this->assertSame(0, StockPosition::count());
        $this->assertSame(100.0, (float) $this->user->fresh()->trading_balance);

        $this->withSession($this->userSession(['profitmasstradepro_wallet_balance' => 100]))
            ->post('/stock-trading', [
                'symbol' => 'AAPL',
                'side' => 'sell',
                'type' => 'market',
                'quantity' => 1,
            ])
            ->assertRedirect('/stock-trading')
            ->assertSessionHas('error');

        $this->assertSame(0, StockOrder::count());
    }

    public function test_stock_limit_orders_use_the_limit_price(): void
    {
        $this->withSession($this->userSession())
            ->post('/stock-trading', [
                'symbol' => 'MSFT',
                'side' => 'buy',
                'type' => 'limit',
                'quantity' => 1,
                'limit_price' => 400,
            ])
            ->assertRedirect('/stock-trading')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('stock_orders', [
            'user_id' => $this->user->id,
            'symbol' => 'MSFT',
            'type' => 'limit',
            'quantity' => 1,
            'price' => 400,
            'notional' => 400,
            'fee' => 0.24,
        ]);

        $this->assertDatabaseHas('stock_positions', [
            'user_id' => $this->user->id,
            'symbol' => 'MSFT',
            'entry_price' => 400,
        ]);
    }

    public function test_trade_requires_sufficient_balance(): void
    {
        $this->user->update(['trading_balance' => 100]);

        $this->withSession($this->userSession(['profitmasstradepro_wallet_balance' => 100]))
            ->post('/trade', [
                'symbol' => 'BTC',
                'market' => 'spot',
                'side' => 'buy',
                'type' => 'market',
                'amount' => 1,
                'reference_price' => 70000,
            ])
            ->assertRedirect('/trade')
            ->assertSessionHas('error')
            ->assertSessionMissing('profitmasstradepro_trades')
            ->assertSessionHas('profitmasstradepro_wallet_balance', 100);
    }

    public function test_option_order_requires_sufficient_balance(): void
    {
        $this->user->update(['trading_balance' => 100]);

        $this->withSession($this->userSession(['profitmasstradepro_wallet_balance' => 100]))
            ->post('/options', [
                'underlying' => 'AAPL',
                'type' => 'call',
                'strike' => 230,
                'expiry' => now()->next('Friday')->format('Y-m-d'),
                'premium' => 6.25,
                'quantity' => 2,
            ])
            ->assertRedirect('/options')
            ->assertSessionHas('error')
            ->assertSessionMissing('profitmasstradepro_option_orders')
            ->assertSessionMissing('profitmasstradepro_option_positions')
            ->assertSessionHas('profitmasstradepro_wallet_balance', 100);
    }

    public function test_closing_a_trade_credits_realized_profit_and_returns_margin(): void
    {
        $this->withSession($this->userSession())
            ->post('/trade', [
                'symbol' => 'ETH',
                'market' => 'spot',
                'side' => 'buy',
                'type' => 'market',
                'amount' => 0.1,
                'reference_price' => 3000,
            ])
            ->assertRedirect('/trade')
            ->assertSessionHas('status');

        $position = TradingPosition::where('user_id', $this->user->id)->firstOrFail();

        $this->withSession(session()->all())
            ->post('/trade/close', [
                'position_id' => $position->position_id,
                'exit_price' => 3300,
            ])
            ->assertRedirect('/trade')
            ->assertSessionHas('status')
            ->assertSessionHas('profitmasstradepro_wallet_balance', fn ($balance) => (float) $balance > 100000);

        $this->assertDatabaseMissing('trading_positions', [
            'user_id' => $this->user->id,
            'position_id' => $position->position_id,
        ]);

        $this->assertDatabaseHas('trades', [
            'user_id' => $this->user->id,
            'symbol' => 'ETH',
            'action' => 'close',
            'position_id' => $position->position_id,
            'status' => 'Closed',
        ]);
    }

    public function test_closing_an_option_credits_realized_profit_and_returns_premium(): void
    {
        $this->withSession($this->userSession())
            ->post('/options', [
                'underlying' => 'AAPL',
                'type' => 'call',
                'strike' => 230,
                'expiry' => now()->next('Friday')->format('Y-m-d'),
                'premium' => 5,
                'quantity' => 1,
            ])
            ->assertRedirect('/options')
            ->assertSessionHas('status');

        $position = OptionPosition::where('user_id', $this->user->id)->firstOrFail();

        $this->withSession(session()->all())
            ->post('/options/close', [
                'position_id' => $position->position_id,
                'mark' => 6,
            ])
            ->assertRedirect('/options')
            ->assertSessionHas('status')
            ->assertSessionHas('profitmasstradepro_wallet_balance', fn ($balance) => (float) $balance > 100000);

        $this->assertDatabaseMissing('option_positions', [
            'user_id' => $this->user->id,
            'position_id' => $position->position_id,
        ]);

        $this->assertDatabaseHas('option_orders', [
            'user_id' => $this->user->id,
            'underlying' => 'AAPL',
            'action' => 'close',
            'position_id' => $position->position_id,
            'status' => 'Filled',
        ]);
    }

    public function test_open_trades_and_options_survive_logout_and_sign_in(): void
    {
        $this->withSession($this->userSession())
            ->post('/trade', [
                'symbol' => 'ETH',
                'market' => 'spot',
                'side' => 'buy',
                'type' => 'market',
                'amount' => 0.5,
                'reference_price' => 3500,
            ])
            ->assertRedirect('/trade');

        $this->withSession($this->userSession())
            ->post('/options', [
                'underlying' => 'AAPL',
                'type' => 'call',
                'strike' => 230,
                'expiry' => now()->next('Friday')->format('Y-m-d'),
                'premium' => 5,
                'quantity' => 1,
            ])
            ->assertRedirect('/options');

        $this->post('/logout')->assertRedirect(route('login'));

        $this->assertDatabaseHas('trading_positions', [
            'user_id' => $this->user->id,
            'symbol' => 'ETH',
            'market' => 'spot',
        ]);

        $this->assertDatabaseHas('option_positions', [
            'user_id' => $this->user->id,
            'underlying' => 'AAPL',
            'type' => 'call',
        ]);

        $this->post('/sign-in', [
            'email' => $this->user->email,
            'password' => 'secret123',
        ])->assertRedirect(route('dashboard'));

        $this->get('/trade')
            ->assertOk()
            ->assertSee('ETH')
            ->assertSee('0.5');

        $this->get('/options')
            ->assertOk()
            ->assertSee('AAPL');
    }

    public function test_existing_open_trades_are_restored_into_persisted_positions(): void
    {
        Trade::create([
            'user_id' => $this->user->id,
            'symbol' => 'SOL',
            'market' => 'spot',
            'side' => 'buy',
            'action' => 'open',
            'type' => 'market',
            'amount' => 10,
            'price' => 150,
            'leverage' => 1,
            'fee' => 0.9,
            'margin' => 1500,
            'position_id' => 'crypto_legacysol',
            'status' => 'Filled',
        ]);

        $this->withSession($this->userSession())
            ->get('/trade')
            ->assertOk();

        $this->assertDatabaseHas('trading_positions', [
            'user_id' => $this->user->id,
            'position_id' => 'crypto_legacysol',
            'symbol' => 'SOL',
            'quantity' => 10,
        ]);
    }

    public function test_pages_are_visible_but_trading_requires_verified_kyc(): void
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

        foreach (['/withdraw', '/buy-crypto', '/stock-trading', '/trade', '/options'] as $uri) {
            $this->withSession($this->userSession())
                ->get($uri)
                ->assertOk()
                ->assertSee('KYC verification required');
        }

        foreach (['/withdraw', '/stock-trading', '/trade', '/options'] as $uri) {
            $this->withSession($this->userSession())
                ->post($uri)
                ->assertRedirect(route('kyc.status'))
                ->assertSessionHas('error');
        }

        $this->user->update(['kyc_status' => 'verified']);

        foreach (['/withdraw', '/buy-crypto', '/stock-trading', '/trade', '/options'] as $uri) {
            $this->withSession($this->userSession())
                ->get($uri)
                ->assertOk()
                ->assertDontSee('KYC verification required');
        }

        $this->withSession($this->userSession())
            ->get('/kyc/form')
            ->assertRedirect(route('kyc.status'));
    }

    public function test_earnings_history_shows_realized_profit_and_loss(): void
    {
        Trade::create([
            'user_id' => $this->user->id,
            'symbol' => 'BTC',
            'market' => 'spot',
            'side' => 'sell',
            'action' => 'close',
            'type' => 'market',
            'amount' => 0.1,
            'price' => 71000,
            'leverage' => 1,
            'fee' => 0,
            'realized_pnl' => 350,
            'status' => 'Closed',
        ]);

        OptionOrder::create([
            'user_id' => $this->user->id,
            'underlying' => 'AAPL',
            'side' => 'sell',
            'type' => 'call',
            'action' => 'close',
            'strike' => 230,
            'expiry' => now()->addWeek(),
            'premium' => 4,
            'quantity' => 1,
            'multiplier' => 100,
            'cost' => 400,
            'fee' => 0,
            'total' => 400,
            'realized_pnl' => -125.5,
            'status' => 'Filled',
        ]);

        AccountAdjustment::create([
            'user_id' => $this->user->id,
            'type' => 'loss',
            'amount' => 50,
            'balance_before' => 100000,
            'balance_after' => 99950,
            'realized_before' => 0,
            'realized_after' => -50,
        ]);

        AccountAdjustment::create([
            'user_id' => $this->user->id,
            'type' => 'profit',
            'amount' => 75,
            'balance_before' => 99950,
            'balance_after' => 100025,
            'realized_before' => -50,
            'realized_after' => 25,
        ]);

        AccountAdjustment::create([
            'user_id' => $this->user->id,
            'type' => 'reverse_profit',
            'amount' => 20,
            'balance_before' => 100025,
            'balance_after' => 100005,
            'realized_before' => 25,
            'realized_after' => 5,
        ]);

        $this->withSession($this->userSession())
            ->get('/earnings-history')
            ->assertOk()
            ->assertSee('BTC spot position closed')
            ->assertSee('AAPL $230.00 CALL option closed')
            ->assertSee('Encountered a loss')
            ->assertSee('Made profit')
            ->assertSee('Profit reversal')
            ->assertDontSee('Administrator')
            ->assertSee('+$350.00')
            ->assertSee('-$125.50')
            ->assertSee('-$50.00')
            ->assertSee('+$75.00')
            ->assertSee('-$20.00')
            ->assertSee('Profit')
            ->assertSee('Loss');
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
