<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use Illuminate\Support\Facades\DB;

class LoanController extends Controller
{
    public const MAX_ACTIVE_LOANS = 3;
    public const LOAN_DAYS = 14;

    public function index()
    {
        $loans = auth()->user()->loans()
            ->with('book.category')
            ->orderByDesc('borrowed_at')
            ->orderByDesc('id')
            ->get();

        return view('loans.index', [
            'active' => $loans->whereNull('returned_at'),
            'history' => $loans->whereNotNull('returned_at'),
        ]);
    }

    public function store(Book $book)
    {
        $user = auth()->user();

        [$type, $message] = DB::transaction(function () use ($book, $user) {
            $book = Book::lockForUpdate()->find($book->id);

            if ($book->available < 1) {
                return ['error', 'No copies are available right now.'];
            }
            if ($user->loans()->active()->where('book_id', $book->id)->exists()) {
                return ['error', 'You already borrowed this book.'];
            }
            if ($user->loans()->active()->count() >= self::MAX_ACTIVE_LOANS) {
                return ['error', 'You can borrow up to ' . self::MAX_ACTIVE_LOANS . ' books at a time.'];
            }

            Loan::create([
                'user_id' => $user->id,
                'book_id' => $book->id,
                'borrowed_at' => today(),
                'due_at' => today()->addDays(self::LOAN_DAYS),
            ]);
            $book->decrement('available');

            return ['success', "You borrowed \"{$book->title}\". Due in " . self::LOAN_DAYS . ' days.'];
        });

        $redirect = $type === 'success' ? redirect()->route('loans.index') : back();

        return $redirect->with($type, $message);
    }

    public function returnBook(Loan $loan)
    {
        abort_unless($loan->user_id === auth()->id() || auth()->user()->isAdmin(), 403);

        DB::transaction(function () use ($loan) {
            $loan = Loan::lockForUpdate()->find($loan->id);

            if ($loan->returned_at) {
                return;
            }

            $loan->update(['returned_at' => today()]);
            Book::whereKey($loan->book_id)->increment('available');
        });

        return back()->with('success', 'Book returned.');
    }
}
