<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\FoodSurplusController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('merchants', MerchantController::class);

Route::resource('food-surpluses', FoodSurplusController::class);