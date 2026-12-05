<div>
    <livewire:pages::companies.index.form-store />

    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div class="space-y-1">
            <flux:heading size="xl" level="1">Empresas</flux:heading>
            <flux:subheading>Consulta y administra la información de las empresas registradas.</flux:subheading>
        </div>

        <flux:modal.trigger name="form-store">
            <flux:button icon="plus" size="sm" variant="primary" wire:click="$dispatch('load-data')">
                Nueva empresa
            </flux:button>
        </flux:modal.trigger>
    </div>

    <flux:table :paginate="$this->data" class="w-full">
        <flux:table.columns>
            <flux:table.column>Empresa</flux:table.column>
            <flux:table.column>Riesgo</flux:table.column>
            <flux:table.column>Empleados</flux:table.column>
            <flux:table.column>Correo electrónico</flux:table.column>
            <flux:table.column>Acciones</flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->data as $company)
                <flux:table.row :key="$company->id">
                    <flux:table.cell variant="strong">{{ $company->name }}</flux:table.cell>
                    <flux:table.cell class="whitespace-nowrap">{{ $company->ciiu->level->label() }}</flux:table.cell>
                    <flux:table.cell class="whitespace-nowrap tabular-nums">{{ $company->employees()->count() }}
                    </flux:table.cell>
                    <flux:table.cell>{{ $company->email ?? '-' }}</flux:table.cell>
                    <flux:table.cell>
                        <div class="flex justify-end gap-1">
                            <flux:button variant="ghost" size="xs" icon="pencil" tooltip="Editar empresa"
                                wire:click="$dispatch('load-data',{id:{{ $company->id }}})"></flux:button>
                            <flux:button variant="ghost" size="xs" icon="eye" tooltip="Ver empresa"
                                href="{{ route('companies.show', $company) }}"></flux:button>
                            <flux:button variant="ghost" size="xs" icon="trash" color="red"></flux:button>
                        </div>
                    </flux:table.cell>
                </flux:table.row>
            @endforeach
        </flux:table.rows>
    </flux:table>
</div>