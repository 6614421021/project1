<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DessertController;

Route::apiResource('dessert', DessertController::class)
    ->names('api.dessert');