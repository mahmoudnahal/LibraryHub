<x-app-layout>
    <x-slot name="header">
        <a href="{{ route('books.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">&larr; Back to books</a>
        <h1 class="mt-2 text-2xl font-bold text-slate-900">{{ $book->title }}</h1>
    </x-slot>

    <div class="grid gap-8 md:grid-cols-3">
        <div class="grid h-64 place-items-center rounded-2xl bg-gradient-to-br from-indigo-100 to-indigo-200 text-7xl md:h-auto">📖</div>

        <div class="rounded-2xl border border-slate-200 bg-white p-8 shadow-sm md:col-span-2">
            <span class="rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold text-indigo-700">{{ $book->category->name }}</span>

            <dl class="mt-6 grid gap-4 sm:grid-cols-2">
                <div>
                    <dt class="text-sm text-slate-500">Author</dt>
                    <dd class="font-medium text-slate-900">{{ $book->author }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">ISBN</dt>
                    <dd class="font-medium text-slate-900">{{ $book->isbn ?? 'Not set' }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Total copies</dt>
                    <dd class="font-medium text-slate-900">{{ $book->copies }}</dd>
                </div>
                <div>
                    <dt class="text-sm text-slate-500">Available now</dt>
                    <dd class="font-medium text-slate-900">{{ $book->available }}</dd>
                </div>
            </dl>

            <div class="mt-8 flex flex-wrap items-center gap-4">
                @if ($activeLoan)
                <span class="rounded-full bg-indigo-50 px-3 py-1.5 text-sm font-medium text-indigo-700">You have this book</span>
                <a href="{{ route('loans.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500">View my loans</a>
                @elseif ($book->available > 0)
                <form method="POST" action="{{ route('loans.store', $book) }}">
                    @csrf
                    <x-primary-button>Borrow this book</x-primary-button>
                </form>
                <span class="rounded-full bg-emerald-50 px-3 py-1.5 text-sm font-medium text-emerald-700">In stock</span>
                @else
                <span class="rounded-full bg-rose-50 px-3 py-1.5 text-sm font-medium text-rose-700">Out of stock</span>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>