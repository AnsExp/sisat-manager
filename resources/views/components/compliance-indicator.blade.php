{{--
    Anillo de avance con su etiqueta y estado (Óptimo / En progreso / Bajo).
    <x-compliance-indicator :progress="72.5" label="Cumplimiento" />
--}}
@props([
    'progress' => 0,
    'label' => 'Cumplimiento',
])

@php
    $status = App\Enums\ComplianceStatus::fromProgress((float) $progress);
@endphp

<div {{ $attributes->class('flex items-center gap-4') }}>
    <x-progress-ring :value="$progress" :color="$status->color()" />

    <div class="space-y-1.5">
        <flux:text size="sm">{{ $label }}</flux:text>
        <flux:badge size="sm" :color="$status->color()">{{ $status->label() }}</flux:badge>
    </div>
</div>
