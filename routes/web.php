<?php

use App\Http\Controllers\FoodSurplusController;
use Illuminate\Support\Facades\Route;

Route::resource('food-surpluses', FoodSurplusController::class);