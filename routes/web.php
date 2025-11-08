<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\RatingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [BookController::class, 'index'])->name('books.index');
Route::get('/top-authors', [AuthorController::class, 'topAuthors'])->name('authors.top');
Route::get('/rating/create', [RatingController::class, 'create'])->name('rating.create');
Route::post('/rating', [RatingController::class, 'store'])->name('rating.store');
Route::get('/books/by-author/{author}', [BookController::class, 'getBooksByAuthor'])->name('books.by-author');
