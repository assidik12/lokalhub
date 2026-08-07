<?php

use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UmkmController;
use Illuminate\Support\Facades\Route;

// Public Front-end Routes
Route::get('/', [HomeController::class, 'index'])->name('home');

// News Articles Routes
Route::get('/berita', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/berita/{slug}', [ArticleController::class, 'show'])->name('articles.show');

// UMKM Directory Routes
Route::get('/umkm', [UmkmController::class, 'index'])->name('umkms.index');
Route::get('/umkm/{slug}', [UmkmController::class, 'show'])->name('umkms.show');

// Authenticated User Profile & Dashboard Redirect Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', fn() => redirect()->route('admin.dashboard'))->name('dashboard');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Admin Panel Routes (Protected by Auth & Role Admin)
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Admin Articles CRUD
    Route::get('/articles', [AdminDashboardController::class, 'articles'])->name('articles.index');
    Route::post('/articles', [AdminDashboardController::class, 'storeArticle'])->name('articles.store');
    Route::put('/articles/{article}', [AdminDashboardController::class, 'updateArticle'])->name('articles.update');
    Route::delete('/articles/{article}', [AdminDashboardController::class, 'destroyArticle'])->name('articles.destroy');

    // Admin UMKMs CRUD
    Route::get('/umkms', [AdminDashboardController::class, 'umkms'])->name('umkms.index');
    Route::post('/umkms', [AdminDashboardController::class, 'storeUmkm'])->name('umkms.store');
    Route::put('/umkms/{umkm}', [AdminDashboardController::class, 'updateUmkm'])->name('umkms.update');
    Route::delete('/umkms/{umkm}', [AdminDashboardController::class, 'destroyUmkm'])->name('umkms.destroy');
});

require __DIR__.'/auth.php';
