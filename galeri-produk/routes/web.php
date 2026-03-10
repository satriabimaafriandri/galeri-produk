<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\IsAdminMiddleware; // <-- Panggil class Middleware di sini

// Rute Tamu (Belum Login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister']);
    Route::post('/register', [AuthController::class, 'register']);
});

// Rute Terautentikasi (User & Admin)
Route::middleware('auth')->group(function () {
    Route::get('/', [HomeController::class, 'index']);
    Route::get('/product/{id}', [HomeController::class, 'show']);
    Route::post('/product/{id}/comment', [HomeController::class, 'comment']);
    Route::post('/logout', [AuthController::class, 'logout']);

    // Grup Admin (Menggunakan Class Middleware dengan format array)
    Route::middleware([IsAdminMiddleware::class])->prefix('admin')->group(function () {
        Route::resource('products', ProductController::class);
    });
});