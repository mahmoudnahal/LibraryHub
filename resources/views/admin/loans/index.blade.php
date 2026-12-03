<x-app-layout>
    <x-slot name="header">
        <h1 class="text-2xl font-bold text-slate-900">Manage</h1>
        @include('admin._tabs')
    </x-slot>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <table class="min-w-full divide-y divide-slate-200 text-sm">
            <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wide text-slate-500">
                <tr>
                    <th class="px-6 py-3">Member</th>
                    <th class="px-6 py-3">Book</th>
                    <th class="px-6 py-3">Borrowed</th>
                    <th class="px-6 py-3">Due</th>
                    <th class="px-6 py-3">Status</th>
                    <th class="px-6 py-3 text-right">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100">
                @forelse ($loans as $loan)
                <tr>
                    <td class="px-6 py-4 font-medium text-slate-900">{{ $loan->user->name }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $loan->book->title }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $loan->borrowed_at->format('M j, Y') }}</td>
                    <td class="px-6 py-4 text-slate-600">{{ $loan->due_at->format('M j, Y') }}</td>
                    <td class="px-6 py-4">@include('loans._status', ['loan' => $loan])</td>
                    <td class="px-6 py-4 text-right">
                        @unless ($loan->returned_at)
                        <form method="POST" action="{{ route('loans.return', $loan) }}">
                            @csrf
                            <button class="rounded-lg px-3 py-1.5 text-sm font-medium text-indigo-600 hover:bg-indigo-50">Mark returned</button>
                        </form>
                        @endunless
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-10 text-center text-slate-500">No loans yet.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $loans->links() }}</div>
</x-app-layout>