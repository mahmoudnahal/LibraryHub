<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Loan;
use App\Models\User;

class DashboardController extends Controller
{
    public function __invoke()
    {
        $user = auth()->user();

        if ($user->isAdmin()) {
            return view('dashboard', [
                'isAdmin' => true,
                'stats' => [
                    ['Total books', Book::count(), 'indigo'],
                    ['Borrowed now', Loan::active()->count(), 'amber'],
                    ['Overdue', Loan::overdue()->count(), 'rose'],
                    ['Members', User::where('role', 'member')->count(), 'emerald'],
                ],
                'loans' => Loan::with(['user', 'book'])->latest()->take(5)->get(),
            ]);
        }

        $active = $user->loans()->active()->with('book')->orderBy('due_at')->get();

        return view('dashboard', [
            'isAdmin' => false,
            'stats' => [
                ['Borrowed now', $active->count(), 'amber'],
                ['Overdue', $active->filter->isOverdue()->count(), 'rose'],
                ['Can still borrow', max(0, LoanController::MAX_ACTIVE_LOANS - $active->count()), 'emerald'],
                ['Total borrowed', $user->loans()->count(), 'indigo'],
            ],
            'loans' => $active,
        ]);
    }
}
