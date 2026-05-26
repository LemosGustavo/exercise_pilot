<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\UserController;
use App\Http\Middleware\EnsureUserIsActive;

// ==========================================
// 1. RUTAS PÚBLICAS
// ==========================================
// Endpoint de autenticación para obtener el token de acceso
Route::post('/login', [AuthController::class, 'login']);


// ==========================================
// 2. RUTAS PROTEGIDAS (Requieren Token Sanctum)
// ==========================================
Route::middleware('auth:sanctum')->group(function () {

    // Revocación del token actual (Cierre de sesión)
    Route::post('/logout', [AuthController::class, 'logout']);

    // CRUD completo de Categorías (nombre, descripción, estado)
    Route::apiResource('categories', CategoryController::class);

    // CRUD completo de Usuarios (nombre, email, rol, estado)
    Route::apiResource('users', UserController::class);

    // ==========================================
    // 3. CAPA DE SEGURIDAD INTERNA (Filtro de Estado)
    // ==========================================
    // Solo usuarios autenticados Y activos pueden operar sobre los artículos
    Route::middleware(EnsureUserIsActive::class)->group(function () {

        // CRUD completo de Artículos (título, contenido, slug, estado, autor, categorías)
        Route::apiResource('articles', ArticleController::class);

    });
});
