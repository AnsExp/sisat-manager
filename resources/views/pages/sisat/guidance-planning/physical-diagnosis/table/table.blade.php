@php
    /**
     * @var App\Models\Company $company
     */
@endphp

<div class="space-y-6">

    <flux:radio.group wire:model.live="filter" variant="pills">
        <flux:radio value="all" label="Todos" />
        <flux:radio value="diagnosis" label="Diagnosticados" />
        <flux:radio value="without_diagnosis" label="Sin diagnosticar" />
    </flux:radio.group>

    <flux:table :paginate="$this->data">
        <flux:table.columns>
            <flux:table.column>Nombre</flux:table.column>
            <flux:table.column>Area</flux:table.column>
            <flux:table.column>Cargo</flux:table.column>
            <flux:table.column>Diagnostico</flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @foreach ($this->data as $employee)
                <livewire:pages::sisat.guidance-planning.physical-diagnosis.table.row :activity="$activity" :employee="$employee" :key="$employee->id" />
            @endforeach
        </flux:table.rows>
    </flux:table>

</div>