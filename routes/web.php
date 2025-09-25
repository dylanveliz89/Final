<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Aquí se registran las rutas web de la aplicación. Estas rutas se cargan
| por el RouteServiceProvider dentro de un grupo que contiene el middleware
| "web". ¡Ahora crea algo genial!
|
*/

// Ruta raíz - Redirigir al login
Route::get('/', function () {
    return redirect()->route('login');
});

// Rutas de Autenticación (solo para invitados no autenticados)
Route::middleware('guest')->group(function () {
    // Mostrar formulario de login
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    
    // Procesar login
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Rutas protegidas (solo para usuarios autenticados)
Route::middleware('auth')->group(function () {
    // Dashboard principal
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    
    // Perfil de usuario
    Route::get('/profile', [DashboardController::class, 'profile'])->name('profile');
    
    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

// Rutas para administración de usuarios, roles y permisos
Route::middleware(['auth'])->group(function () {
    // Gestión de usuarios
    Route::resource('users', \App\Http\Controllers\UserController::class);
    
    // Gestión de roles
    Route::resource('roles', \App\Http\Controllers\RoleController::class);
    
    // Gestión de permisos
    Route::resource('permissions', \App\Http\Controllers\PermissionController::class)->except(['create', 'edit', 'show']);
});
