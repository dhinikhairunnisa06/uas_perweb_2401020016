<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\PermintaanController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/permintaan');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'form'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/permintaan', [PermintaanController::class, 'index'])->name('permintaan.index');
    Route::post('/permintaan', [PermintaanController::class, 'store'])->name('permintaan.store');
    Route::get('/permintaan/{permintaan}', [PermintaanController::class, 'show'])->name('permintaan.show');
    Route::patch('/permintaan/{permintaan}/batal', [PermintaanController::class, 'batal'])->name('permintaan.batal');
    Route::patch('/permintaan/{permintaan}/putusan', [PermintaanController::class, 'putusan'])->name('permintaan.putusan');
});