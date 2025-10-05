<?php

/*
|--------------------------------------------------------------------------
| Example: How to Add Admin Routes
|--------------------------------------------------------------------------
|
| This is an EXAMPLE file showing how to protect routes with the admin middleware.
| Copy the relevant sections to your routes/web.php file as needed.
|
*/

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return view('welcome');
});

// Authenticated user routes (both admin and regular users)
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// ADMIN ONLY ROUTES
// Only users with admin role can access these routes
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    
    // Admin dashboard
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('dashboard');
    
    // User management
    Route::get('/users', function () {
        $users = \App\Models\User::all();
        return view('admin.users.index', compact('users'));
    })->name('users.index');
    
    // Add more admin routes here as needed
    // Route::get('/settings', [AdminController::class, 'settings'])->name('settings');
    // Route::post('/settings', [AdminController::class, 'updateSettings'])->name('settings.update');
    
});

require __DIR__.'/auth.php';
