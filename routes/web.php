<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\InventoryController;
use Illuminate\Support\Facades\Route;

// Redirect root to login
Route::get('/', function () {
    return redirect('/login');
});

// Auth Routes
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Produksi Routes
Route::middleware(['auth', 'role:produksi'])->prefix('produksi')->group(function () {
    Route::get('/dashboard', [ProduksiController::class, 'dashboard'])->name('produksi.dashboard');
});

// Inventory Routes
Route::middleware(['auth', 'role:inventory'])->prefix('inventory')->group(function () {
    Route::get('/dashboard', [InventoryController::class, 'dashboard'])->name('inventory.dashboard');
});
