<?php

use App\Http\Controllers\AdhesionController;
use App\Http\Controllers\CategorieController;
use App\Http\Controllers\ColocationController;
use App\Http\Controllers\DepenserController;
use App\Http\Controllers\InvitationsController;
use App\Http\Controllers\PaiementsController;
use App\Http\Controllers\ProfileController;
use App\Models\Paiements;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard',[DepenserController::class,'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// colocation 
Route::get('/colocation',[ColocationController::class,'index'])->middleware(['auth', 'verified'])->name('colocation');
Route::get('/colocation/{colocation}',[ColocationController::class,'show'])->middleware(['auth', 'verified'])->name('colocation.show');
Route::post('/colocation',[ColocationController::class,'store'])->middleware(['auth', 'verified'])->name('colocation.store');
Route::post('/colocation/{colocation}',[ColocationController::class,'update'])->middleware(['auth', 'verified'])->name('colocation.quitter');

// Invitation 
Route::get('invitation/{token}',[InvitationsController::class,'index'])->middleware(['auth', 'verified']);
Route::post('invitation/{id}',[InvitationsController::class,'sendInvitation'])->middleware(['auth', 'verified'])->name('send.invitation');
Route::post('invitation/accept/{token}',[InvitationsController::class,'Invitationaccept'])->middleware(['auth', 'verified'])->name('invitation.accept');

// depenser 
Route::post('depenser/{colocation}',[DepenserController::class,'store'])->middleware(['auth', 'verified'])->name('depenser.store');
Route::get('depenser/{colocation}',[DepenserController::class,'show'])->middleware(['auth', 'verified'])->name('depenser.index');

// Categorie
Route::post('categorie/{id}',[CategorieController::class,'store'])->middleware(['auth', 'verified'])->name('categorie.store');

// admin 
Route::get('admin',[AdhesionController::class,'index'])->middleware(['auth', 'verified'])->name('admin.dashboard');

// Paiements
Route::post('/stripe/pay/{apayer}', [PaiementsController::class, 'store'])->name('stripe.pay');
Route::get('/stripe/success/{apayer}', [PaiementsController::class, 'success'])->name('stripe.success');
Route::get('/stripe/cancel', [PaiementsController::class, 'cancel'])->name('stripe.cancel');

require __DIR__.'/auth.php';
