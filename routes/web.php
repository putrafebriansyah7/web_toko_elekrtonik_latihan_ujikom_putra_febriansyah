<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;

Route::get('/', function () {
    return redirect()->route('login');
})->middleware('guest:admin');

Route::middleware('guest:admin')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth:admin')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');
    Route::post('/dashboard/upload-image', [DashboardController::class, 'uploadImage'])->name('dashboard.uploadImage');
    Route::resource('barang', BarangController::class);
    Route::get('/api/barangs', [BarangController::class, 'apiIndex'])->name('barang.api');
    Route::resource('admin', AdminController::class);
    Route::resource('penjualan', PenjualanController::class);
    Route::get('penjualan/print-struk/{penjualan}', [PenjualanController::class, 'printStruk'])->name('penjualan.printStruk');
    Route::resource('detailpenjualan', DetailPenjualanController::class);
    Route::get('detailpenjualan/print-struk/{noBon}', [DetailPenjualanController::class, 'printStruk'])->name('detailpenjualan.printStruk');
});


