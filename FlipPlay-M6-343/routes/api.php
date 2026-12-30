<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\StudioController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// ===== PUBLIC =====
Route::prefix('auth')->group(function () {
    Route::post('register', [AuthController::class, 'register']);
    Route::post('login', [AuthController::class, 'login']);

    // protected: harus login
    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
    });
});

Route::apiResource('media', MediaController::class)
    ->only(['index', 'show'])->parameters(['media' => 'media']);

// ===== PROTECTED (auth:api) =====
Route::middleware('auth:api')->group(function () {
    Route::apiResource('users', UserController::class)->only(['index', 'show']);
    Route::get('/users/{user}/collection', [UserController::class, 'collection']);
    Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
    Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);

    // ===== CREATOR STUDIO (auth:api dulu, baru role:creator) =====
    Route::middleware('role:creator')->prefix('studio')->group(function () {
        Route::apiResource('media', StudioController::class)->parameters(['media' => 'media']);
    });
});
