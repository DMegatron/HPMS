<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\GatePassController;
use App\Http\Controllers\LeavePassController;
use App\Http\Controllers\HistoryController;
use Illuminate\Support\Facades\Route;

// Public landing
Route::get('/', [DashboardController::class, 'welcome'])->name('home');

// Dashboard (authenticated)
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Gate pass routes
Route::get('/gatePass', [GatePassController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('gatePass');
Route::post('/gatePass', [GatePassController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('gatePass.store');

// Leave pass page
Route::get('/leavePass', [LeavePassController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('leavePass');

    Route::post('/leavePass', [LeavePassController::class, 'store'])
    ->middleware(['auth', 'verified'])
    ->name('leavePass.store');

// History page
Route::get('/history', [HistoryController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('history');

// QR Code routes
Route::middleware(['auth', 'verified'])->prefix('qr')->name('qr.')->group(function () {
    Route::get('/gate-pass/{id}', [\App\Http\Controllers\QrCodeController::class, 'showGatePass'])->name('gatepass.show');
    Route::get('/gate-pass/{id}/download', [\App\Http\Controllers\QrCodeController::class, 'downloadGatePass'])->name('gatepass.download');
    Route::get('/leave-pass/{id}', [\App\Http\Controllers\QrCodeController::class, 'showLeavePass'])->name('leavepass.show');
    Route::get('/leave-pass/{id}/download', [\App\Http\Controllers\QrCodeController::class, 'downloadLeavePass'])->name('leavepass.download');
});

// Admin routes
Route::middleware(['auth', 'verified'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
    Route::post('/gate-pass/{id}/approve', [\App\Http\Controllers\AdminController::class, 'approveGatePass'])->name('gatepass.approve');
    Route::post('/gate-pass/{id}/reject', [\App\Http\Controllers\AdminController::class, 'rejectGatePass'])->name('gatepass.reject');
    Route::post('/leave-pass/{id}/approve', [\App\Http\Controllers\AdminController::class, 'approveLeavePass'])->name('leavepass.approve');
    Route::post('/leave-pass/{id}/reject', [\App\Http\Controllers\AdminController::class, 'rejectLeavePass'])->name('leavepass.reject');
});


Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
