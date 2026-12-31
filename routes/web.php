<?php

use App\Http\Controllers\BarangController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\DetailPenjualanController;
use App\Http\Controllers\GudangController;
use App\Http\Controllers\HutangController;
use App\Http\Controllers\MasukController;
use App\Http\Controllers\PembeliController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\PiutangController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::get('/masuk', [MasukController::class, 'create'])->name('login');
    Route::post('/masuk', [MasukController::class, 'store']);
});

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [MasukController::class, 'destroy'])->name('keluar');
    Route::get('/', BerandaController::class)->name('beranda');

    Route::resource('barang', BarangController::class)->except('show');
    Route::resource('supplier', SupplierController::class)->except('show');
    Route::resource('pembeli', PembeliController::class)->except('show');
    Route::resource('gudang', GudangController::class)->except('show');
    Route::post('/gudang/{gudang}/pindah', [GudangController::class, 'pindah'])->name('gudang.pindah');

    Route::resource('penjualan', PenjualanController::class)->except('edit', 'update');
    Route::get('/detail-penjualan', DetailPenjualanController::class)->name('detail-penjualan.index');
    Route::redirect('/detail-penjualan/create', '/penjualan/create');
    Route::resource('hutang', HutangController::class)->except('show', 'edit', 'update');
    Route::resource('piutang', PiutangController::class)->except('show', 'edit', 'update');
});
