<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;

class BookController extends Controller
{
    // ===== Web / Inertia Methods =====
    public function indexPage()
    {
        $books = Book::all();
        return Inertia::render('Dashboard', ['books' => $books]);
    }

    public function createPage()
    {
        return Inertia::render('Book/Create');
    }

    public function editPage(Book $book)
    {
        return Inertia::render('Book/Edit', ['book' => $book]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        Book::create([
            'id'      => Str::uuid(),
            'title'   => $request->title,
            'author'  => $request->author,
            'user_id' => $request->user()->id,
        ]);

        return redirect()->route('books.index')->with('success', 'Book created successfully');
    }

    public function update(Request $request, Book $book)
    {
        $request->validate([
            'title'  => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        $book->update($request->only('title', 'author'));

        return redirect()->route('books.index')->with('success', 'Book updated successfully');
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Book deleted successfully');
    }

    // ===== API Methods =====
    public function apiIndex()
    {
        return response()->json(Book::all());
    }

    public function apiStore(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        $book = Book::create([
            'id' => Str::uuid(),
            'title' => $request->title,
            'author' => $request->author,
            'user_id' => $request->user()->id,
        ]);

        return response()->json($book, 201);
    }

    public function apiShow(Book $book)
    {
        return response()->json($book);
    }

    public function apiUpdate(Request $request, Book $book)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
        ]);

        $book->update($request->only('title', 'author'));

        return response()->json($book);
    }

    public function apiDestroy(Book $book)
    {
        $book->delete();
        return response()->json(null, 204);
    }
}
