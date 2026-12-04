{{--
Tablero de pasos completo para ítems que el usuario ingresa en el módulo:
botón «Agregar», resumen y tabla con una fila (eliminable) por ítem.

<x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
    :company="$company" :activity="$activity" add-text="Agregar brigada" field-label="Brigada"
    placeholder="Ej.: Primeros auxilios" summary-label="Brigadas" />
--}}
@props([
    'steps',
    'records',
    'totals',
    'company',
    'activity',
    'addText' => 'Agregar ítem',
    'fieldLabel' => 'Nombre',
    'placeholder' => '',
    'summaryLabel' => 'Ítems',
    'modal' => null,
    'summary' => true,
])

@php
    $modal ??= 'items-step-store-' . $activity->slug;
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <livewire:items-step.store :company="$company" :activity="$activity" :add-text="$addText"
            :field-label="$fieldLabel" :placeholder="$placeholder" :modal="$modal" />
        <livewire:items-step.document :company="$company" :activity="$activity" :steps="$steps" />

        @if ($summary)
            <x-items-step.summary :steps="$steps" :totals="$totals" :label="$summaryLabel" />
        @endif
    </div>

    <x-items-step.table :steps="$steps" :label="$fieldLabel">
        @forelse ($records as $record)
            <livewire:items-step.table.row :record="$record" :steps="$steps" :display="$record->results['item']['name']"
                removable :key="'items-step-' . $record->id" />
        @empty
            <flux:table.row>
                <flux:table.cell colspan="{{ count($steps::cases()) + 2 }}" class="text-zinc-500">
                    Aún no hay registros. Usa «{{ $addText }}» para crear la lista.
                </flux:table.cell>
            </flux:table.row>
        @endforelse
    </x-items-step.table>
</div>