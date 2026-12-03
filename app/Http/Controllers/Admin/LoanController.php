<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Loan;

class LoanController extends Controller
{
    public function index()
    {
        $loans = Loan::with(['user', 'book'])
            ->orderByRaw('returned_at IS NOT NULL')
            ->orderBy('due_at')
            ->paginate(15);

        return view('admin.loans.index', compact('loans'));
    }
}
