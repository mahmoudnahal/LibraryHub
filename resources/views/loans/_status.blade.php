@if ($loan->returned_at)
<span class="rounded-full bg-emerald-50 px-2.5 py-1 text-xs font-medium text-emerald-700">Returned {{ $loan->returned_at->format('M j') }}</span>
@elseif ($loan->daysLeft() < 0)
    <span class="rounded-full bg-rose-50 px-2.5 py-1 text-xs font-medium text-rose-700">Overdue by {{ abs($loan->daysLeft()) }} {{ Str::plural('day', abs($loan->daysLeft())) }}</span>
    @elseif ($loan->daysLeft() === 0)
    <span class="rounded-full bg-amber-50 px-2.5 py-1 text-xs font-medium text-amber-700">Due today</span>
    @else
    <span class="rounded-full bg-indigo-50 px-2.5 py-1 text-xs font-medium text-indigo-700">Due in {{ $loan->daysLeft() }} {{ Str::plural('day', $loan->daysLeft()) }}</span>
    @endif