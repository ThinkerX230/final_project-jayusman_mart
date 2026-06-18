<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReportController;

Route::get('/', function () {
    return view('welcome');
});


Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth'])
    ->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Grouping route yang hanya bisa diakses oleh Manager
Route::middleware(['auth', 'role:manager'])->group(function () {
    Route::get('/manager/report', [ReportController::class, 'index'])->name('manager.report');
    Route::get('/manager/report/print-transaction', [ReportController::class, 'printTransaction'])->name('manager.print.transaction');
    Route::get('/manager/report/print-stock', [ReportController::class, 'printStock'])->name('manager.print.stock');
});

Route::get('/dashboard', [DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

// Route khusus proses Kasir & Gudang
Route::middleware(['auth'])->group(function () {
    Route::post('/kasir/transaksi', [DashboardController::class, 'simulasiTransaksi'])->name('kasir.transaksi');
    Route::post('/gudang/update-stok', [DashboardController::class, 'updateStok'])->name('gudang.update_stok');
});

Route::middleware(['auth', 'role:owner'])->group(function () {
    Route::post('/owner/products/store', [DashboardController::class, 'storeProduct'])->name('owner.products.store');
});

require __DIR__.'/auth.php';
