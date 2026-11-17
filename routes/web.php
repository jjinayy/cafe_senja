<?php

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
});

Route::middleware('peran:manajer')->prefix('manajer')->name('manajer.')->group(function () {
    Route::resource('bahan', BahanUtamaController::class)->except('show');
    Route::resource('menu', MenuController::class)->except('show');
    Route::get('menu/{menu}/resep', [ResepController::class, 'edit'])->name('resep.edit');
    Route::put('menu/{menu}/resep', [ResepController::class, 'update'])->name('resep.update');
});