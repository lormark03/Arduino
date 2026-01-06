<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\BookController;

// Endpoint used by scanners/Arduino to POST scanned QR URLs
Route::post('/fetch-student-data', [BookController::class, 'fetchStudentData']);

Route::get('/books/{id}', [BookController::class, 'show']);
