<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\FoodSurplusController;

// Dashboard utama
Route::get('/', function () {
    return view('dashboard');
})->name('dashboard');

// Merchant
Route::resource('merchants', MerchantController::class);

// Food Surplus
Route::resource('food-surpluses', FoodSurplusController::class);