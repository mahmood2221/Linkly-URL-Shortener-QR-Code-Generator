<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LinkController;
use Illuminate\Support\Facades\Route;

Route::get('/', [LinkController::class, 'index'])->name('links.index');

Route::post('/shorten', [LinkController::class, 'store'])
    ->middleware('throttle:shorten-links')
    ->name('links.store');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [LinkController::class, 'dashboard'])->name('dashboard');
    Route::delete('/links/{link}', [LinkController::class, 'destroy'])->name('links.destroy');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// يجب أن يبقى هذا المسار في النهاية دائماً
Route::get('/{code}', [LinkController::class, 'redirect'])->name('links.redirect');
