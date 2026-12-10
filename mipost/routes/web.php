<?php

use App\Http\Controllers\Auth\WebAuthController;
use App\Http\Controllers\Web\DepartamentoController;
use App\Http\Controllers\Web\PersonaController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::middleware('guest')->group(function (): void {
    Route::get('/login', [WebAuthController::class, 'create'])->name('login');
    Route::post('/login', [WebAuthController::class, 'store'])
        ->middleware('throttle:6,1')
        ->name('login.store');
});

Route::middleware('auth')->group(function (): void {
    Route::view('/dashboard', 'dashboard')->name('dashboard');
    Route::post('/logout', [WebAuthController::class, 'destroy'])->name('logout');

    Route::get('/departamentos/papelera', [DepartamentoController::class, 'trash'])->name('departamentos.trash');
    Route::post('/departamentos/{departamento}/restaurar', [DepartamentoController::class, 'restore'])
        ->whereNumber('departamento')->name('departamentos.restore');
    Route::get('/departamentos/create', [DepartamentoController::class, 'create'])->name('departamentos.create');
    Route::get('/departamentos', [DepartamentoController::class, 'index'])->name('departamentos.index');
    Route::post('/departamentos', [DepartamentoController::class, 'store'])->name('departamentos.store');
    Route::get('/departamentos/{departamento}/edit', [DepartamentoController::class, 'edit'])
        ->whereNumber('departamento')->name('departamentos.edit');
    Route::get('/departamentos/{departamento}', [DepartamentoController::class, 'show'])
        ->whereNumber('departamento')->name('departamentos.show');
    Route::put('/departamentos/{departamento}', [DepartamentoController::class, 'update'])
        ->whereNumber('departamento')->name('departamentos.update');
    Route::delete('/departamentos/{departamento}', [DepartamentoController::class, 'destroy'])
        ->whereNumber('departamento')->name('departamentos.destroy');

    Route::get('/personas/papelera', [PersonaController::class, 'trash'])->name('personas.trash');
    Route::post('/personas/{persona}/restaurar', [PersonaController::class, 'restore'])
        ->whereNumber('persona')->name('personas.restore');
    Route::get('/personas/create', [PersonaController::class, 'create'])->name('personas.create');
    Route::get('/personas', [PersonaController::class, 'index'])->name('personas.index');
    Route::post('/personas', [PersonaController::class, 'store'])->name('personas.store');
    Route::get('/personas/{persona}/edit', [PersonaController::class, 'edit'])
        ->whereNumber('persona')->name('personas.edit');
    Route::get('/personas/{persona}', [PersonaController::class, 'show'])
        ->whereNumber('persona')->name('personas.show');
    Route::put('/personas/{persona}', [PersonaController::class, 'update'])
        ->whereNumber('persona')->name('personas.update');
    Route::delete('/personas/{persona}', [PersonaController::class, 'destroy'])
        ->whereNumber('persona')->name('personas.destroy');
});
