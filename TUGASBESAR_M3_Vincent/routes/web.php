<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\EkspedisiController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('ekspedisi.index'));


Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);


Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    
    Route::get('/ekspedisi', [EkspedisiController::class, 'index'])->name('ekspedisi.index');

    
    Route::middleware('role:admin')->group(function () {
        Route::resource('ekspedisi', EkspedisiController::class)->except(['index', 'show']);
    });
});