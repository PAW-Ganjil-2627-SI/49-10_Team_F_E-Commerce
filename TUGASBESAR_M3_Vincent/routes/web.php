<?php

use App\Http\Controllers\EkspedisiController;
use Illuminate\Support\Facades\Route;

// Route::get('/', fn  () => redirect()->route('ekspedisi.index'));


Route::get('/', function () {
    return view('welcome');
});



Route::get('ekspedisi', function () {
	return view('ekspedisi.index');
});


Route::resource('ekspedisi', EkspedisiController::class)->except(['show']);
