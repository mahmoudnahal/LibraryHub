@php
$input = 'mt-1 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500';
@endphp

<div class="grid gap-5 sm:grid-cols-2">
    <div class="sm:col-span-2">
        <label class="text-sm font-medium text-slate-700">Title</label>
        <input type="text" name="title" value="{{ old('title', $book->title ?? '') }}" class="{{ $input }}" required>
        @error('title') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-700">Author</label>
        <input type="text" name="author" value="{{ old('author', $book->author ?? '') }}" class="{{ $input }}" required>
        @error('author') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-700">ISBN (optional)</label>
        <input type="text" name="isbn" value="{{ old('isbn', $book->isbn ?? '') }}" class="{{ $input }}">
        @error('isbn') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-700">Category</label>
        <select name="category_id" class="{{ $input }}" required>
            <option value="">Choose a category</option>
            @foreach ($categories as $category)
            <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id ?? '') == $category->id)>{{ $category->name }}</option>
            @endforeach
        </select>
        @error('category_id') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="text-sm font-medium text-slate-700">Copies</label>
        <input type="number" name="copies" min="1" value="{{ old('copies', $book->copies ?? 1) }}" class="{{ $input }}" required>
        @error('copies') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
    </div>
</div>