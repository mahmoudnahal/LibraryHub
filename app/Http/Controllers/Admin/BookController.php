<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
    public function index()
    {
        $books = Book::with('category')->orderBy('title')->paginate(10);

        return view('admin.books.index', compact('books'));
    }

    public function create()
    {
        return view('admin.books.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['available'] = $data['copies'];
        Book::create($data);

        return redirect()->route('admin.books.index')->with('success', 'Book added.');
    }

    public function edit(Book $book)
    {
        return view('admin.books.edit', [
            'book' => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book)
    {
        $data = $this->validated($request, $book);
        $borrowed = $book->loans()->whereNull('returned_at')->count();

        if ($data['copies'] < $borrowed) {
            return back()->withInput()->withErrors([
                'copies' => "Copies cannot be less than the {$borrowed} currently borrowed.",
            ]);
        }

        $data['available'] = $data['copies'] - $borrowed;
        $book->update($data);

        return redirect()->route('admin.books.index')->with('success', 'Book updated.');
    }

    public function destroy(Book $book)
    {
        if ($book->loans()->whereNull('returned_at')->exists()) {
            return back()->with('error', 'This book has active loans and cannot be deleted.');
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('success', 'Book deleted.');
    }

    private function validated(Request $request, ?Book $book = null): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'isbn' => ['nullable', 'string', 'max:20', Rule::unique('books', 'isbn')->ignore($book)],
            'category_id' => 'required|exists:categories,id',
            'copies' => 'required|integer|min:1|max:1000',
        ]);
    }
}
