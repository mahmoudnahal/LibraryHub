<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900">Edit book</h1>
        @include('admin._tabs')
    </x-slot>

    <form method="POST" action="{{ route('admin.books.update', $book) }}" class="max-w-2xl rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
        @csrf
        @method('PUT')
        @include('admin.books._form')
        <div class="mt-8 flex gap-3">
            <x-primary-button>Update book</x-primary-button>
            <a href="{{ route('admin.books.index') }}" class="rounded-xl px-5 py-2.5 text-sm font-semibold text-slate-600 hover:bg-slate-100">Cancel</a>
        </div>
    </form>
</x-app-layout>