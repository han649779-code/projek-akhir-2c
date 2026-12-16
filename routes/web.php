<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Claim;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\FoodSurplusController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\FoodCommentController;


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


// PROFILE (Hanya bisa diakses setelah registrasi & login)
Route::middleware('auth')->group(function () {

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

});


// MERCHANT
// Route tambah, simpan, edit, update, hapus harus didaftarkan
// sebelum route detail agar alamat /create tidak dianggap sebagai ID.
Route::resource('merchants', MerchantController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

// Daftar dan detail merchant bisa dilihat Guest.
Route::resource('merchants', MerchantController::class)
    ->only(['index', 'show']);


// FOOD SURPLUS
// Route tambah, simpan, edit, update, hapus didaftarkan lebih dahulu.
Route::resource('food-surpluses', FoodSurplusController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

// Daftar dan detail makanan bisa dilihat Guest.
Route::resource('food-surpluses', FoodSurplusController::class)
    ->only(['index', 'show']);


// CLAIM
// Semua aktivitas claim wajib login.
Route::middleware('auth')->group(function () {

    Route::patch(
        'claims/{claim}/status',
        [ClaimController::class, 'updateStatus']
    )->name('claims.updateStatus');

    Route::resource('claims', ClaimController::class);

});
// CHAT USER DAN MERCHANT
Route::middleware('auth')->prefix('chat')->name('chat.')->group(function () {
    Route::get('/merchants', [ChatController::class, 'merchants'])->name('merchants');
    Route::get('/conversations', [ChatController::class, 'conversations'])->name('conversations');
    Route::post('/conversations', [ChatController::class, 'start'])->name('start');
    Route::get('/conversations/{conversation}/messages', [ChatController::class, 'messages'])->name('messages');
    Route::post('/conversations/{conversation}/messages', [ChatController::class, 'send'])->name('send');
});

// RATING MERCHANT DAN MAKANAN
Route::post('/claims/{claim}/ratings', [RatingController::class, 'store'])
    ->middleware('auth')
    ->name('claims.ratings.store');

// KOMENTAR MAKANAN
Route::post('/food-surpluses/{foodSurplus}/comments', [FoodCommentController::class, 'store'])
    ->middleware('auth')
    ->name('food-surpluses.comments.store');

Route::delete('/food-comments/{comment}', [FoodCommentController::class, 'destroy'])
    ->middleware('auth')
    ->name('food-comments.destroy');