<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterKonsumenController;
use App\Http\Controllers\Auth\RegisterTukangController;
use App\Http\Controllers\DashboardTukangController;
use App\Http\Controllers\PenilaianController;
use App\Http\Controllers\PesananKonsumenController;
use App\Http\Controllers\ProfilTukangController;
use App\Http\Controllers\TukangPublikController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TukangPublikController::class, 'index'])->name('beranda');
Route::get('/tukang/{tukang}', [TukangPublikController::class, 'show'])->name('tukang.show');
Route::get('/tukang/{tukang}/ulasan', [TukangPublikController::class, 'arahkanPenilaian'])
    ->middleware('auth:konsumen')
    ->name('tukang.ulasan.redirect');

Route::middleware('guest:tukang,konsumen')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');

    Route::get('/daftar/tukang', [RegisterTukangController::class, 'create'])->name('register.tukang');
    Route::post('/daftar/tukang', [RegisterTukangController::class, 'store'])->name('register.tukang.store');

    Route::get('/daftar/konsumen', [RegisterKonsumenController::class, 'create'])->name('register.konsumen');
    Route::post('/daftar/konsumen', [RegisterKonsumenController::class, 'store'])->name('register.konsumen.store');
});

Route::post('/logout', [LoginController::class, 'destroy'])
    ->middleware('auth:tukang,konsumen')
    ->name('logout');

Route::middleware('auth:konsumen')->group(function () {
    Route::post('/tukang/{tukang}/pesanan', [PesananKonsumenController::class, 'store'])->name('pesanan.store');
    Route::get('/pesanan', [PesananKonsumenController::class, 'index'])->name('pesanan.index');
    Route::post('/pesanan/{pesanan}/penilaian', [PenilaianController::class, 'store'])->name('penilaian.store');
});

Route::middleware('auth:tukang')->group(function () {
    Route::get('/dashboard/tukang', [DashboardTukangController::class, 'index'])->name('tukang.dashboard');
    Route::patch('/pesanan/{pesanan}/status', [DashboardTukangController::class, 'updateStatus'])->name('pesanan.status.update');
    Route::get('/dashboard/tukang/profil', [ProfilTukangController::class, 'edit'])->name('tukang.profil.edit');
    Route::put('/dashboard/tukang/profil', [ProfilTukangController::class, 'update'])->name('tukang.profil.update');
});
