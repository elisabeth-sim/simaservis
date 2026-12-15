<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CekStatusController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\PemakaianPartController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\SukuCadangController;
use App\Http\Controllers\TiketController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CekStatusController::class, 'index'])->name('cek-status');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin dan pemilik
    Route::middleware('role:admin,pemilik')->group(function () {
        Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('/laporan/excel', [LaporanController::class, 'excel'])->name('laporan.excel');
    });

    // Admin dan teknisi (teknisi hanya tiket miliknya, dicek di controller)
    Route::middleware('role:admin,teknisi')->group(function () {
        Route::get('/tiket', [TiketController::class, 'index'])->name('tiket.index');
        Route::get('/tiket/{tiket}', [TiketController::class, 'show'])
            ->whereNumber('tiket')->name('tiket.show');
        Route::post('/tiket/{tiket}/status', [TiketController::class, 'ubahStatus'])
            ->whereNumber('tiket')->name('tiket.status');
        Route::post('/tiket/{tiket}/biaya', [PembayaranController::class, 'ubahBiaya'])
            ->whereNumber('tiket')->name('tiket.biaya');

        Route::post('/tiket/{tiket}/part', [PemakaianPartController::class, 'store'])
            ->whereNumber('tiket')->name('tiket.part.store');
        Route::delete('/tiket/{tiket}/part/{pemakaian}', [PemakaianPartController::class, 'destroy'])
            ->whereNumber(['tiket', 'pemakaian'])->name('tiket.part.destroy');
    });

    // Khusus admin
    Route::middleware('role:admin')->group(function () {
        Route::resource('pelanggan', PelangganController::class)->except('show');

        Route::get('/tiket/create', [TiketController::class, 'create'])->name('tiket.create');
        Route::post('/tiket', [TiketController::class, 'store'])->name('tiket.store');
        Route::post('/tiket/{tiket}/teknisi', [TiketController::class, 'tugaskan'])
            ->whereNumber('tiket')->name('tiket.tugaskan');
        Route::post('/tiket/{tiket}/bayar', [PembayaranController::class, 'bayar'])
            ->whereNumber('tiket')->name('tiket.bayar');
        Route::get('/tiket/{tiket}/nota', [PembayaranController::class, 'nota'])
            ->whereNumber('tiket')->name('tiket.nota');

        Route::resource('pengguna', PenggunaController::class)->except(['show', 'destroy']);
        Route::patch('/pengguna/{pengguna}/status', [PenggunaController::class, 'toggleAktif'])
            ->whereNumber('pengguna')->name('pengguna.status');

        Route::resource('suku-cadang', SukuCadangController::class)
            ->except('show')
            ->parameters(['suku-cadang' => 'sukuCadang']);
    });

    // Rute uji hak akses (hapus setelah selesai dites)
    Route::get('/uji/admin', fn () => 'Halaman khusus admin')->middleware('role:admin');
    Route::get('/uji/teknisi', fn () => 'Halaman khusus teknisi')->middleware('role:teknisi');
});