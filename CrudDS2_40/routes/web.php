<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;

Route::resource('categorias', CategoriaController::class);

Route::get('/', function () {
    return view('categorias.index');
});

// ROTAS CRUD DE CATEGORIAS

// Listar todas as categorias
Route::get('/', [CategoriaController::class, 'index'])->name('categorias.index');

// Mostrar formulário de criação
Route::get('/categorias/create', [CategoriaController::class, 'create'])->name('categorias.create');

// Salvar nova categoria
Route::post('/categorias', [CategoriaController::class, 'store'])->name('categorias.store');

// Mostrar detalhes de uma categoria (opcional)
Route::get('/categorias/{categoria}', [CategoriaController::class, 'show'])->name('categorias.show');

// Mostrar formulário de edição
Route::get('/categorias/{categoria}/edit', [CategoriaController::class, 'edit'])->name('categorias.edit');

// Atualizar categoria existente
Route::put('/categorias/{categoria}', [CategoriaController::class, 'update'])->name('categorias.update');
Route::patch('/categorias/{categoria}', [CategoriaController::class, 'update']); // alternativa

// Excluir categoria
Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy'])->name('categorias.destroy');
