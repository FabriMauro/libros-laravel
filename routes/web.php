<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('index');
Route::get('/libros', [BookController::class, 'index'])->name('books.index');
// Ruta para mostrar el formulario de creación de un nuevo libro
Route::get('/libros/crear', [BookController::class, 'create'])->name('books.create');
// Ruta para almacenar un nuevo libro
Route::post('/libros/crear', [BookController::class, 'store'])->name('books.store');
// Ruta para mostrar un libro específico
Route::get('/libros/{book}', [BookController::class, 'show'])->name('books.show');
// Ruta para mostrar el formulario de edición de un libro específico
Route::get('/libros/{book}/editar', [BookController::class, 'edit'])->name('books.edit');
// Ruta para actualizar un libro específico
Route::put('/libros/{book}/editar', [BookController::class, 'update'])->name('books.update');
//ruta para eliminar un libro específico
Route::delete('/libros/{book}', [BookController::class, 'destroy'])->name('books.destroy');
