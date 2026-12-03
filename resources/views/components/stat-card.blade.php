@props(['label', 'value', 'color' => 'indigo'])
@php
$colors = [
'indigo' => 'bg-indigo-50 text-indigo-600',
'amber' => 'bg-amber-50 text-amber-600',
'rose' => 'bg-rose-50 text-rose-600',
'emerald' => 'bg-emerald-50 text-emerald-600',
];
@endphp
<div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
    <span class="inline-flex rounded-lg px-2.5 py-1 text-xs font-semibold {{ $colors[$color] ?? $colors['indigo'] }}">{{ $label }}</span>
    <p class="mt-4 text-4xl font-bold text-slate-900">{{ $value }}</p>
</div>