<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\FoodSurplusController;
use App\Http\Controllers\ClaimController;

// Dashboard
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Login dan Register
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);
});

// Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Merchant hanya bisa diakses setelah login
Route::resource('merchants', MerchantController::class)
    ->middleware('auth');

// Food Surplus hanya bisa diakses setelah login
Route::resource('food-surpluses', FoodSurplusController::class)
    ->middleware('auth');

// Claims hanya bisa diakses setelah login
Route::middleware('auth')->group(function () {
    Route::patch(
        'claims/{claim}/status',
        [ClaimController::class, 'updateStatus']
    )->name('claims.updateStatus');

    Route::resource('claims', ClaimController::class);
});