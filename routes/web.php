<?php

use App\Http\Controllers\Admin\ActividadController as AdminActividadController;
use App\Http\Controllers\Admin\CitaController as AdminCitaController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Medico\CitaController as MedicoCitaController;
use App\Http\Controllers\Medico\DashboardController as MedicoDashboardController;
use App\Http\Controllers\Medico\HistorialController;
use App\Http\Controllers\Paciente\CitaController as PacienteCitaController;
use App\Http\Controllers\Paciente\DashboardController as PacienteDashboardController;
use App\Http\Controllers\PersonalController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
    Route::get('/usuarios', [AdminDashboardController::class, 'index'])->name('usuarios');
    Route::get('/citas', [AdminCitaController::class, 'index'])->name('citas');
    Route::get('/actividad', [AdminActividadController::class, 'index'])->name('actividad');

    Route::get('/personal/registrar', [PersonalController::class, 'create'])->name('personal.create');
    Route::post('/personal/registrar', [PersonalController::class, 'store'])->name('personal.store');
    Route::get('/personal/roles', [PersonalController::class, 'roles'])->name('roles');
    Route::post('/personal/roles/{id}', [PersonalController::class, 'actualizarRol'])->name('roles.update');
    Route::delete('/personal/{id}', [PersonalController::class, 'destroy'])->name('personal.destroy');
});

Route::middleware(['auth', 'medico'])->prefix('medico')->name('medico.')->group(function () {
    Route::get('/dashboard', [MedicoDashboardController::class, 'index'])->name('dashboard');
    Route::get('/citas', [MedicoCitaController::class, 'index'])->name('citas');
    Route::get('/pacientes', [HistorialController::class, 'pacientes'])->name('pacientes');
    Route::get('/pacientes/{paciente}/historial', [HistorialController::class, 'show'])->name('pacientes.historial');
    Route::post('/pacientes/{paciente}/historial', [HistorialController::class, 'store'])->name('pacientes.historial.store');
});

Route::middleware(['auth', 'paciente'])->prefix('paciente')->name('paciente.')->group(function () {
    Route::get('/dashboard', [PacienteDashboardController::class, 'index'])->name('dashboard');
    Route::get('/citas/agendar', [PacienteCitaController::class, 'agendar'])->name('citas.agendar');
    Route::post('/citas', [PacienteCitaController::class, 'store'])->name('citas.store');
    Route::get('/citas', [PacienteCitaController::class, 'index'])->name('citas');
    Route::delete('/citas/{cita}', [PacienteCitaController::class, 'destroy'])->name('citas.destroy');
});

require __DIR__.'/auth.php';
