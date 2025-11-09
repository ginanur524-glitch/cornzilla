<?php

use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CorndogController;
use Illuminate\Support\Facades\Route;

// Halaman utama → langsung redirect ke corndogs index
Route::get('/', function() {
    return redirect()->route('corndogs.index');
});

Route::get('/dashboard', [ProfileController::class, 'dashboard'])
    ->middleware('auth')
    ->name('dashboard');

// Group middleware auth untuk profile & corndogs
Route::middleware('auth')->group(function () {
    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Corndog CRUD
    Route::resource('corndogs', CorndogController::class);
});

// Auth routes (login, register, logout)
require __DIR__.'/auth.php';
