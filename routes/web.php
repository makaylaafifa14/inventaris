<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\RuanganController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\InventarisController;
use App\Http\Controllers\RiwayatController;
use App\Http\Controllers\DashboardController;




Route::get('/', function () {
    return redirect()->route('kategori.index');
});

Route::resource('kategori', KategoriController::class);
Route::resource('supplier', SupplierController::class);
Route::resource('ruangan', RuanganController::class);
Route::resource('barang', BarangController::class);
Route::resource('inventaris', InventarisController::class);
Route::resource('riwayat', RiwayatController::class);

Route::get('/',[DashboardController::class,'index'])->name('dashboard');

Route::resource('kategori',KategoriController::class);

Route::resource('supplier',SupplierController::class);

Route::resource('ruangan',RuanganController::class);

Route::resource('barang',BarangController::class);

Route::resource('inventaris',InventarisController::class);

Route::resource('riwayat',RiwayatController::class);