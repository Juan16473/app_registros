<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VeterinarioController;

/*
|--------------------------------------------------------------------------
| Rutas de autenticación
|--------------------------------------------------------------------------
*/

// Mostrar formulario de login
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

// Procesar login
Route::post('/login', [AuthController::class, 'login']);

// Cerrar sesión
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Rutas de registro con rol
|--------------------------------------------------------------------------
*/

// Mostrar formulario de registro según rol (admin o veterinario)
Route::get('/register/{role}', [AuthController::class, 'showRegister'])
    ->where('role', 'admin|veterinario') // validamos roles permitidos
    ->name('register');

// Procesar registro
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');

/*
|--------------------------------------------------------------------------
| Rutas exclusivas para veterinario
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:veterinario'])->group(function () {
    Route::get('/veterinario/dashboard', [VeterinarioController::class, 'index'])
        ->name('veterinario.dashboard');
});

/*
|--------------------------------------------------------------------------
| Rutas exclusivas para administrador
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardController::class, 'admin'])
        ->name('dashboard.admin');
});

/*
|--------------------------------------------------------------------------
| Rutas protegidas (requieren login)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth'])->group(function () {
    // Dashboard principal (general)
    Route::get('/', [DashboardController::class, 'index'])->name('home');

    // Exportar animales (solo admin y empleado)
    Route::get('/animales/exportar', [AnimalController::class, 'exportarExcel'])
        ->name('animales.exportar')
        ->middleware('role:admin,empleado');

    // CRUD de animales (solo admin y empleado)
    Route::resource('animales', AnimalController::class)
        ->middleware('role:admin,empleado');
});
