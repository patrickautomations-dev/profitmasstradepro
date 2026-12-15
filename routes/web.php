<?php

use App\Http\Controllers\AdminAuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DashboardPagesController;
use App\Http\Controllers\OnboardingController;
use App\Http\Middleware\EnsureAdmin;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/offerings', function () {
    return view('offerings');
});

Route::get('/invest', function () {
    return view('invest');
});

Route::get('/resources', function () {
    return view('resources');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/faqs', function () {
    return view('faqs');
});

Route::get('/glossary', function () {
    return view('glossary');
});

Route::get('/about/member-testimonials', function () {
    return view('testimonials');
});

Route::get('/legal/terms', function () {
    return view('legal.terms');
});

Route::get('/legal/disclosures', function () {
    return view('legal.disclosures');
});

Route::get('/legal/privacy-policy', function () {
    return view('legal.privacy');
});

Route::get('/sign-in', function () {
    return view('auth.sign-in');
})->name('login');

Route::post('/sign-in', [AuthController::class, 'signIn'])->name('signin.attempt');

Route::get('/sign-up', function () {
    return view('auth.sign-up');
})->name('register');

Route::post('/sign-up', [AuthController::class, 'signUp'])->name('signup.store');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/admin/login', [AdminAuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AdminAuthController::class, 'login'])->middleware('throttle:10,1')->name('admin.login.store');
Route::post('/admin/logout', [AdminAuthController::class, 'logout'])->name('admin.logout');

Route::middleware(EnsureAdmin::class)->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/notifications', [AdminController::class, 'notifications'])->name('notifications');
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}', [AdminController::class, 'user'])->name('user');
    Route::post('/users/{user}/kyc/approve', [AdminController::class, 'approveKyc'])->name('kyc.approve');
    Route::post('/users/{user}/kyc/reject', [AdminController::class, 'rejectKyc'])->name('kyc.reject');
    Route::post('/users/{user}/adjustments', [AdminController::class, 'storeAdjustment'])->name('adjustments.store');
    Route::post('/users/{user}/suspend', [AdminController::class, 'suspendUser'])->name('users.suspend');
    Route::post('/users/{user}/unsuspend', [AdminController::class, 'unsuspendUser'])->name('users.unsuspend');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');
    Route::get('/trades', [AdminController::class, 'trades'])->name('trades');
    Route::get('/stocks', [AdminController::class, 'stocks'])->name('stocks');
    Route::get('/options', [AdminController::class, 'options'])->name('options');
    Route::get('/investments', [AdminController::class, 'investments'])->name('investments');
    Route::post('/investments/{investment}/approve', [AdminController::class, 'approveInvestment'])->name('investments.approve');
    Route::post('/investments/{investment}/reject', [AdminController::class, 'rejectInvestment'])->name('investments.reject');

    Route::get('/deposits', [AdminController::class, 'deposits'])->name('deposits');
    Route::post('/deposits/{deposit}/approve', [AdminController::class, 'approveDeposit'])->name('deposits.approve');
    Route::post('/deposits/{deposit}/reject', [AdminController::class, 'rejectDeposit'])->name('deposits.reject');
    Route::get('/withdrawals', [AdminController::class, 'withdrawals'])->name('withdrawals');
    Route::post('/withdrawals/{withdrawal}/approve', [AdminController::class, 'approveWithdrawal'])->name('withdrawals.approve');
    Route::post('/withdrawals/{withdrawal}/reject', [AdminController::class, 'rejectWithdrawal'])->name('withdrawals.reject');
});

Route::get('/onboarding', [OnboardingController::class, 'show'])->name('onboarding');
Route::post('/onboarding/trade', [OnboardingController::class, 'saveTrade'])->name('onboarding.trade');
Route::post('/onboarding/amount', [OnboardingController::class, 'saveAmount'])->name('onboarding.amount');
Route::post('/onboarding/back', [OnboardingController::class, 'back'])->name('onboarding.back');

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/investment/plan', [DashboardPagesController::class, 'investmentPlans'])->name('investment.plan');
Route::post('/investment/plan', [DashboardPagesController::class, 'investFromBalance'])->name('investment.invest');

Route::get('/deposit', [DashboardPagesController::class, 'deposit'])->name('deposit.show');
Route::post('/deposit', [DashboardPagesController::class, 'storeDeposit'])->name('deposit.store');
Route::get('/deposit/payment', [DashboardPagesController::class, 'depositPayment'])->name('deposit.payment');
Route::get('/withdraw', [DashboardPagesController::class, 'withdraw'])->name('withdraw.show');
Route::post('/withdraw', [DashboardPagesController::class, 'storeWithdrawal'])->name('withdraw.store');
Route::get('/withdraw/confirm', [DashboardPagesController::class, 'confirmWithdrawPassword'])->name('withdraw.confirm');
Route::post('/withdraw/confirm', [DashboardPagesController::class, 'verifyWithdrawPassword'])->name('withdraw.confirm.store');
Route::get('/buy-crypto', [DashboardPagesController::class, 'buyCrypto'])->name('buy-crypto');
Route::get('/stock-trading', [DashboardPagesController::class, 'stockTrading'])->name('stock-trading');
Route::get('/stock-trading/quotes', [DashboardPagesController::class, 'stockQuotes'])->name('stock.quotes');
Route::post('/stock-trading', [DashboardPagesController::class, 'storeStockTrade'])->name('stock.trade');
Route::post('/stock-trading/close', [DashboardPagesController::class, 'closeStockPosition'])->name('stock.close');
Route::get('/trade', [DashboardPagesController::class, 'trade'])->name('trade');
Route::post('/trade', [DashboardPagesController::class, 'storeTrade'])->name('trade.store');
Route::post('/trade/close', [DashboardPagesController::class, 'closeTradePosition'])->name('trade.close');
Route::get('/options', [DashboardPagesController::class, 'options'])->name('options');
Route::post('/options', [DashboardPagesController::class, 'storeOptionOrder'])->name('options.store');
Route::post('/options/close', [DashboardPagesController::class, 'closeOptionPosition'])->name('options.close');

Route::get('/deposits-history', [DashboardPagesController::class, 'transactions'])->defaults('tab', 'deposits')->name('transactions.deposits');
Route::get('/withdrawals-history', [DashboardPagesController::class, 'transactions'])->defaults('tab', 'withdrawals')->name('transactions.withdrawals');
Route::get('/investments-history', [DashboardPagesController::class, 'transactions'])->defaults('tab', 'investments')->name('transactions.investments');
Route::get('/earnings-history', [DashboardPagesController::class, 'transactions'])->defaults('tab', 'earnings')->name('transactions.earnings');

Route::get('/kyc/status', [DashboardPagesController::class, 'kycStatus'])->name('kyc.status');
Route::get('/kyc/form', [DashboardPagesController::class, 'kycForm'])->name('kyc.form');
Route::post('/kyc/submit', [DashboardPagesController::class, 'submitKyc'])->name('kyc.submit');

Route::get('/profile', [DashboardPagesController::class, 'profile'])->name('profile');
Route::put('/profile', [DashboardPagesController::class, 'updateProfile'])->name('profile.update');
Route::put('/profile/password', [DashboardPagesController::class, 'updatePassword'])->name('profile.password');
