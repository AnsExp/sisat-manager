@php
    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatModule $module
     * @var App\Models\SisatActivity $activity
     */
@endphp

<div class="space-y-6">
    <x-sisat-header-action>
        <flux:modal.trigger name="occupational-epidemiological-research-store">
            <flux:button size="sm" variant="primary" icon="plus">Programar actividad</flux:button>
        </flux:modal.trigger>
    </x-sisat-header-action>

    <livewire:pages::sisat.monitoring-evaluation.occupational-epidemiological-research.occupational-epidemiological-research-store
        :company="$company" :activity="$activity" />

    <livewire:pages::sisat.monitoring-evaluation.occupational-epidemiological-research.execution-store />

    <livewire:pages::sisat.monitoring-evaluation.occupational-epidemiological-research.occupational-epidemiological-research-table
        :company="$company" :activity="$activity" />

</div>