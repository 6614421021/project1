<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DessertController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth','verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile',[ProfileController::class,'edit'])->name('profile.edit');
    Route::patch('/profile',[ProfileController::class,'update'])->name('profile.update');
    Route::delete('/profile',[ProfileController::class,'destroy'])->name('profile.destroy');

    Route::get('/dessert',[DessertController::class,'index'])->name('dessert.index');

    Route::get('/dessert/create',[DessertController::class,'create'])->name('dessert.create');

    Route::post('/dessert/store',[DessertController::class,'store'])->name('dessert.store');

    Route::get('/dessert/{dessert}',[DessertController::class,'show'])->name('dessert.show');

    Route::get('/dessert/{dessert}/edit',[DessertController::class,'edit'])->name('dessert.edit');

    Route::put('/dessert/{dessert}',[DessertController::class,'update'])->name('dessert.update');

    Route::delete('/dessert/{dessert}',[DessertController::class,'destroy'])->name('dessert.destroy');

});

require __DIR__.'/auth.php';