<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900">My Loans</h1>
        <p class="mt-1 text-sm text-slate-500">You can borrow up to {{ \App\Http\Controllers\LoanController::MAX_ACTIVE_LOANS }} books for {{ \App\Http\Controllers\LoanController::LOAN_DAYS }} days each.</p>
    </x-slot>

    <h2 class="mb-4 text-lg font-semibold text-slate-900">Currently borrowed</h2>
    @if ($active->isEmpty())
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center text-slate-500">
        You have no active loans.
        <a href="{{ route('books.index') }}" class="font-medium text-indigo-600 hover:text-indigo-500">Browse books</a>
    </div>
    @else
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
        @foreach ($active as $loan)
        <div class="flex flex-col rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <span class="text-xs font-semibold uppercase tracking-wide text-indigo-600">{{ $loan->book->category->name }}</span>
            <h3 class="mt-1 font-semibold text-slate-900">{{ $loan->book->title }}</h3>
            <p class="text-sm text-slate-500">{{ $loan->book->author }}</p>
            <p class="mt-4 text-xs text-slate-500">
                Borrowed {{ $loan->borrowed_at->format('M j, Y') }} &middot; Due {{ $loan->due_at->format('M j, Y') }}
            </p>
            <div class="mt-4 flex items-center justify-between">
                @include('loans._status', ['loan' => $loan])
                <form method="POST" action="{{ route('loans.return', $loan) }}">
                    @csrf
                    <button class="rounded-lg bg-slate-100 px-3 py-1.5 text-sm font-medium text-slate-700 hover:bg-slate-200">Return</button>
                </form>
            </div>
        </div>
        @endforeach
    </div>
    @endif

    <h2 class="mb-4 mt-12 text-lg font-semibold text-slate-900">History</h2>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3">Book</th>
                    <th class="px-6 py-3">Borrowed</th>
                    <th class="px-6 py-3">Returned</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($history as $loan)
                <tr>
                    <td class="px-6 py-4 font-medium text-slate-900">{{ $loan->book->title }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $loan->borrowed_at->format('M j, Y') }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $loan->returned_at->format('M j, Y') }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="3" class="px-6 py-10 text-center text-slate-500">No returned books yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</x-app-layout>