<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\SecurityLogController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\User\DashboardController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\WalletController;
use Illuminate\Support\Facades\Route;

// =============================================
// الصفحة الرئيسية
// =============================================
Route::get('/', function () {
    return view('welcome');
})->name('home');

// =============================================
// Routes الخاصة بـ Auth (Rate Limiting)
// =============================================
Route::middleware(['throttle:5,1'])->group(function () {
    Route::post('/login', [App\Http\Controllers\Auth\AuthenticatedSessionController::class, 'store']);
});

// =============================================
// Routes الخاصة بـ Breeze (المصادقة - مع verified)
// =============================================
Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/logout-all-devices', [ProfileController::class, 'logoutAllDevices'])->name('logout-all-devices');
});

// =============================================
// Routes الخاصة بـ Admin (لوحة تحكم المشرف)
// =============================================
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // إدارة المستخدمين
    Route::get('/users', [UserController::class, 'index'])->name('users');
    Route::get('/users/{id}', [UserController::class, 'show'])->name('users.show');
    Route::get('/users/{id}/edit', [UserController::class, 'edit'])->name('users.edit');
    Route::put('/users/{id}', [UserController::class, 'update'])->name('users.update');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::post('/users/{id}/toggle', [UserController::class, 'toggle'])->name('users.toggle');
    Route::delete('/users/{id}', [UserController::class, 'destroy'])->name('users.destroy');

    // التحليلات
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics');
    Route::get('/analytics/export', [AnalyticsController::class, 'export'])->name('analytics.export');

    // سجل الأمان
    Route::get('/security-logs', [SecurityLogController::class, 'index'])->name('security-logs');
    Route::delete('/security-logs/{id}', [SecurityLogController::class, 'destroy'])->name('security-logs.destroy');
    Route::get('/security-logs/clear', [SecurityLogController::class, 'clearAll'])->name('security-logs.clear');

    // إعدادات الموقع
    Route::get('/settings', [SettingsController::class, 'index'])->name('settings');
    Route::post('/settings', [SettingsController::class, 'update'])->name('settings.update');
    Route::post('/settings/reset', [SettingsController::class, 'reset'])->name('settings.reset');
});

// =============================================
// Routes الخاصة بـ User (المستخدم العادي)
// =============================================
Route::middleware(['auth', 'verified'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/trust-score', [DashboardController::class, 'trustScore'])->name('trust-score');

    // المحفظة
    Route::get('/wallet', [WalletController::class, 'index'])->name('wallet.index');

    // ===== المعاملات =====
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/transactions/create', [TransactionController::class, 'create'])->name('transactions.create');
    Route::post('/transactions/store', [TransactionController::class, 'store'])->name('transactions.store');
    Route::get('/transactions/bill-pay', [TransactionController::class, 'billPay'])->name('transactions.bill-pay');
    Route::post('/transactions/bill-pay', [TransactionController::class, 'payBill'])->name('transactions.pay-bill');
    Route::get('/transactions/recharge', [TransactionController::class, 'recharge'])->name('transactions.recharge');
    Route::post('/transactions/recharge', [TransactionController::class, 'doRecharge'])->name('transactions.do-recharge');
    Route::get('/transactions/receive', [TransactionController::class, 'receive'])->name('transactions.receive');
    Route::post('/transactions/receive', [TransactionController::class, 'doReceive'])->name('transactions.do-receive');
    Route::get('/transactions/verify-otp', [TransactionController::class, 'showVerifyOTP'])->name('transactions.verify-otp');
    Route::post('/transactions/verify-otp', [TransactionController::class, 'verifyOTP'])->name('transactions.verify-otp');

    // تصدير
    Route::get('/export/transactions-pdf', [TransactionController::class, 'exportPDF'])->name('export.transactions-pdf');
});

// =============================================
// Routes الخاصة بـ Breeze (تسجيل الدخول والتسجيل)
// =============================================
require __DIR__.'/auth.php';
