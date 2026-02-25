<?php

use App\Http\Controllers\AdhesionController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// colocation 
Route::get('/colocation',[AdhesionController::class,'index'])->middleware(['auth', 'verified'])->name('colocation');
Route::get('/colocation/{id}',[AdhesionController::class,'show'])->middleware(['auth', 'verified'])->name('colocation.show');
Route::post('/colocation/{id}',[AdhesionController::class,'store'])->middleware(['auth', 'verified'])->name('colocation.store');

require __DIR__.'/auth.php';
