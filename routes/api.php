<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Login route
Route::post('/login', [AuthController::class, 'login']);

// Routes that require token authentication
Route::middleware('auth:sanctum')->prefix('v1')->group(function () {

    // Book API CRUD routes
    Route::get('/books', [BookController::class, 'apiIndex']);
    Route::post('/books', [BookController::class, 'apiStore']);
    Route::get('/books/{book}', [BookController::class, 'apiShow']);
    Route::put('/books/{book}', [BookController::class, 'apiUpdate']);
    Route::delete('/books/{book}', [BookController::class, 'apiDestroy']);

    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);
});
