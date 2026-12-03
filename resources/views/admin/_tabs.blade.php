@php
$tabs = [
['Books', 'admin.books.index', 'admin.books.*'],
['Categories', 'admin.categories.index', 'admin.categories.*'],
['Loans', 'admin.loans.index', 'admin.loans.*'],
];
@endphp

<div class="mt-4 flex gap-2">
    @foreach ($tabs as [$label, $route, $pattern])
    <a href="{{ route($route) }}"
        class="rounded-lg px-3 py-1.5 text-sm font-medium {{ request()->routeIs($pattern) ? 'bg-indigo-600 text-white' : 'bg-slate-100 text-slate-600 hover:bg-slate-200' }}">{{ $label }}</a>
    @endforeach
</div>