@php
    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatModule $module
     * @var App\Models\SisatActivity $activity
     */
@endphp

<div class="space-y-6">

    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <livewire:items-step.store addText="Agregar puesto" modal="add-workspace" submit="store">
        <flux:select wire:model="data.workspace">
            <flux:select.option value>Seleccione una opcion...</flux:select.option>
            @foreach($workspaces as $workspace)
            <flux:select.option value="{{ $workspace->id }}">{{ $workspace->name }}</flux:select.option>
            @endforeach
        </flux:select>
    </livewire:items-step.store>

    <livewire:items-step.table :steps="$steps" :company="$company" :activity="$activity" />

</div>