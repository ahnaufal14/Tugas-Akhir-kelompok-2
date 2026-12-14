<?php

use App\Http\Controllers\DistributionController;
use Illuminate\Support\Facades\Route;

// Fitur Distributions (bukti penyaluran) - dipisahkan dari routes/web.php
Route::middleware('auth')->group(function () {
    Route::get('/distributions', [DistributionController::class, 'index'])
        ->name('distributions.index');

    Route::get('/claims/{claim}/distributions/create', [DistributionController::class, 'create'])
        ->name('distributions.create');

    Route::post('/claims/{claim}/distributions', [DistributionController::class, 'store'])
        ->name('distributions.store');

    Route::get('/distributions/{distribution}', [DistributionController::class, 'show'])
        ->name('distributions.show');

    Route::patch('/distributions/{distribution}/confirm', [DistributionController::class, 'confirm'])
        ->name('distributions.confirm');

    Route::delete('/distributions/{distribution}', [DistributionController::class, 'destroy'])
        ->name('distributions.destroy');
});
