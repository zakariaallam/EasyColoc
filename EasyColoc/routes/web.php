<?php

use App\Http\Controllers\AdhesionController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ColocationController;
use App\Http\Controllers\InvitationsController;
use App\Http\Controllers\ProfileController;
use App\Models\Categorie;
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
Route::get('/colocation',[ColocationController::class,'index'])->middleware(['auth', 'verified'])->name('colocation');
Route::get('/colocation/{colocation}',[ColocationController::class,'show'])->middleware(['auth', 'verified'])->name('colocation.show');
Route::post('/colocation',[ColocationController::class,'store'])->middleware(['auth', 'verified'])->name('colocation.store');

// Invitation 
Route::get('invitation/{token}',[InvitationsController::class,'index']);
Route::post('invitation/{id}',[InvitationsController::class,'sendInvitation'])->middleware(['auth', 'verified'])->name('send.invitation');
Route::post('invitation/accept/{token}',[InvitationsController::class,'Invitationaccept'])->middleware(['auth', 'verified'])->name('invitation.accept');

// Categorie
Route::get('categorie',[CategorieController::class,'store'])->middleware(['auth', 'verified'])->name('categorie.store');

require __DIR__.'/auth.php';
