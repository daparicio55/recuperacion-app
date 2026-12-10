<?php

use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\EtiquetaController;
use App\Http\Controllers\MarcaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/categorias',[CategoriaController::class,'index'])->name('categorias.index');
Route::post('/categorias',[CategoriaController::class,'store'])->name('categorias.store');
Route::get('/categorias/create',[CategoriaController::class,'create'])->name('categorias.create');
Route::get('/categorias/{id}',[CategoriaController::class,'show'])->name('categorias.show');
Route::put('/categorias/{id}',[CategoriaController::class,'update'])->name('categorias.update');
Route::delete('/categorias/{id}',[CategoriaController::class,'destroy'])->name('categorias.destroy');
Route::get('/categorias/{id}/edit',[CategoriaController::class,'edit'])->name('categorias.edit');

Route::get('/etiquetas',[EtiquetaController::class,'index'])->name('etiquetas.index');
Route::post('/etiquetas',[EtiquetaController::class,'store'])->name('etiquetas.store');
Route::get('/etiquetas/create',[EtiquetaController::class,'create'])->name('etiquetas.create');
Route::get('/etiquetas/{id}',[EtiquetaController::class,'show'])->name('etiquetas.show');
Route::put('/etiquetas/{id}',[EtiquetaController::class,'update'])->name('etiquetas.update');
Route::delete('/etiquetas/{id}',[EtiquetaController::class,'destroy'])->name('etiquetas.destroy');
Route::get('/etiquetas/{id}/edit',[EtiquetaController::class,'edit'])->name('etiquetas.edit');