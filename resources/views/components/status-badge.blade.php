@props(['status'])

@php
    $styles = [
        'pending' => 'bg-amber-100 text-amber-700 dark:bg-amber-400/15 dark:text-amber-200',
        'diterima' => 'bg-sky-100 text-sky-700 dark:bg-sky-400/15 dark:text-sky-200',
        'cuci' => 'bg-brand-100 text-brand-700 dark:bg-brand-500/15 dark:text-rose-100',
        'pengeringan' => 'bg-orange-100 text-orange-700 dark:bg-orange-400/15 dark:text-orange-200',
        'selesai' => 'bg-emerald-100 text-emerald-700 dark:bg-emerald-400/15 dark:text-emerald-200',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-3 py-1 text-xs font-bold ' . ($styles[$status] ?? $styles['pending'])]) }}>
    {{ \App\Models\Order::STATUS_FLOW[$status] ?? ucfirst($status) }}
</span>
