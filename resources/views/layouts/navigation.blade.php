@php
$links = [
['Dashboard', '/dashboard', 'dashboard'],
['Books', '/books', 'books*'],
['My Loans', '/loans', 'loans*'],
];
if (auth()->user()->isAdmin()) {
$links[] = ['Manage', '/admin/books', 'admin*'];
}
@endphp

<nav x-data="{ open: false }" class="border-b border-slate-200 bg-white">
    <div class="mx-auto flex h-16 max-w-7xl items-center justify-between px-4 sm:px-6 lg:px-8">
        <div class="flex items-center gap-8">
            <a href="/dashboard" class="flex items-center gap-2 text-lg font-bold text-indigo-950">
                <span class="grid h-9 w-9 place-items-center rounded-xl bg-amber-400">📚</span>
                LibraryHub
            </a>
            <div class="hidden items-center gap-1 sm:flex">
                @foreach ($links as [$label, $url, $pattern])
                <a href="{{ $url }}"
                    class="rounded-lg px-3 py-2 text-sm font-medium transition {{ request()->is($pattern) ? 'bg-indigo-50 text-indigo-700' : 'text-slate-600 hover:bg-slate-100' }}">
                    {{ $label }}
                </a>
                @endforeach
            </div>
        </div>

        <div class="hidden items-center gap-2 sm:flex">
            <span class="text-sm font-medium text-slate-700">{{ auth()->user()->name }}</span>
            <a href="{{ route('profile.edit') }}" class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Profile</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="rounded-lg px-3 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Log out</button>
            </form>
        </div>

        <button @click="open = !open" class="rounded-lg p-2 text-slate-600 hover:bg-slate-100 sm:hidden" aria-label="Menu">☰</button>
    </div>

    <div x-show="open" x-cloak class="border-t border-slate-200 px-4 py-3 sm:hidden">
        @foreach ($links as [$label, $url, $pattern])
        <a href="{{ $url }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">{{ $label }}</a>
        @endforeach
        <a href="{{ route('profile.edit') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-100">Profile</a>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button class="block w-full rounded-lg px-3 py-2 text-left text-sm font-medium text-slate-700 hover:bg-slate-100">Log out</button>
        </form>
    </div>
</nav>