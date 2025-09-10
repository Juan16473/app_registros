<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AnimalController;
use App\Http\Controllers\AuthController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Aquí van las rutas que estarán disponibles a través de la API.
| Por defecto están protegidas con Sanctum si las pones dentro de 
| Route::middleware('auth:sanctum').
|
*/

// Ruta pública de prueba
Route::get('/ping', function () {
    return response()->json(['message' => 'API funcionando ✅']);
});

// 🔹 Rutas de autenticación API
Route::post('/register', [AuthController::class, 'register']); // registro de usuario
Route::post('/login', [AuthController::class, 'login']);       // login API

// 🔹 Rutas protegidas con token
Route::middleware('auth:sanctum')->group(function () {
    // Usuario autenticado
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // CRUD de Animales
    Route::get('/animales', [AnimalController::class, 'index']);   // listar
    Route::post('/animales', [AnimalController::class, 'store']);  // crear
    Route::get('/animales/{id}', [AnimalController::class, 'show']); // ver detalle
    Route::put('/animales/{id}', [AnimalController::class, 'update']); // actualizar
    Route::delete('/animales/{id}', [AnimalController::class, 'destroy']); // eliminar
});
