<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProduksiController;
use App\Http\Controllers\FormulationController;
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
    Route::get('/workorder/create', [ProduksiController::class, 'createWorkorder'])->name('produksi.workorder.create');
    Route::post('/workorder/store', [ProduksiController::class, 'storeWorkorder'])->name('produksi.workorder.store');
    Route::post('/workorder/{id}/release', [ProduksiController::class, 'releaseWorkorder'])->name('produksi.workorder.release');
    Route::delete('/workorder/{id}', [ProduksiController::class, 'deleteWorkorder'])->name('produksi.workorder.delete');

    // Formulation Routes
    Route::get('/formulation', [FormulationController::class, 'index'])->name('produksi.formulation.index');
    Route::get('/formulation/create', [FormulationController::class, 'create'])->name('produksi.formulation.create');
    Route::post('/formulation', [FormulationController::class, 'store'])->name('produksi.formulation.store');
    Route::get('/formulation/{id}/edit', [FormulationController::class, 'edit'])->name('produksi.formulation.edit');
    Route::put('/formulation/{id}', [FormulationController::class, 'update'])->name('produksi.formulation.update');
    Route::delete('/formulation/{id}', [FormulationController::class, 'destroy'])->name('produksi.formulation.destroy');
    Route::get('/formulation/{id}/items', [FormulationController::class, 'getItems'])->name('produksi.formulation.items');
});

// Inventory Routes
Route::middleware(['auth', 'role:inventory'])->prefix('inventory')->group(function () {
    Route::get('/dashboard', [InventoryController::class, 'dashboard'])->name('inventory.dashboard');
    
    // Warehouse Transfer Routes
    Route::get('/transfer/create', [InventoryController::class, 'createTransfer'])->name('inventory.transfer.create');
    Route::post('/transfer/store', [InventoryController::class, 'storeTransfer'])->name('inventory.transfer.store');
    Route::get('/workorder/{id}/items', [InventoryController::class, 'getWorkorderItems'])->name('inventory.workorder.items');
    
    // Add Stock Route
    Route::post('/stock/add', [InventoryController::class, 'addStock'])->name('inventory.stock.add');
    
    // Complete Workorder Route
    Route::post('/workorder/{id}/complete', [InventoryController::class, 'completeWorkorder'])->name('inventory.workorder.complete');
});
