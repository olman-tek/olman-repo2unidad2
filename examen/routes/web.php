<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AutoController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/autos');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::resource('autos', AutoController::class)->only(['index', 'create', 'store', 'edit', 'update']);
});