<?php

use App\Http\Controllers\Api\SyncController;
use App\Http\Controllers\Api\UserInfoController;
use Illuminate\Support\Facades\Route;

Route::get('/userinfo', [UserInfoController::class, 'show'])
    ->middleware(['auth:api', 'throttle:120,1'])
    ->name('api.userinfo');

Route::prefix('internal/sync')
    ->middleware(['sync.token', 'throttle:1200,1'])
    ->group(function (): void {
        Route::post('/pegawai', [SyncController::class, 'syncPegawai'])->name('api.sync.pegawai');
        Route::post('/mahasiswa', [SyncController::class, 'syncMahasiswa'])->name('api.sync.mahasiswa');
    });
