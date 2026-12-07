@use('Illuminate\Support\Carbon')

@php
    $config = $this->config;
    $totals = $this->totals;
    $states = [
        'done' => ['Ejecutada', 'green'],
        'late' => ['Atrasada', 'red'],
        'planned' => ['Programada', 'zinc'],
    ];
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <x-sisat-header-action>
            <flux:modal.trigger name="program-board-store">
                <flux:button size="sm" variant="primary">Programar actividad</flux:button>
            </flux:modal.trigger>
        </x-sisat-header-action>

        <div class="flex flex-wrap gap-6 text-sm">
            <div title="Ejecutadas ÷ programadas hasta el mes en curso">
                <span class="text-zinc-500 dark:text-zinc-400">Ejecutadas {{ $year }}</span>
                <span class="font-semibold">{{ $totals['executed'] }} de {{ $totals['due'] }}</span>
                @if ($totals['due'] > 0)
                    <span class="text-xs text-zinc-500">({{ round($totals['executed'] / $totals['due'] * 100) }} %)</span>
                @endif
            </div>
            <div>
                <span class="text-zinc-500 dark:text-zinc-400">{{ $config['participation'] }}</span>
                <span class="font-semibold">{{ $totals['participants'] }} / {{ $totals['invited'] }}</span>
                @if ($totals['invited'] > 0)
                    <span class="text-xs text-zinc-500">({{ round($totals['participants'] / $totals['invited'] * 100) }} %)</span>
                @endif
            </div>
        </div>
    </div>

    <flux:card class="space-y-4">
        <div class="flex items-center gap-2">
            <flux:button size="sm" variant="ghost" icon="chevron-left" wire:click="previousYear" />
            <flux:heading size="lg">Programa {{ $year }}</flux:heading>
            <flux:button size="sm" variant="ghost" icon="chevron-right" wire:click="nextYear" />
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Actividad</flux:table.column>
                <flux:table.column>Mes</flux:table.column>
                <flux:table.column>Estado</flux:table.column>
                <flux:table.column>{{ $config['participation'] }}</flux:table.column>
                <flux:table.column>Evidencia</flux:table.column>
                <flux:table.column />
            </flux:table.columns>

            <flux:table.rows>
                @forelse ($this->items as $item)
                    @php
                        [$label, $color] = $states[$this->state($item)];
                        $execution = $item->results['execution'] ?? null;
                    @endphp
                    <flux:table.row wire:key="program-item-{{ $item->id }}">
                        <flux:table.cell class="font-medium">{{ $item->results['activity']['name'] }}</flux:table.cell>
                        <flux:table.cell>{{ Str::ucfirst(Carbon::create($year, $item->results['month'])->translatedFormat('F')) }}</flux:table.cell>
                        <flux:table.cell><flux:badge size="sm" :color="$color">{{ $label }}</flux:badge></flux:table.cell>
                        <flux:table.cell>
                            @if ($execution)
                                {{ $execution['participants'] }} / {{ $execution['invited'] }}
                                @if ($execution['invited'] > 0)
                                    <span class="text-xs text-zinc-500">({{ round($execution['participants'] / $execution['invited'] * 100) }} %)</span>
                                @endif
                            @else
                                <span class="text-zinc-400">—</span>
                            @endif
                        </flux:table.cell>
                        <flux:table.cell>{{ $execution['document']['name'] ?? '—' }}</flux:table.cell>
                        <flux:table.cell align="end">
                            <div class="flex justify-end gap-1">
                                @unless ($execution)
                                    <flux:button size="xs" wire:click="execute({{ $item->id }})">Registrar ejecución</flux:button>
                                @endunless
                                <flux:button size="xs" variant="ghost" icon="trash" wire:click="remove({{ $item->id }})"
                                    wire:confirm="¿Eliminar esta actividad del programa?" />
                            </div>
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <x-empty-state.row :colspan="6" icon="calendar-days"
                        :title="'No hay actividades programadas en ' . $year"
                        description="Usa «Programar actividad» para planificar la primera." />
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    {{-- Modales --}}
    <livewire:boards.program.store :company="$company" :activity="$activity" :year="$year" :key="'program-store-' . $year" />
    <livewire:boards.program.execution :company="$company" :activity="$activity" />
</div>
