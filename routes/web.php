<?php

use Illuminate\Support\Facades\Route;


use App\Http\Controllers\BookController;

Route::get('/', [BookController::class,'index'])->name(name: 'books.index');
Route::get('/books/create', [BookController::class,'create'])->name(name: 'books.create');
Route::post('/books',[BookController::class,'store'])->name(name: 'books.store');
Route::delete('/books/{id}',[BookController::class,'destroy'])->name(name: 'books.destroy');
Route::get('/books/{id}/edit', [BookController::class,'edit'])->name(name: 'books.edit');
Route::post('/books/update',[BookController::class,'update'])->name(name: 'books.update');