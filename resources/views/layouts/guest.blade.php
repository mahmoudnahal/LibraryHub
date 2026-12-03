<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'LibraryHub') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-sans antialiased text-slate-800">
    <div class="grid min-h-screen lg:grid-cols-2">
        <div class="hidden flex-col justify-between bg-gradient-to-br from-indigo-950 via-indigo-900 to-indigo-700 p-12 text-white lg:flex">
            <a href="/" class="flex items-center gap-3 text-2xl font-bold">
                <span class="grid h-10 w-10 place-items-center rounded-xl bg-amber-400 text-xl">📚</span>
                LibraryHub
            </a>
            <div>
                <h1 class="text-4xl font-bold leading-tight">Every book, one place.</h1>
                <p class="mt-4 max-w-md text-indigo-200">Browse the catalog, borrow in one click, and keep track of your due dates.</p>
            </div>
            <p class="text-sm text-indigo-300">&copy; {{ date('Y') }} LibraryHub</p>
        </div>

        <div class="flex items-center justify-center bg-slate-50 px-6 py-12">
            <div class="w-full max-w-md rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </div>
</body>

</html>