<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900">Welcome back, {{ auth()->user()->name }}</h1>
        <p class="mt-1 text-sm text-slate-500">
            {{ $isAdmin ? 'Here is what is happening in the library today.' : 'Here is a summary of your borrowing.' }}
        </p>
    </x-slot>

    <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-4">
        @foreach ($stats as [$label, $value, $color])
        <x-stat-card :label="$label" :value="$value" :color="$color" />
        @endforeach
    </div>

    <h2 class="mb-4 mt-10 text-lg font-semibold text-slate-900">{{ $isAdmin ? 'Latest loans' : 'Your current loans' }}</h2>
    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <ul class="divide-y divide-slate-100">
            @forelse ($loans as $loan)
            <li class="flex items-center justify-between px-6 py-4">
                <div>
                    <p class="font-medium text-slate-900">{{ $loan->book->title }}</p>
                    <p class="text-sm text-slate-500">{{ $isAdmin ? $loan->user->name : $loan->book->author }}</p>
                </div>
                @include('loans._status', ['loan' => $loan])
            </li>
            @empty
            <li class="px-6 py-10 text-center text-slate-500">
                {{ $isAdmin ? 'No loans yet.' : 'You have no active loans.' }}
            </li>
            @endforelse
        </ul>
    </div>
</x-app-layout>