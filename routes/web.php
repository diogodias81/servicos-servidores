<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LimpezaController;
use App\Http\Controllers\ManutencaoController;
use App\Http\Controllers\ResponsavelController;
use App\Http\Controllers\SetorController;
use App\Http\Controllers\TipoLimpezaController;
use Illuminate\Support\Facades\Route;

// Autenticação (públicas,  apenas visitantes,quem nao esta autenticado+)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/cadastro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'register']);
});

// Sistema interno (protegido)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/', fn () => redirect()->route('manutencao'));

    // Manutenção
    Route::prefix('manutencao')->name('manutencao')->group(function () {
        Route::get('/', [ManutencaoController::class, 'index']);
        Route::get('/create', [ManutencaoController::class, 'create'])->name('.create');
        Route::post('/', [ManutencaoController::class, 'store'])->name('.store');
        Route::get('/{id}/edit', [ManutencaoController::class, 'edit'])->name('.edit');
        Route::put('/{id}', [ManutencaoController::class, 'update'])->name('.update');
        Route::delete('/{id}', [ManutencaoController::class, 'destroy'])->name('.destroy');
    });

    // Limpeza
    Route::prefix('limpeza')->name('limpeza')->group(function () {
        Route::get('/', [LimpezaController::class, 'index']);
        Route::get('/create', [LimpezaController::class, 'create'])->name('.create');
        Route::post('/', [LimpezaController::class, 'store'])->name('.store');
        Route::get('/{id}/edit', [LimpezaController::class, 'edit'])->name('.edit');
        Route::put('/{id}', [LimpezaController::class, 'update'])->name('.update');
        Route::delete('/{id}', [LimpezaController::class, 'destroy'])->name('.destroy');
    });

    // Responsáveis
    Route::prefix('responsaveis')->name('responsaveis')->group(function () {
        Route::get('/', [ResponsavelController::class, 'index']);
        Route::get('/create', [ResponsavelController::class, 'create'])->name('.create');
        Route::post('/', [ResponsavelController::class, 'store'])->name('.store');
        Route::get('/{id}/edit', [ResponsavelController::class, 'edit'])->name('.edit');
        Route::put('/{id}', [ResponsavelController::class, 'update'])->name('.update');
        Route::delete('/{id}', [ResponsavelController::class, 'destroy'])->name('.destroy');
    });

    // Tipos de limpeza
    Route::prefix('tipo-limpeza')->name('tipo_limpeza')->group(function () {
        Route::get('/', [TipoLimpezaController::class, 'index']);
        Route::get('/create', [TipoLimpezaController::class, 'create'])->name('.create');
        Route::post('/', [TipoLimpezaController::class, 'store'])->name('.store');
        Route::get('/{id}/edit', [TipoLimpezaController::class, 'edit'])->name('.edit');
        Route::put('/{id}', [TipoLimpezaController::class, 'update'])->name('.update');
        Route::delete('/{id}', [TipoLimpezaController::class, 'destroy'])->name('.destroy');
    });

    // Setores
    Route::prefix('setores')->name('setores')->group(function () {
        Route::get('/', [SetorController::class, 'index']);
        Route::get('/create', [SetorController::class, 'create'])->name('.create');
        Route::post('/', [SetorController::class, 'store'])->name('.store');
    });
});