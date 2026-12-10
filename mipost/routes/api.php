<?php

use App\Http\Controllers\Api\DepartamentoController as ApiDepartamentoController;
use App\Http\Controllers\Api\PersonaController as ApiPersonaController;
use App\Http\Controllers\Auth\ApiAuthController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [ApiAuthController::class, 'store'])
    ->middleware('throttle:6,1')
    ->name('api.login');

Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(function (): void {
    Route::get('/me', [ApiAuthController::class, 'show'])->name('api.me');
    Route::post('/logout', [ApiAuthController::class, 'destroy'])->name('api.logout');

    Route::get('/departamentos/papelera', [ApiDepartamentoController::class, 'trash']);
    Route::post('/departamentos/{departamento}/restaurar', [ApiDepartamentoController::class, 'restore'])
        ->whereNumber('departamento');
    Route::get('/departamentos', [ApiDepartamentoController::class, 'index']);
    Route::post('/departamentos', [ApiDepartamentoController::class, 'store']);
    Route::get('/departamentos/{departamento}', [ApiDepartamentoController::class, 'show'])
        ->whereNumber('departamento');
    Route::put('/departamentos/{departamento}', [ApiDepartamentoController::class, 'update'])
        ->whereNumber('departamento');
    Route::delete('/departamentos/{departamento}', [ApiDepartamentoController::class, 'destroy'])
        ->whereNumber('departamento');

    Route::get('/personas/papelera', [ApiPersonaController::class, 'trash']);
    Route::post('/personas/{persona}/restaurar', [ApiPersonaController::class, 'restore'])
        ->whereNumber('persona');
    Route::get('/personas', [ApiPersonaController::class, 'index']);
    Route::post('/personas', [ApiPersonaController::class, 'store']);
    Route::get('/personas/{persona}', [ApiPersonaController::class, 'show'])
        ->whereNumber('persona');
    Route::put('/personas/{persona}', [ApiPersonaController::class, 'update'])
        ->whereNumber('persona');
    Route::delete('/personas/{persona}', [ApiPersonaController::class, 'destroy'])
        ->whereNumber('persona');
});
