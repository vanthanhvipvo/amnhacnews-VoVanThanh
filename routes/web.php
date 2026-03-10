<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MusicController;
use App\Http\Controllers\TrangQuanTriController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\ImageController;
use App\Http\Controllers\LuudienController;
use App\Http\Controllers\UserController;
use Illuminate\Auth\Middleware\Authenticate as AuthMiddleware;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use App\Http\Middleware\AdminRoleMiddleware;

// ======= Ai cũng xem được bài viết & thư viện ảnh =======
Route::get('/', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/tin-noi-bat', [ArticleController::class, 'popular'])->name('articles.popular');
Route::get('/tin-trong-nuoc', [ArticleController::class, 'localNews'])->name('articles.local');
Route::get('/tin-quoc-te', [ArticleController::class, 'internationalNews'])->name('articles.international');
Route::get('/bai-viet/{article}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/images', [ImageController::class, 'index'])->name('images.index');
Route::get('/videos', [VideoController::class, 'index'])->name('videos.index');
Route::get('/luudien', [LuudienController::class, 'index'])->name('luudien.index');
Route::get('/luudien/{luudien}', [LuudienController::class, 'show'])->name('luudien.show');

Route::get('/trangquantri', [TrangQuanTriController::class, 'index'])->name('trangquantri.index');

// Music routes
Route::get('/music', [MusicController::class, 'index'])->name('music.index');
Route::get('/music/create', [MusicController::class, 'create'])->name('music.create');
Route::post('/music/store', [MusicController::class, 'store'])->name('music.store');
Route::get('/music/albums', [MusicController::class, 'getAlbums'])->name('music.albums');

// ========== Các route yêu cầu đăng nhập ==========
Route::middleware([AuthMiddleware::class, EnsureEmailIsVerified::class])->group(function () {

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Quản lý hồ sơ cá nhân
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Bình luận bài viết (user và admin)
    Route::post('/articles/{article}/comments', [ArticleController::class, 'storeComment'])->name('comments.store');

    // Cập nhật mật khẩu người dùng (admin)
    Route::post('/account/{user}/update-password', [UserController::class, 'updatePassword'])->name('account.updatePassword')->middleware(AdminRoleMiddleware::class);

    // Xóa người dùng (admin)
    Route::delete('/account/{user}', [UserController::class, 'destroy'])->name('account.destroy')->middleware(AdminRoleMiddleware::class);

    // Cập nhật thông tin người dùng (admin)
    Route::put('/account/{user}/update', [UserController::class, 'update'])->name('account.update');

    // Cập nhật mật khẩu tùy chỉnh
    Route::post('/update-password', [ProfileController::class, 'updatePassword'])->name('password.update.custom');

    // Thêm route đổi mật khẩu
    Route::get('/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('change.password');
    Route::post('/change-password', [ProfileController::class, 'changePassword'])->name('change.password.post');

    // Route mới cho form đổi mật khẩu trang quản trị
    Route::get('/trangquantri/change-password', function () {
        return view('trangquantri.change_password_form');
    })->name('trangquantri.change_password_form');




});

Route::middleware([AuthMiddleware::class, AdminRoleMiddleware::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // CRUD bài viết (trừ index, show)
        Route::resource('articles', ArticleController::class)->except(['index', 'show']);
        Route::resource('images', ImageController::class)->except(['index']);
        Route::resource('videos', VideoController::class)->except(['index', 'show']);
        Route::resource('luudien', LuudienController::class)->except(['index', 'show']);
        Route::resource('music', MusicController::class)->except(['index']);
    });

// ======= Routes mặc định của Laravel cho auth (login, register, etc.) =======
require __DIR__ . '/auth.php';
