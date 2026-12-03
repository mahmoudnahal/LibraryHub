<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900">Books</h1>
        <p class="mt-1 text-sm text-slate-500">Browse the catalog and find your next read.</p>
    </x-slot>

    <form method="GET" class="mb-8 flex flex-col gap-3 sm:flex-row">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search by title or author"
            class="w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
        <select name="category"
            class="rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:w-56">
            <option value="">All categories</option>
            @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(request('category')==$category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        <x-primary-button>Search</x-primary-button>
    </form>

    @if ($books->isEmpty())
    <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-12 text-center text-slate-500">
        No books match your search.
    </div>
    @else
    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($books as $book)
        <a href="{{ route('books.show', $book) }}"
            class="group flex flex-col rounded-2xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
            <div class="grid h-36 place-items-center rounded-xl bg-gradient-to-br from-indigo-100 to-indigo-200 text-5xl">📖</div>
            <span class="mt-4 text-xs font-semibold uppercase tracking-wide text-indigo-600">{{ $book->category->name }}</span>
            <h2 class="mt-1 font-semibold text-slate-900 group-hover:text-indigo-700">{{ $book->title }}</h2>
            <p class="text-sm text-slate-500">{{ $book->author }}</p>
            <div class="mt-auto pt-4">
                @if ($book->available > 0)
                <span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">{{ $book->available }} available</span>
                @else
                <span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700">Out of stock</span>
                @endif
            </div>
        </a>
        @endforeach
    </div>

    <div class="mt-8">{{ $books->links() }}</div>
    @endif
</x-app-layout>