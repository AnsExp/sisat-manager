@php
    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatModule $module
     * @var App\Models\SisatActivity $activity
     */
    $steps = $this->steps();
    $columns = count($steps::cases()) + 2;
@endphp

<div class="space-y-6">
    <x-items-step.summary :steps="$steps" :totals="$this->totals" label="Puestos" />
    <livewire:items-step.document :company="$company" :activity="$activity" :steps="$steps" />

    <x-items-step.table :steps="$steps" label="Puesto">
        @forelse ($this->workspaces as $workspace)
            <flux:table.row wire:key="workspace-{{ $workspace->id }}">
                <flux:table.cell class="text-lg font-bold" colspan="{{ $columns }}">
                    {{ $workspace->name }}
                </flux:table.cell>
            </flux:table.row>

            @forelse ($workspace->positions as $position)
                <livewire:items-step.table.row :record="$this->records[$position->id]" :steps="$steps"
                    :display="$position->name" :key="'position-' . $position->id" />
            @empty
                <flux:table.row wire:key="workspace-{{ $workspace->id }}-empty">
                    <flux:table.cell colspan="{{ $columns }}" class="text-zinc-500">Sin puestos registrados en esta área.
                    </flux:table.cell>
                </flux:table.row>
            @endforelse
        @empty
            <x-empty-state.row :colspan="$columns" icon="building-office"
                title="La empresa no tiene áreas ni puestos"
                description="Registra áreas y cargos en la ficha de la empresa para levantar la línea base." />
        @endforelse
    </x-items-step.table>
</div>