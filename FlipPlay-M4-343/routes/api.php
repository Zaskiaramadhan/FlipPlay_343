<?php

use App\Http\Controllers\MediaController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// CRUD Media. parameters() memastikan wildcard bernama {media} (bukan {medium})
Route::apiResource('media', MediaController::class)->parameters(['media' => 'media']);

// Pengguna: daftar & detail saja (data dibuat lewat seeder)
Route::apiResource('users', UserController::class)->only(['index', 'show']);

// Custom action: koleksi media milik pengguna (relasi many-to-many)
Route::get('/users/{user}/collection', [UserController::class, 'collection']);
Route::post('/users/{user}/collection', [UserController::class, 'addToCollection']);
Route::delete('/users/{user}/collection/{media}', [UserController::class, 'removeFromCollection']);
