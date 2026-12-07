@props(['status'])

@php
    $paid = $status === 'paid';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-bold ' . ($paid ? 'bg-emerald-100 text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-200' : 'bg-slate-200 text-slate-700 dark:bg-white/10 dark:text-slate-200')]) }}>
    <i data-lucide="{{ $paid ? 'badge-check' : 'clock-3' }}" class="h-3.5 w-3.5"></i>
    {{ $paid ? 'Paid' : 'Pending' }}
</span>
