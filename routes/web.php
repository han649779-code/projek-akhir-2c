@'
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
use App\Http\Controllers\ChatController;
use App\Http\Controllers\RatingController;
use App\Http\Controllers\FoodCommentController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\AnnouncementController;

Route::get('/', function () {
    $pendingClaims = collect();

    if (Auth::check()) {
        $pendingClaims = Claim::with(['user', 'foodSurplus.merchant'])
            ->where('status', 'pending')
            ->whereHas('foodSurplus.merchant', function ($query) {
                $query->where('user_id', Auth::id());
            })
            ->latest()
            ->get();
    }

    $latestNews = News::where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('is_pinned')
        ->orderByDesc('published_at')
        ->take(3)
        ->get();

    $latestAnnouncements = Announcement::where('status', 'published')
        ->whereNotNull('published_at')
        ->where('published_at', '<=', now())
        ->orderByDesc('is_pinned')
        ->orderByDesc('published_at')
        ->take(3)
        ->get();

    return view('dashboard', compact('pendingClaims', 'latestNews', 'latestAnnouncements'));
})->name('dashboard');

Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

Route::resource('merchants', MerchantController::class)
    ->except(['index', 'show'])->middleware('auth');
Route::resource('merchants', MerchantController::class)->only(['index', 'show']);

Route::resource('food-surpluses', FoodSurplusController::class)
    ->except(['index', 'show'])->middleware('auth');
Route::resource('food-surpluses', FoodSurplusController::class)->only(['index', 'show']);

Route::middleware('auth')->group(function () {
    Route::patch('claims/{claim}/status', [ClaimController::class, 'updateStatus'])
        ->name('claims.updateStatus');
    Route::resource('claims', ClaimController::class);
});

Route::middleware('auth')->prefix('chat')->name('chat.')->group(function () {
    Route::get('/merchants', [ChatController::class, 'merchants'])->name('merchants');
    Route::get('/conversations', [ChatController::class, 'conversations'])->name('conversations');
    Route::post('/conversations', [ChatController::class, 'start'])->name('start');
    Route::get('/conversations/{conversation}/messages', [ChatController::class, 'messages'])->name('messages');
    Route::post('/conversations/{conversation}/messages', [ChatController::class, 'send'])->name('send');
});

Route::post('/claims/{claim}/ratings', [RatingController::class, 'store'])
    ->middleware('auth')->name('claims.ratings.store');

Route::post('/food-surpluses/{foodSurplus}/comments', [FoodCommentController::class, 'store'])
    ->middleware('auth')->name('food-surpluses.comments.store');

Route::delete('/food-comments/{comment}', [FoodCommentController::class, 'destroy'])
    ->middleware('auth')->name('food-comments.destroy');

Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/announcements', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/announcements/{announcement:slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/news', [NewsController::class, 'adminIndex'])->name('news.index');
    Route::get('/news/create', [NewsController::class, 'create'])->name('news.create');
    Route::post('/news', [NewsController::class, 'store'])->name('news.store');
    Route::get('/news/{news}/edit', [NewsController::class, 'edit'])->name('news.edit');
    Route::put('/news/{news}', [NewsController::class, 'update'])->name('news.update');
    Route::delete('/news/{news}', [NewsController::class, 'destroy'])->name('news.destroy');
    Route::patch('/news/{news}/pin', [NewsController::class, 'togglePin'])->name('news.pin');

    Route::get('/announcements', [AnnouncementController::class, 'adminIndex'])->name('announcements.index');
    Route::get('/announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('/announcements', [AnnouncementController::class, 'store'])->name('announcements.store');
    Route::get('/announcements/{announcement}/edit', [AnnouncementController::class, 'edit'])->name('announcements.edit');
    Route::put('/announcements/{announcement}', [AnnouncementController::class, 'update'])->name('announcements.update');
    Route::delete('/announcements/{announcement}', [AnnouncementController::class, 'destroy'])->name('announcements.destroy');
    Route::patch('/announcements/{announcement}/pin', [AnnouncementController::class, 'togglePin'])->name('announcements.pin');
});

Route::middleware(['auth', 'superadmin'])->prefix('superadmin')->name('superadmin.')->group(function () {
    // Pengelolaan akun Admin akan ditambahkan pada tahap berikutnya.
});
