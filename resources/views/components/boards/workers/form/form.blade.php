@php $config = $this->config; @endphp

<div>
    <flux:modal name="worker-board-form" class="md:w-120">
        <form class="space-y-4" wire:submit.prevent="submit">
            <flux:heading>{{ $config['action'] }}</flux:heading>
            <flux:separator />

            <flux:select label="Trabajador" wire:model="employeeId" :disabled="$fixedEmployee">
                <flux:select.option value="">Seleccione una opcion...</flux:select.option>
                @foreach ($company->employees()->orderBy('first_name')->get() as $employee)
                    <flux:select.option :value="$employee->id">{{ $employee->display_name() }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input label="Fecha" type="date" max="{{ date('Y-m-d') }}" wire:model="date" />

            @foreach ($config['fields'] as $key => $field)
                @if (($field['type'] ?? null) === 'date')
                    <flux:input :label="$field['label']" type="date" wire:model="fields.{{ $key }}" />
                @else
                    <flux:select :label="$field['label']" wire:model="fields.{{ $key }}">
                        <flux:select.option value="">Seleccione una opcion...</flux:select.option>
                        @foreach ($field['options'] as $option)
                            <flux:select.option :value="$option">{{ $option }}</flux:select.option>
                        @endforeach
                    </flux:select>
                @endif
            @endforeach

            <flux:select label="Resultado" wire:model="state">
                <flux:select.option value="">Seleccione una opcion...</flux:select.option>
                @foreach ($config['states'] as $key => $state)
                    <flux:select.option :value="$key">{{ $state['label'] }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:textarea label="Observaciones" rows="2" wire:model="notes" placeholder="Opcional" />
            <flux:input label="Evidencia (PDF, opcional)" type="file" accept="application/pdf" wire:model="document" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Guardar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
