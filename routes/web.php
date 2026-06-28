<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\PersonalController;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {

    Route::get('/personal/registrar', [PersonalController::class, 'create'])
        ->name('personal.create');

    Route::post('/personal/registrar', [PersonalController::class, 'store'])
        ->name('personal.store');

    Route::get('/personal/roles', [PersonalController::class, 'roles'])
        ->name('roles.index');

    Route::post('/personal/roles/{id}', [PersonalController::class, 'actualizarRol'])
        ->name('roles.update');

    Route::delete('/personal/{id}', [PersonalController::class, 'destroy'])
        ->name('personal.destroy');

});

require __DIR__.'/auth.php';
