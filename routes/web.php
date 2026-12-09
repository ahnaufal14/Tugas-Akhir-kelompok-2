<?php

use App\Http\Controllers\MerchantController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\FoodSurplusController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\Admin\MerchantVerificationController;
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

// Food Surplus CRUD
Route::resource('food-surpluses', FoodSurplusController::class);

Route::middleware('auth')->group(function () {
    Route::resource('merchants', MerchantController::class);

    Route::get('/claims', [ClaimController::class, 'index'])
        ->name('claims.index');

    Route::get('/claims/create', [ClaimController::class, 'create'])
        ->name('claims.create');

    Route::post('/claims', [ClaimController::class, 'store'])
        ->name('claims.store');

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {
Route::get('/claims', [ClaimController::class, 'adminIndex'])
    ->name('claims.index');

Route::patch('/claims/{id}/approve', [ClaimController::class, 'approve'])
    ->name('claims.approve');

Route::patch('/claims/{id}/reject', [ClaimController::class, 'reject'])
    ->name('claims.reject');
        Route::get('/merchants', [MerchantVerificationController::class, 'index'])
            ->name('merchants.index');

        Route::patch('/merchants/{id}/approve', [MerchantVerificationController::class, 'approve'])
            ->name('merchants.approve');

        Route::patch('/merchants/{id}/reject', [MerchantVerificationController::class, 'reject'])
            ->name('merchants.reject');
    });

require __DIR__.'/auth.php';
