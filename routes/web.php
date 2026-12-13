<?php

use App\Http\Controllers\AlamatController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VoucherController;
use App\Http\Controllers\EkspedisiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

Route::middleware('auth')->group(function () {

    Route::get('/katalog', [ProdukController::class, 'katalog'])
        ->name('katalog');

    Route::resource('produk', ProdukController::class);

    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');

    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profil.update');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profil.password');

    Route::get('/alamat', [AlamatController::class, 'index'])->name('alamat.index');
    Route::get('/alamat/form/{id?}', [AlamatController::class, 'form'])->name('alamat.form');
    Route::post('/alamat/simpan', [AlamatController::class, 'simpan'])->name('alamat.simpan');
    Route::get('/alamat/utama/{id}', [AlamatController::class, 'jadikanUtama'])->name('alamat.utama');
    Route::get('/alamat/hapus/{id}', [AlamatController::class, 'hapus'])->name('alamat.hapus');
});

Route::resource('vouchers', VoucherController::class);
Route::get('/ekspedisi', [EkspedisiController::class, 'index'])->name('ekspedisi.index');


    Route::resource('ekspedisi', EkspedisiController::class)->except(['index', 'show']);

Route::get('/api/test', function () {
    return response()->json([
        'status' => 'success',
        'message' => 'API Fashion Store berhasil diakses',
        'data' => [
            [
                'id' => 1,
                'nama_produk' => 'Kemeja',
                'harga' => 150000
            ],
            [
                'id' => 2,
                'nama_produk' => 'Celana Jeans',
                'harga' => 200000
            ],
            [
                'id' => 3,
                'nama_produk' => 'Jaket',
                'harga' => 250000
            ]
        ]
    ]);
});