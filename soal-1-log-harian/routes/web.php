<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DailyLogController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\VerificationController;
use App\Http\Middleware\CheckHasBawahan;
use Illuminate\Support\Facades\Route;

// Guest routes
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    // Logout
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    
    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    
    // Daily Logs CRUD
    Route::resource('logs', DailyLogController::class);
    Route::get('logs-export-pdf', [DailyLogController::class, 'exportPdf'])->name('logs.export-pdf');
    
    // Verification (only for users with subordinates)
    Route::middleware(CheckHasBawahan::class)->group(function () {
        Route::get('verification', [VerificationController::class, 'index'])->name('verification.index');
        Route::get('verification/{log}', [VerificationController::class, 'show'])->name('verification.show');
        Route::post('verification/{log}/approve', [VerificationController::class, 'approve'])->name('verification.approve');
        Route::post('verification/{log}/reject', [VerificationController::class, 'reject'])->name('verification.reject');
    });
});
