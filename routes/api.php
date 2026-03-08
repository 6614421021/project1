<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DessertController;

Route::apiResource('desserts', DessertController::class);