<?php

use App\Http\Controllers\Api\ArticleApiController;
use App\Http\Controllers\Api\UmkmApiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    // Articles API
    Route::get('/articles/featured', [ArticleApiController::class, 'featured']);
    Route::get('/articles', [ArticleApiController::class, 'index']);
    Route::get('/articles/{slug}', [ArticleApiController::class, 'show']);
    Route::post('/articles', [ArticleApiController::class, 'store']);
    Route::put('/articles/{article}', [ArticleApiController::class, 'update']);
    Route::delete('/articles/{article}', [ArticleApiController::class, 'destroy']);

    // UMKMs API
    Route::get('/umkms/verified', [UmkmApiController::class, 'verified']);
    Route::get('/umkms', [UmkmApiController::class, 'index']);
    Route::get('/umkms/{slug}', [UmkmApiController::class, 'show']);
    Route::post('/umkms', [UmkmApiController::class, 'store']);
    Route::put('/umkms/{umkm}', [UmkmApiController::class, 'update']);
    Route::delete('/umkms/{umkm}', [UmkmApiController::class, 'destroy']);
});
