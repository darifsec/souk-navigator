<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReviewController;
use App\Http\Controllers\ShopController;
use Illuminate\Support\Facades\Route;

// ── Public routes ──────────────────────────────────────────────────────────────
Route::get('/', [ShopController::class, 'index'])->name('home');
Route::get('/shops', [ShopController::class, 'index'])->name('shops.index');

// ── Authenticated routes ───────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    // IMPORTANT: /shops/create MUST come before /shops/{shop}
    Route::get('/shops/create', [ShopController::class, 'create'])->name('shops.create');
    Route::post('/shops', [ShopController::class, 'store'])->name('shops.store');
    Route::get('/shops/{shop}/edit', [ShopController::class, 'edit'])->name('shops.edit');
    Route::put('/shops/{shop}', [ShopController::class, 'update'])->name('shops.update');
    Route::delete('/shops/{shop}', [ShopController::class, 'destroy'])->name('shops.destroy');
    Route::delete('/photos/{photo}', [ShopController::class, 'destroyPhoto'])->name('photos.destroy');

    // Reviews
    Route::post('/shops/{shop}/reviews', [ReviewController::class, 'store'])->name('reviews.store');

    // Profile (from Breeze)
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Dashboard
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});

// /shops/{shop} must be AFTER the auth group to avoid catching /shops/create
Route::get('/shops/{shop}', [ShopController::class, 'show'])->name('shops.show');

require __DIR__ . '/auth.php';
