{{--
    Anillo de progreso con el porcentaje en el centro.
    <x-progress-ring :value="85.5" color="emerald" size="lg" />
--}}
@props([
    'value' => 0,
    'color' => 'zinc',
    'size' => 'lg',
])

@php
    $clamped = max(0, min(100, (float) $value));
    // Clases literales para que Tailwind las genere
    $stroke = [
        'emerald' => 'stroke-emerald-500',
        'amber' => 'stroke-amber-500',
        'rose' => 'stroke-rose-500',
        'zinc' => 'stroke-zinc-800 dark:stroke-zinc-200',
    ][$color] ?? 'stroke-zinc-800 dark:stroke-zinc-200';
    [$box, $text] = match ($size) {
        'sm' => ['size-16', 'text-sm'],
        default => ['size-24', 'text-xl'],
    };
@endphp

<div {{ $attributes->class("relative shrink-0 $box") }} title="{{ number_format((float) $value, 2, ',', '.') }}%">
    <svg viewBox="0 0 36 36" class="size-full -rotate-90">
        <circle cx="18" cy="18" r="15.5" fill="none" stroke-width="3" class="stroke-zinc-200 dark:stroke-zinc-700" />
        @if ($clamped > 0)
            <circle cx="18" cy="18" r="15.5" fill="none" stroke-width="3" stroke-linecap="round" pathLength="100"
                stroke-dasharray="{{ $clamped }} 100" class="{{ $stroke }} transition-all duration-700" />
        @endif
    </svg>
    <div class="absolute inset-0 flex items-center justify-center">
        <span class="{{ $text }} font-semibold tabular-nums text-zinc-800 dark:text-white">
            {{ number_format((float) $value, 1, ',', '.') }}<span class="text-[0.6em] font-normal text-zinc-500">%</span>
        </span>
    </div>
</div>
