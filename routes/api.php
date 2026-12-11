<?php

use App\Http\Controllers\Admin\AnalyticsController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\BehaviorController;
use App\Http\Controllers\User\TransactionController;
use App\Http\Controllers\User\WalletController;
use Illuminate\Support\Facades\Route;

// =============================================
// API V1 - CyberBank
// =============================================

Route::prefix('v1')->group(function () {

    // ===== CyberDNA: جمع بيانات السلوك =====
    Route::middleware(['auth'])->group(function () {
        Route::post('/behavior/collect', [BehaviorController::class, 'collect']);
        Route::get('/behavior/profile', [BehaviorController::class, 'getProfile']);
        Route::post('/behavior/analyze', [BehaviorController::class, 'analyze']);
    });

    // ===== Wallet APIs =====
    Route::middleware(['auth'])->group(function () {
        Route::get('/wallet/balance', [WalletController::class, 'apiBalance']);
        Route::get('/wallet/transactions', [WalletController::class, 'apiHistory']);
    });

    // ===== Transaction APIs =====
    Route::middleware(['auth'])->group(function () {
        Route::post('/transactions/transfer', [TransactionController::class, 'apiStore']);
        Route::post('/transactions/bill-pay', [TransactionController::class, 'apiPayBill']);
        Route::post('/transactions/recharge', [TransactionController::class, 'apiRecharge']);
        Route::get('/transactions/history', [TransactionController::class, 'apiIndex']);
        Route::get('/transactions/{id}', [TransactionController::class, 'apiShow']);
    });

    // ===== Admin APIs =====
    Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
        Route::get('/dashboard/stats', [AnalyticsController::class, 'getStats']);
        Route::get('/users', [UserController::class, 'apiIndex']);
        Route::get('/users/{id}', [UserController::class, 'apiShow']);
        Route::post('/users/{id}/toggle', [UserController::class, 'apiToggle']);
        Route::get('/security-logs', [App\Http\Controllers\Admin\SecurityLogController::class, 'apiIndex']);
        Route::get('/analytics/transactions', [AnalyticsController::class, 'apiTransactions']);
    });
});

// =============================================
// Health Check
// =============================================
Route::get('/health', function () {
    return response()->json([
        'status' => 'ok',
        'timestamp' => now()->toDateTimeString(),
        'version' => '1.0.0',
    ]);
});
