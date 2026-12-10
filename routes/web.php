<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ManutencaoController;
use App\Http\Controllers\LimpezaController;
use App\Http\Controllers\SetorController;
use App\Http\Controllers\ResponsavelController;
use App\Http\Controllers\TipoLimpezaController;


// Página inicial
Route::get('/', function () {
    return redirect()->route('manutencao');
});


// Manutenção
Route::get('/manutencao', [ManutencaoController::class, 'index'])->name('manutencao');
Route::get('/manutencao/create', [ManutencaoController::class, 'create'])->name('manutencao.create');
Route::post('/manutencao', [ManutencaoController::class, 'store'])->name('manutencao.store');


// Limpeza
Route::get('/limpeza', [LimpezaController::class, 'index'])->name('limpeza');
Route::get('/limpeza/create', [LimpezaController::class, 'create'])->name('limpeza.create');
Route::post('/limpeza', [LimpezaController::class, 'store'])->name('limpeza.store');


// Setores
Route::get('/setores', [SetorController::class, 'index'])->name('setores');
Route::get('/setores/create', [SetorController::class, 'create'])->name('setores.create');
Route::post('/setores', [SetorController::class, 'store'])->name('setores.store');


// Responsáveis
Route::get('/responsaveis', [ResponsavelController::class, 'index'])->name('responsaveis');
Route::get('/responsaveis/create', [ResponsavelController::class, 'create'])->name('responsaveis.create');
Route::post('/responsaveis', [ResponsavelController::class, 'store'])->name('responsaveis.store');

// Edição de tipos de responsaveis
Route::get('/responsaveis/{id}/edit', [ResponsavelController::class, 'edit'])->name('responsaveis.edit');
Route::put('/responsaveis/{id}', [ResponsavelController::class, 'update'])->name('responsaveis.update');

// Exclusão de responsaveis
Route::delete('/responsaveis/{id}', [ResponsavelController::class, 'destroy'])->name('responsaveis.destroy');



// Edição de tipos de limpeza
Route::get('/tipo-limpeza', [TipoLimpezaController::class, 'index'])->name('tipo_limpeza');
Route::get('/tipo-limpeza/create', [TipoLimpezaController::class, 'create'])->name('tipo_limpeza.create');
Route::post('/tipo-limpeza', [TipoLimpezaController::class, 'store'])->name('tipo_limpeza.store');

// Edição de tipos de limpeza
Route::get('/tipo-limpeza/{id}/edit', [TipoLimpezaController::class, 'edit'])->name('tipo_limpeza.edit');
Route::put('/tipo-limpeza/{id}', [TipoLimpezaController::class, 'update'])->name('tipo_limpeza.update');

// Exclusão de tipos de limpeza
Route::delete('/tipo-limpeza/{id}', [TipoLimpezaController::class, 'destroy'])->name('tipo_limpeza.destroy');