<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\SukuCadangApiController;
use App\Http\Controllers\Api\TiketApiController;
use Illuminate\Support\Facades\Route;

// Publik (jumlah permintaan dibatasi)
Route::post('/login', [AuthApiController::class, 'login'])->middleware('throttle:10,1');
Route::get('/tiket/{noTiket}', [TiketApiController::class, 'show'])->middleware('throttle:30,1');
Route::get('/suku-cadang', [SukuCadangApiController::class, 'index'])->middleware('throttle:30,1');

// Perlu token (header Authorization: Bearer <token>)
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/tiket/{tiket}/status', [TiketApiController::class, 'ubahStatus'])->whereNumber('tiket');
    Route::post('/logout', [AuthApiController::class, 'logout']);
});