<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900">Manage</h1>
        @include('admin._tabs')
    </x-slot>

    <div class="grid gap-8 md:grid-cols-3">
        <form method="POST" action="{{ route('admin.categories.store') }}" class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            @csrf
            <label class="text-sm font-medium text-slate-700">New category</label>
            <input type="text" name="name" value="{{ old('name') }}" required
                class="mt-1 w-full rounded-xl border-slate-300 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
            @error('name') <p class="mt-1 text-sm text-rose-600">{{ $message }}</p> @enderror
            <x-primary-button class="mt-4 w-full">Add category</x-primary-button>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm md:col-span-2">
            <ul class="divide-y divide-slate-100">
                @forelse ($categories as $category)
                <li class="flex items-center justify-between px-6 py-4">
                    <div>
                        <p class="font-medium text-slate-900">{{ $category->name }}</p>
                        <p class="text-sm text-slate-500">{{ $category->books_count }} books</p>
                    </div>
                    <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Delete this category?')">
                        @csrf
                        @method('DELETE')
                        <button class="rounded-lg px-3 py-1.5 text-sm font-medium text-rose-600 hover:bg-rose-50">Delete</button>
                    </form>
                </li>
                @empty
                <li class="px-6 py-10 text-center text-slate-500">No categories yet.</li>
                @endforelse
            </ul>
        </div>
    </div>
</x-app-layout>