<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\BookController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Welcome page
Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

// Dashboard page with all books
Route::get('/dashboard', function () {
    $books = \App\Models\Book::all();
    return Inertia::render('Dashboard', [
        'books' => $books
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

// Profile management (requires login)
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Book routes (requires login + email verification)
Route::middleware(['auth', 'verified'])->group(function () {
    // Page rendering
    Route::get('/books', [BookController::class, 'indexPage'])->name('books.index');
    Route::get('/books/create', [BookController::class, 'createPage'])->name('books.create');
    Route::get('/books/{book}/edit', [BookController::class, 'editPage'])->name('books.edit');

    // API actions
    Route::post('/books', [BookController::class, 'store'])->name('books.store');
    Route::put('/books/{book}', [BookController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [BookController::class, 'destroy'])->name('books.destroy');
});

require __DIR__.'/auth.php';
