<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MerchantController;

// Halaman utama
Route::get('/', function () {
    return view('welcome');
});

// Route CRUD Merchant
Route::middleware('auth')->group(function () {
    Route::resource('merchants', MerchantController::class);
});
