@php
    $config = $this->config;
    $totals = $this->totals;
    $first = $totals[array_key_first($config['stages'])];
    $columns = count($config['stages']);
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <x-sisat-header-action>
            <flux:modal.trigger name="case-board-store">
                <flux:button size="sm" variant="primary">Registrar {{ Str::lower($config['item']) }}</flux:button>
            </flux:modal.trigger>
        </x-sisat-header-action>

        {{-- Casos que alcanzaron cada etapa (acumulado) --}}
        <div class="flex flex-wrap gap-6 text-sm">
            @foreach ($config['stages'] as $stage => $label)
                <div>
                    <span class="text-zinc-500 dark:text-zinc-400">{{ $label }}</span>
                    <span class="font-semibold">{{ $totals[$stage] }}</span>
                    @if (! $loop->first && $first > 0)
                        <span class="text-xs text-zinc-500">({{ round($totals[$stage] / $first * 100) }} %)</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>

    {{-- Una columna por etapa --}}
    <div @class([
        'grid grid-cols-1 gap-2',
        'lg:grid-cols-3' => $columns === 3,
        'md:grid-cols-2 xl:grid-cols-4' => $columns >= 4,
    ])>
        @foreach (array_keys($config['stages']) as $stage)
            <livewire:boards.cases.column :company="$company" :activity="$activity" :stage="$stage"
                :key="'case-board-column-' . $stage" />
        @endforeach
    </div>

    {{-- Modales --}}
    <livewire:boards.cases.store :company="$company" :activity="$activity" />
    <livewire:boards.cases.advance :company="$company" :activity="$activity" />
</div>
