@props(['status' => 'pending'])

@php
    $steps = \App\Models\Order::STATUS_FLOW;
    $keys = array_keys($steps);
    $currentIndex = array_search($status, $keys, true);
    $currentIndex = $currentIndex === false ? 0 : $currentIndex;
    $progress = $currentIndex === 0 ? 0 : ($currentIndex / (count($steps) - 1)) * 100;
@endphp

<div {{ $attributes->merge(['class' => 'w-full']) }}>
    <div class="relative">
        <div class="absolute left-0 right-0 top-5 h-1 rounded-full bg-slate-200 dark:bg-white/10"></div>
        <div class="absolute left-0 top-5 h-1 rounded-full bg-brand-500 transition-all duration-700" style="width: {{ $progress }}%"></div>

        <div class="relative grid grid-cols-5 gap-2">
            @foreach($steps as $key => $label)
                @php
                    $stepIndex = array_search($key, $keys, true);
                    $isDone = $stepIndex <= $currentIndex;
                @endphp
                <div class="flex flex-col items-center gap-3 text-center">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl border-4 transition {{ $isDone ? 'border-cyan-100 bg-brand-500 text-white shadow-glow dark:border-cyan-950' : 'border-slate-100 bg-white text-slate-400 dark:border-slate-800 dark:bg-slate-900' }}">
                        <i data-lucide="{{ $isDone ? 'check' : 'circle' }}" class="h-5 w-5"></i>
                    </span>
                    <span class="min-h-10 text-xs font-bold leading-5 text-slate-600 dark:text-slate-300">{{ $label }}</span>
                </div>
            @endforeach
        </div>
    </div>
</div>
