<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\PostController;
use App\Models\Categoria;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
Route::resource('posts', PostController::class);
Route::resource('categorias', CategoriaController::class)->except('show');
Route::patch('posts1/{post}', [PostController::class, 'cambiarEstado'])->name('posts.cambiarestado');
