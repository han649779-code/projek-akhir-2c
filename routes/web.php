<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

use App\Models\Claim;
use App\Models\News;
use App\Models\Announcement;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MerchantController;
use App\Http\Controllers\FoodSurplusController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AnnouncementController;


// ==================================================
// DASHBOARD + NOTIFIKASI + BERITA + PENGUMUMAN
// ==================================================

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

    // Berita yang sudah dipublikasikan
    $latestNews = News::where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('is_pinned')
        ->orderByDesc('published_at')
        ->take(3)
        ->get();

    // Pengumuman yang sudah dipublikasikan
    $latestAnnouncements = Announcement::where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('is_pinned')
        ->orderByDesc('published_at')
        ->take(3)
        ->get();

    return view('dashboard', compact(
        'pendingClaims',
        'latestNews',
        'latestAnnouncements'
    ));

})->name('dashboard');


// LOGIN DAN REGISTER
Route::middleware('guest')->group(function () {

    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register']);

    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login']);

});


// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// PROFILE
Route::middleware('auth')->group(function () {

    Route::get('/profile/edit', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::put('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

});


// MERCHANT
Route::resource('merchants', MerchantController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::resource('merchants', MerchantController::class)
    ->only(['index', 'show']);


// FOOD SURPLUS
Route::resource('food-surpluses', FoodSurplusController::class)
    ->except(['index', 'show'])
    ->middleware('auth');

Route::resource('food-surpluses', FoodSurplusController::class)
    ->only(['index', 'show']);


// CLAIM
Route::middleware('auth')->group(function () {

    Route::patch(
        'claims/{claim}/status',
        [ClaimController::class, 'updateStatus']
    )->name('claims.updateStatus');

    Route::resource('claims', ClaimController::class);

});


// BERITA PUBLIK
Route::get('/news', [NewsController::class, 'index'])
    ->name('news.index');

Route::get('/news/{news:slug}', [NewsController::class, 'show'])
    ->name('news.show');


// PENGUMUMAN PUBLIK
Route::get('/announcements', [AnnouncementController::class, 'index'])
    ->name('announcements.index');

Route::get('/announcements/{announcement:slug}', [AnnouncementController::class, 'show'])
    ->name('announcements.show');


// ADMIN: KELOLA BERITA DAN PENGUMUMAN
Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // BERITA
        Route::get('/news', [NewsController::class, 'adminIndex'])
            ->name('news.index');

        Route::get('/news/create', [NewsController::class, 'create'])
            ->name('news.create');

        Route::post('/news', [NewsController::class, 'store'])
            ->name('news.store');

        Route::get('/news/{news}/edit', [NewsController::class, 'edit'])
            ->name('news.edit');

        Route::put('/news/{news}', [NewsController::class, 'update'])
            ->name('news.update');

        Route::delete('/news/{news}', [NewsController::class, 'destroy'])
            ->name('news.destroy');

        Route::patch('/news/{news}/pin', [NewsController::class, 'togglePin'])
            ->name('news.pin');


        // PENGUMUMAN
        Route::get('/announcements', [AnnouncementController::class, 'adminIndex'])
            ->name('announcements.index');

        Route::get('/announcements/create', [AnnouncementController::class, 'create'])
            ->name('announcements.create');

        Route::post('/announcements', [AnnouncementController::class, 'store'])
            ->name('announcements.store');

        Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])
            ->name('announcements.edit');

        Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])
            ->name('announcements.update');

        Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])
            ->name('announcements.destroy');

        Route::patch('/announcements/{announcement}/pin', [AnnouncementController::class, 'togglePin'])
            ->name('announcements.pin');

    });


// SUPER ADMIN: PENGELOLAAN ADMIN
Route::middleware(['auth', 'superadmin'])
    ->prefix('superadmin')
    ->name('superadmin.')
    ->group(function () {

        // Pengelolaan akun Admin akan ditambahkan pada tahap berikutnya.

    });