<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AgentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\SocialAuthController;
use App\Http\Controllers\StripeController;
use App\Http\Controllers\User\BeneficiaryController;
use App\Http\Controllers\User\TransferController;
use App\Models\Beneficiary;
use App\Http\Controllers\User\AgentRequestController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Admin\ExchangeRateController;
use App\Http\Controllers\Admin\TransferFeeController;
use App\Http\Controllers\HistoryController;
use App\Http\Controllers\User\FeedbackController;
use App\Http\Controllers\Admin\TransferControllerByAdmin;

// ==========================
// 🔹 HOME REDIRECT
// ==========================
Route::get('/', fn() => redirect()->route('login'));

// ==========================
// 🔹 AUTHENTICATION ROUTES
// ==========================

// ✅ Login
Route::get('/login', [UserController::class, 'showLoginForm'])->name('login');
Route::post('/login', [UserController::class, 'login'])->name('login.post');

// ✅ Register
Route::get('/register', [UserController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [UserController::class, 'register'])->name('register');

// ✅ Logout
Route::post('/logout', [UserController::class, 'logout'])->name('logout');

// ==========================
// 🔹 EMAIL VERIFICATION
// ==========================
Route::get('/verify-email', [UserController::class, 'verifyEmail'])->name('verify.email');

// ✅ Success page after registration
Route::get('/register/success', function (Request $request) {
    $email = $request->query('email');
    return view('authentication.register-success', ['email' => $email]);
})->name('register.success');

// 🔹 Check email page (static view)
Route::get('/check-email', fn() => view('authentication.check-email'))->name('check.email');

// ✅ AJAX email uniqueness check
Route::get('/check-email-unique', function (Request $request) {
    $email = $request->query('email');
    $exists = User::where('email', $email)->exists();
    return response()->json(['exists' => $exists]);
})->name('check.email.unique');

// ==========================
// 🔹 COMPLETE PROFILE ROUTES
// ==========================
Route::get('/complete-profile', [UserController::class, 'showCompleteProfileForm'])->name('complete.profile');
Route::post('/complete-profile', [UserController::class, 'saveCompleteProfile'])->name('complete.profile.save');

// ==========================
// 🔹 DASHBOARD / HOME (after login)
// ==========================
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [UserController::class, 'dashboard'])->name('home');
    Route::get('/dashboard', [UserController::class, 'dashboard'])->name('dashboard');

    // ✅ Added this alias to fix your error
    Route::get('/user/home', [UserController::class, 'dashboard'])->name('user.home');
});

// ==========================
// 🔹 ADMIN / AGENT DASHBOARDS
// ==========================
Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
Route::get('/agent/dashboard', [AgentController::class, 'dashboard'])->name('agent.dashboard');


// Agent Routes
Route::prefix('agent')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\AgentController::class, 'dashboard'])->name('agent.dashboard');
    Route::get('/transactions', [App\Http\Controllers\AgentController::class, 'transactions'])->name('agent.transactions');
    Route::get('/commissions', [App\Http\Controllers\AgentController::class, 'commissionHistory'])->name('agent.commissions');

    Route::get('/transfers', [AgentController::class, 'transfers'])->name('agent.transfers');
    Route::get('/search-transfers', [AgentController::class, 'searchTransfers'])->name('agent.search-transfers');
    Route::post('/agent/transfer/{id}/complete', [AgentController::class, 'completeTransfer'])
    ->name('agent.transfer.complete');
    Route::get('/agent/transfers/{id}/print', [AgentController::class, 'printTransferReceipt'])
    ->name('agent.transfer.print');


    // Location management routes
    Route::get('/location', [AgentController::class, 'location'])->name('agent.location');
    Route::post('/location/update', [AgentController::class, 'updateLocation'])->name('agent.location.update');
    //Route::get('/location/data', [AgentController::class, 'getLocationData'])->name('agent.location.data');

    // Working hours routes
    Route::get('/working-hours', [AgentController::class, 'workingHours'])->name('agent.working-hours');
    Route::post('/working-hours/update', [AgentController::class, 'updateWorkingHours'])->name('agent.working-hours.update');

    Route::get('/settings', [AgentController::class, 'settings'])->name('agent.settings');

});




// ==========================
// 🔹 SOCIAL AUTH ROUTES
// ==========================

// Google OAuth
Route::get('/auth/google', [SocialAuthController::class, 'redirectToGoogle'])->name('google.redirect');
Route::get('/auth/google/callback', [SocialAuthController::class, 'handleGoogleCallback'])->name('google.callback');

// Apple OAuth
Route::get('/auth/apple', [SocialAuthController::class, 'redirectToApple'])->name('apple.redirect');
Route::get('/auth/apple/callback', [SocialAuthController::class, 'handleAppleCallback'])->name('apple.callback');

// ==========================
// 🔒 PASSWORD SETUP (protected)
// ==========================
Route::middleware(['auth'])->group(function () {
    Route::get('/set-password', [UserController::class, 'showSetPasswordForm'])->name('password.set.form');
    Route::post('/set-password', [UserController::class, 'setPassword'])->name('password.set');
});

 
// ==========================
// 🔹 TRANSFERS
// ==========================
Route::middleware(['auth'])->group(function () {
    Route::get('/user/transfers', [TransferController::class, 'create'])->name('user.transfers');
    Route::post('/user/transfers', [TransferController::class, 'store'])->name('user.transfers.store');
    Route::get('/user/transfers/history', [TransferController::class, 'index'])->name('user.transfers.history');

});

// ==========================
// 🔹 USER DASHBOARD ROUTES
// ==========================

Route::middleware(['auth'])->group(function () {
    Route::get('/user/transfers', [TransferController::class, 'create'])
        ->name('user.transfers');
});
Route::middleware(['auth'])->group(function () {
    Route::post('/transfers/wallet', [TransferController::class, 'walletTransfer'])
        ->name('transfers.wallet');
});
Route::middleware(['auth'])->group(function () {
    Route::post('/transfers/cash', [TransferController::class, 'cashPickupTransfer'])
        ->name('transfers.cash');
    Route::post('/transfers/cash/after-payment', [TransferController::class, 'storeCashPickupAfterPayment'])
        ->name('transfers.cash.after');
    Route::get('/transfers/{id}/receipt', [TransferController::class, 'downloadReceipt'])
        ->name('transfers.receipt');
    Route::post('/fee/wallet', [TransferController::class, 'calculateWalletFee']);
    Route::post('/fee/agent', [TransferController::class, 'calculateAgentFee']);
    Route::get('/payments/success/{id}', [TransferController::class, 'success'])
    ->name('transfers.success');
    // Feedback
    Route::get('/feedback/get', [FeedbackController::class, 'getFeedback'])->name('feedback.get');
    Route::post('/feedback/store', [FeedbackController::class, 'store'])->name('feedback.store');
        Route::get('/transfer/{id}/details', [HistoryController::class, 'details'])
        ->name('user.transfer.details');
    Route::get('/transfer/{id}/receipt', [TransferController::class, 'downloadReceipt'])
        ->name('user.transfer.receipt');
    Route::post('/stripe/wallet/create-intent', [StripeController::class, 'createWalletIntent']);
    Route::post('/stripe/wallet/confirm', [StripeController::class, 'confirmWalletTopup']);
});

Route::get('/user/payments/{method}', function ($method) {
    return view("user.payments._{$method}");
});
Route::middleware(['auth'])->group(function () {
    Route::get('/user/beneficiaries', [BeneficiaryController::class, 'index'])
        ->name('user.beneficiaries');
    Route::post('/beneficiaries', [BeneficiaryController::class, 'store'])->name('beneficiaries.store');
    Route::delete('/beneficiaries/{id}', [BeneficiaryController::class, 'destroy'])->name('beneficiaries.destroy');
    Route::put('/beneficiaries/{id}', [BeneficiaryController::class, 'update'])->name('beneficiaries.update');
});
Route::middleware('auth')->group(function () {
    Route::get('/user/history', [HistoryController::class, 'index'])->name('user.history');
});
Route::get('/user/settings', function () {
    return view('user.settings');
})->name('user.settings');


Route::get('/pay', function () {
    return view('user/payments/pay');
});

// ==========================
// 🔹 STRIPE
// ==========================

Route::post('/stripe/create-payment-intent', [StripeController::class, 'createPaymentIntent']);

// ==========================
// 🔹 AGENT REQUEST
// ==========================
Route::middleware(['auth'])->group(function () {
    Route::get('/apply-agent', [AgentRequestController::class, 'create'])->name('agent.apply');
    Route::post('/apply-agent', [AgentRequestController::class, 'store'])->name('agent.store');
});

// ==========================
// 🔹 SETTINGS (PROFILE + PASSWORD + NOTIFICATIONS)
// ==========================
Route::middleware(['auth'])->group(function () {
    Route::get('/user/settings', [UserController::class, 'settings'])->name('user.settings');

    Route::put('/user/update-profile', [UserController::class, 'updateProfile'])->name('user.updateProfile');
    Route::put('/user/update-password', [UserController::class, 'updatePassword'])->name('user.updatePassword');

    // ✅ Add this to fix the "Route [user.updateNotifications]" error
    Route::put('/user/update-notifications', [UserController::class, 'updateNotifications'])
        ->name('user.updateNotifications');
});


// ==========================
// 🔹 Admin DASHBOARD ROUTES
// ==========================

    // admin 

   Route::get('/admin/dashboard', 
        [AdminController::class, 'dashboard']
    )->name('admin.dashboard');

    Route::get('/admin/profile/{id}', 
        [AdminController::class, 'profile']
    )->name('admin.profile');

    Route::post('/admin/profile/update', 
        [AdminController::class, 'updateProfile']
    )->name('admin.profile.update');


    // agents by admin

    Route::prefix('admin')->group(function () {
        Route::get('/agents', [AdminController::class, 'listAgents'])->name('admin.agents');
        Route::get('/agents/search', [AdminController::class, 'search'])->name('admin.agents.search');
        Route::get('/agent/{id}', [AdminController::class, 'viewAgent'])->name('admin.viewAgent');
        Route::get('/agent/edit/{id}', [AdminController::class, 'edit'])->name('admin.editAgent.display');
        Route::post('/agent/edit/{id}', [AdminController::class, 'editAgent'])->name('admin.editAgent.update');
        Route::get('/agents/requests', [AdminController::class, 'viewRequests'])->name('admin.agents.requests');
        Route::delete('/agent/{id}/delete', [AdminController::class, 'destroy'])->name('admin.deleteAgent');
        Route::post('/agent/request/{id}/approve', [AdminController::class, 'approveRequest'])
            ->name('admin.agent.requests.approve');
        Route::post('/agent/request/{id}/reject', [AdminController::class, 'rejectRequest'])
            ->name('admin.agent.requests.reject');
    });


    // users by admin

    Route::get('/admin/users', 
        [UserController::class, 'index']
    )->name('admin.users.list');

    Route::get('/admin/users/search', 
        [UserController::class, 'search']
    )->name('admin.users.search');

    Route::get('/admin/users/{id}', 
        [UserController::class, 'show']
        )->name('admin.users.view');

    Route::delete('/admin/users/{id}/delete', 
        [UserController::class, 'destroy']
    )->name('admin.users.delete');

    // Calculate Exchange Rate

    Route::post('/exchange/calculate', [TransferController::class, 'calculateExchange'])
    ->name('exchange.calculate');



    // exchange rates by admin

    Route::get('/admin/exchange-rates', [ExchangeRateController::class, 'index'])->name('admin.exchange-rates.index');
    Route::get('/admin/exchange-rates/create', [ExchangeRateController::class, 'create'])->name('admin.exchange-rates.create');
    Route::post('/admin/exchange-rates', [ExchangeRateController::class, 'store'])->name('admin.exchange-rates.store');
    Route::get('/admin/exchange-rates/{exchangeRate}/edit', [ExchangeRateController::class, 'edit'])->name('admin.exchange-rates.edit');
    Route::put('/admin/exchange-rates/{exchangeRate}', [ExchangeRateController::class, 'update'])->name('admin.exchange-rates.update');
    Route::delete('/admin/exchange-rates/{exchangeRate}', [ExchangeRateController::class, 'destroy'])->name('admin.exchange-rates.destroy');



    // transfer fees by admin
        Route::get('/admin/transfer-fees', [TransferFeeController::class, 'index'])->name('admin.transfer-fees.index');
        Route::put('/admin/transfer-fees/{id}', [TransferFeeController::class, 'update'])->name('admin.transfer-fees.update');


        Route::post('/wallet/add', [UserController::class, 'addToWallet'])
    ->middleware('auth')
    ->name('wallet.add');


    // transaction by admin

// Admin Routes
Route::prefix('admin')->name('admin.')->group(function () {
  
    Route::get('/dashboard', [TransferControllerByAdmin::class, 'statistics'])->name('dashboard');

    // ✅ Add PDF export route here
    Route::get('/transfers/pdf', [TransferControllerByAdmin::class, 'exportPdf'])
        ->name('transfers.pdf');

    Route::get('/transfers', [TransferControllerByAdmin::class, 'index'])->name('transfers.index');

    // ⚠ Must come AFTER the PDF route
    Route::get('/transfers/{id}', [TransferControllerByAdmin::class, 'show'])->name('transfers.show');
});

// ADMIN REPORTS
Route::prefix('admin/reports')->middleware('auth')->group(function () {

    // HTML REPORT PAGES
    Route::get('/platform-usage', [ReportsController::class, 'platformUsage'])
        ->name('admin.reports.platform');

    Route::get('/transactions', [ReportsController::class, 'transactions'])
        ->name('admin.reports.transactions');

    Route::get('/agent-requests', [ReportsController::class, 'agentRequests'])
        ->name('admin.reports.agent_requests');

    Route::get('/feedback', [ReportsController::class, 'feedback'])
        ->name('admin.reports.feedback');


    // PDF EXPORT ROUTES
    Route::get('/platform-usage/pdf', [ReportsController::class, 'exportPlatformPdf'])
        ->name('admin.reports.platform.pdf');

    Route::get('/transactions/pdf', [ReportsController::class, 'exportTransactionsPdf'])
        ->name('admin.reports.transactions.pdf');

    Route::get('/agent-requests/pdf', [ReportsController::class, 'exportAgentRequestsPdf'])
        ->name('admin.reports.agent_requests.pdf');

    Route::get('/feedback/pdf', [ReportsController::class, 'exportFeedbackPdf'])
        ->name('admin.reports.feedback.pdf');



});


Route::prefix('admin')->name('admin.')->middleware(['auth'])->group(function () {
    
    // Fraud Detection Routes
    Route::prefix('fraud-detection')->name('fraud-detection.')->group(function () {
        Route::get('/admin/fraud', [UserController::class, 'fraudDashboard'])->name('index');
        Route::get('/suspicious-transactions', [UserController::class, 'suspiciousTransactions'])->name('suspicious-transactions');
        Route::get('/locked-accounts', [UserController::class, 'lockedAccounts'])->name('locked-accounts');
        Route::post('/accounts/{user}/unlock', [UserController::class, 'unlockUserAccount'])->name('unlock-account');
        Route::post('/force-unlock-all', [UserController::class, 'forceUnlockAll'])->name('force-unlock-all');
        Route::patch('/users/{user}/reset-offense-count', [UserController::class, 'resetOffenseCount'])->name('reset-offense-count');
        Route::post('/transactions/{transaction}/review', [UserController::class, 'reviewTransaction'])->name('review-transaction');
    });
    
    // Security Settings Routes
    Route::prefix('security-settings')->name('security-settings.')->group(function () {
        Route::get('/edit', [UserController::class, 'securitySettings'])->name('edit');
        Route::put('/update', [UserController::class, 'updateSecuritySettings'])->name('update');
    });

    Route::get('/admin/security-settings/cdi', [UserController::class, 'securitySettings'])
    ->name('security-settings');
});
























