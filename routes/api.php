<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PassScannerController;
use App\Http\Controllers\Api\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

// Authentication routes (public)
Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

// Logout (protected)
Route::middleware('auth:sanctum')->post('logout', [AuthController::class, 'logout']);

// Pass Scanner API Routes (for Android app) - Admin only
Route::middleware(['auth:sanctum'])->group(function () {
    Route::prefix('pass')->group(function () {
        // Verify pass by QR code (JSON data)
        Route::post('verify', [PassScannerController::class, 'verifyPass']);
    });

    Route::prefix('scan')->group(function () {
        // Unified scanning endpoints (auto-detects exit/entry)
        Route::post('gatepass', [PassScannerController::class, 'scanGatePass']);
        Route::post('leavepass', [PassScannerController::class, 'scanLeavePass']);
        
        // Backward compatibility
        Route::post('gatepass/exit', [PassScannerController::class, 'scanGatePassExit']);
        Route::post('gatepass/entry', [PassScannerController::class, 'scanGatePassEntry']);
        Route::post('leavepass/exit', [PassScannerController::class, 'scanLeavePassExit']);
        Route::post('leavepass/entry', [PassScannerController::class, 'scanLeavePassEntry']);
    });
});
