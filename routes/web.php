<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Ez a meglévő oldalad, ami kilistázza a könyveket és mutatja a formot
Route::get('/konyvek', [BookController::class, 'index']);
Route::get('/konyvek/{book}/edit', [BookController::class, 'edit'])->name('books.edit');
Route::put('/konyvek/{book}', [BookController::class, 'update'])->name('books.update');
Route::delete('/konyvek/{book}', [BookController::class, 'destroy'])->name('books.destroy');

// Ez az ÚJ útvonal, ami elmenti a formból küldött adatokat
Route::post('/konyvek/store', [BookController::class, 'store'])->name('books.store');

// Új szerző mentése
Route::post('/szerzok/store', [BookController::class, 'storeAuthor'])->name('authors.store');

// Új kiadó mentése
Route::post('/kiadok/store', [BookController::class, 'storePublisher'])->name('publishers.store');

Route::post('/kategóriák/store', [BookController::class, 'storeCategory'])->name('categories.store');