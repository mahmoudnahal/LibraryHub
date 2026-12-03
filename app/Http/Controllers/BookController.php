<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->q, fn($query, $term) => $query->where(function ($w) use ($term) {
                $w->where('title', 'like', "%{$term}%")
                    ->orWhere('author', 'like', "%{$term}%");
            }))
            ->when($request->category, fn($query, $id) => $query->where('category_id', $id))
            ->orderBy('title')
            ->paginate(8)
            ->withQueryString();

        return view('books.index', [
            'books' => $books,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function show(Book $book)
    {
        $book->load('category');
        $activeLoan = auth()->user()->loans()->active()->where('book_id', $book->id)->exists();

        return view('books.show', compact('book', 'activeLoan'));
    }
}
