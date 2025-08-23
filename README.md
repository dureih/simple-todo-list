# Book CRUD App 📚

This project is a simple **Book CRUD (Create, Read, Update, Delete)** application built with **Laravel** and **Vue (Inertia.js)**.

## Features
- Add new books
- View list of books
- Edit book details
- Delete books

## Example Code

Here’s a sample route from the project:

```php
// routes/web.php
Route::resource('books', BookController::class);

