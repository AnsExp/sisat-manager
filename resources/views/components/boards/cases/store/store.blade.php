@php $config = $this->config; @endphp

<div>
    <flux:modal name="case-board-store" class="md:w-120">
        <form class="space-y-4" wire:submit.prevent="submit">
            <flux:heading>Registrar {{ Str::lower($config['item']) }}</flux:heading>
            <flux:separator />

            <flux:select label="Tipo" wire:model="type">
                <flux:select.option value="">Seleccione una opcion...</flux:select.option>
                @foreach ($config['types'] as $key => $label)
                    <flux:select.option :value="$key">{{ $label }}</flux:select.option>
                @endforeach
            </flux:select>

            @if ($config['employee'])
                <flux:select label="Trabajador" wire:model="employeeId">
                    <flux:select.option value="">Seleccione una opcion...</flux:select.option>
                    @foreach ($company->employees()->orderBy('first_name')->get() as $employee)
                        <flux:select.option :value="$employee->id">{{ $employee->display_name() }}</flux:select.option>
                    @endforeach
                </flux:select>
            @endif

            <flux:input label="Fecha" type="date" max="{{ date('Y-m-d') }}" wire:model="date" />
            <flux:textarea label="Descripción" rows="3" wire:model="description" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Guardar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
