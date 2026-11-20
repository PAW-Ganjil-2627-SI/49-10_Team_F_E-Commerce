<?php

use App\Http\Controllers\AlamatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

// Halaman utama selalu menuju login
Route::get('/', function () {
    return redirect()->route('login');
});

// Login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

// Register
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// Halaman yang hanya bisa dibuka setelah login
Route::middleware('auth')->group(function () {

    Route::get('/katalog', [ProdukController::class, 'katalog'])
        ->name('katalog');

    Route::resource('produk', ProdukController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/alamat', [AlamatController::class, 'index'])->name('alamat.index');
    Route::get('/alamat/form/{id?}', [AlamatController::class, 'form'])->name('alamat.form');
    Route::post('/alamat/simpan', [AlamatController::class, 'simpan'])->name('alamat.simpan');
    Route::get('/alamat/utama/{id}', [AlamatController::class, 'jadikanUtama'])->name('alamat.utama');
    Route::get('/alamat/hapus/{id}', [AlamatController::class, 'hapus'])->name('alamat.hapus');
});
