<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Claim;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\FoodSurplusController;
use App\Http\Controllers\ClaimController;

// Dashboard + Notifikasi Claim Masuk
Route::get('/', function () {

    $pendingClaims = collect();

    if (Auth::check()) {
        $pendingClaims = Claim::with([
            'user',
            'foodSurplus.merchant'
        ])
        ->where('status', 'pending')
        ->whereHas('foodSurplus.merchant', function ($query) {
            $query->where('user_id', Auth::id());
        })
        ->latest()
        ->get();
    }

    return view('dashboard', compact('pendingClaims'));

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