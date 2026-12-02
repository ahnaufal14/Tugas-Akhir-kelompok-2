<?php

use App\Http\Controllers\MerchantController;
use App\Http\Controllers\ProfileController;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    /** @var User $user */
$user = Auth::user();

    $merchants = $user->merchants()->latest()->get();

    $totalMerchants = $merchants->count();

    $pendingMerchants = $merchants
        ->where('status_verifikasi', 'pending')
        ->count();

    $verifiedMerchants = $merchants
        ->where('status_verifikasi', 'verified')
        ->count();

    return view('dashboard', compact(
        'merchants',
        'totalMerchants',
        'pendingMerchants',
        'verifiedMerchants'
    ));
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::resource('merchants', MerchantController::class);

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

require __DIR__.'/auth.php';

