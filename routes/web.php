<?php

use App\Http\Controllers\PasswordController;
use App\Http\Controllers\Kasir\KasirPelangganController;
use App\Http\Controllers\Manajer\DataController;
use App\Http\Controllers\Manajer\StokMasukController;
use App\Http\Controllers\Manajer\LaporanController;
use App\Http\Controllers\Kasir\KasirMenuController;
use App\Http\Controllers\Kasir\KasirOrderanController;
use App\Http\Controllers\Manajer\ResepController;
use App\Http\Controllers\Manajer\MenuController;
use App\Http\Controllers\Manajer\BahanUtamaController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::get('/login', [LoginController::class, 'tampil'])->name('login');
Route::post('/login', [LoginController::class, 'proses']);

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'keluar'])->name('logout');
    Route::get('/ganti-password', [PasswordController::class, 'form'])->name('password.ganti');
    Route::post('/ganti-password', [PasswordController::class, 'simpan']);
});

Route::middleware('peran:manajer')->prefix('manajer')->name('manajer.')->group(function () {
    Route::resource('bahan', BahanUtamaController::class)->except('show');
    Route::resource('menu', MenuController::class)->except('show');
    Route::get('resep', [ResepController::class, 'index'])->name('resep.index');
    Route::get('menu/{menu}/resep', [ResepController::class, 'edit'])->name('resep.edit');
    Route::put('menu/{menu}/resep', [ResepController::class, 'update'])->name('resep.update');
    Route::get('laporan/penjualan', [LaporanController::class, 'penjualan'])->name('laporan.penjualan');
    Route::get('laporan/bahan-menipis', [LaporanController::class, 'bahanMenipis'])->name('laporan.menipis');
    Route::get('laporan/margin', [LaporanController::class, 'margin'])->name('laporan.margin');
    Route::get('stok-masuk', [StokMasukController::class, 'index'])->name('stok.index');
    Route::post('stok-masuk', [StokMasukController::class, 'store'])->name('stok.simpan');
    Route::get('data', [DataController::class, 'index'])->name('data');
    Route::post('data/impor', [DataController::class, 'impor'])->name('data.impor');
    Route::post('data/sinkron-harga', [DataController::class, 'sinkronHarga'])->name('data.sinkron');
});

Route::middleware('peran:kasir')->prefix('kasir')->name('kasir.')->group(function () {
    Route::get('/menu', [KasirMenuController::class, 'index'])->name('menu');
    Route::get('/orderan', [KasirOrderanController::class, 'index'])->name('orderan');
    Route::post('/orderan', [KasirOrderanController::class, 'store'])->name('orderan.simpan');
    Route::patch('/orderan/{orderan}/status', [KasirOrderanController::class, 'ubahStatus'])->name('orderan.status');
    Route::post('/orderan/{orderan}/batal', [KasirOrderanController::class, 'batalkan'])->name('orderan.batal');
    Route::get('/orderan/{orderan}/struk', [KasirOrderanController::class, 'struk'])->name('struk');
    Route::get('/pelanggan', [KasirPelangganController::class, 'index'])->name('pelanggan');
    Route::post('/pelanggan/reset-password', [KasirPelangganController::class, 'resetPassword'])->name('reset');
});