{{--
    Tablero de pasos completo para ítems que vienen de otro módulo (áreas,
    componentes, GES…): resumen y tabla con una fila por ítem. No se agregan ni
    eliminan aquí.

    $items: [id del ítem => texto a mostrar]
    $records: registros indexados por id del ítem (StepChecklist::recordsFor()).

    <x-items-step.given-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :items="$this->workspaces->pluck('name', 'id')" label="Área" summary-label="Áreas"
        empty-text="La empresa no tiene áreas registradas." />
--}}
@props([
    'steps',
    'records',
    'totals',
    'items',
    'label' => 'Ítem',
    'summaryLabel' => 'Ítems',
    'emptyText' => 'No hay ítems registrados.',
])

<div class="space-y-6">
    <x-items-step.summary :steps="$steps" :totals="$totals" :label="$summaryLabel" />

    <x-items-step.table :steps="$steps" :label="$label">
        @forelse ($items as $id => $display)
            <livewire:items-step.table.row :record="$records[$id]" :steps="$steps" :display="$display"
                :key="'items-step-' . $records[$id]->id" />
        @empty
            <flux:table.row>
                <flux:table.cell colspan="{{ count($steps::cases()) + 2 }}" class="text-zinc-500">
                    {{ $emptyText }}
                </flux:table.cell>
            </flux:table.row>
        @endforelse
    </x-items-step.table>
</div>
