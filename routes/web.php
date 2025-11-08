<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\LaporanController;


Route::get('/', function () {
    return view('welcome');
});


Route::get('home', function () {
    return view('home');
});

// // produk
// Route::controller(ProdukController::class)->group(function () {
//     Route::get('tampil-produk', 'index')->name('produk.index');
//     Route::get('create-produk', 'create')->name('produk.create');
//     Route::post('tampil-produk', 'store')->name('produk.store');
//     Route::get('produk/edit/{id}', 'edit')->name('produk.edit');
//     Route::post('produk/update/{id}', 'update')->name('produk.update');
//     Route::post('produk/delete/{id}', 'destroy')->name('produk.destroy');
//     Route::get('produk/export/excel', [ProdukController::class, 'excel'])->name('produk.excel');
//     Route::get('produk/export/pdf', [ProdukController::class, 'pdf'])->name('produk.pdf');
//     Route::get('produk/chart', [ProdukController::class, 'chart'])->name('produk.chart');
// });
// // kategori
// Route::controller(KategoriController::class)->group(function () {
//     Route::get('tampil-kategori', 'index')->name('kategori.index');
//     Route::get('create-kategori', 'create')->name('kategori.create');
//     Route::post('tampil-kategori', 'store')->name('kategori.store');
//     Route::get('kategori/edit/{id}', 'edit')->name('kategori.edit');
//     Route::post('kategori/update/{id}', 'update')->name('kategori.update');
//     Route::post('kategori/delete/{id}', 'destroy')->name('kategori.destroy');
// });


// ==========================
// ROUTE PRODUK
// ==========================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('tampil-produk', [ProdukController::class, 'index'])->name('produk.index');
    Route::get('create-produk', [ProdukController::class, 'create'])->name('produk.create');
    Route::post('tampil-produk', [ProdukController::class, 'store'])->name('produk.store');
    Route::get('produk/edit/{id}', [ProdukController::class, 'edit'])->name('produk.edit');
    Route::post('produk/update/{id}', [ProdukController::class, 'update'])->name('produk.update');
    Route::post('produk/delete/{id}', [ProdukController::class, 'destroy'])->name('produk.destroy');
    Route::get('produk/export/excel', [ProdukController::class, 'excel'])->name('produk.excel');
    Route::get('produk/export/pdf', [ProdukController::class, 'pdf'])->name('produk.pdf');
    Route::get('produk/chart', [ProdukController::class, 'chart'])->name('produk.chart');
});

// ==========================
// ROUTE KATEGORI
// ==========================
Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('tampil-kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::get('create-kategori', [KategoriController::class, 'create'])->name('kategori.create');
    Route::post('tampil-kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::get('kategori/edit/{id}', [KategoriController::class, 'edit'])->name('kategori.edit');
    Route::post('kategori/update/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::post('kategori/delete/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');
});


// Laporan
Route::get('/laporan', [LaporanController::class , 'index'])->middleware('auth' , 'kasir')->name('laporan.index');

