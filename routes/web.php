<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BookController;

// Show the books index at the root URL
Route::get('/', [BookController::class, 'index'])->name('books.index');

// Books listing (index)
Route::get('/books', [BookController::class, 'index']);

// View a single book by ID or QR token
Route::get('/books/{id}', [BookController::class, 'show'])->name('books.show');