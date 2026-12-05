<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.proses');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/dashboard', fn () => view('dashboard'))->name('dashboard');

    // Rute uji hak akses (hapus setelah selesai dites)
    Route::get('/uji/admin', fn () => 'Halaman khusus admin')->middleware('role:admin');
    Route::get('/uji/teknisi', fn () => 'Halaman khusus teknisi')->middleware('role:teknisi');
});