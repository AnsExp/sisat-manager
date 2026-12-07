<div>

    <x-sisat-header-action>
        <flux:modal.trigger name="inspection-store">
            <flux:button size="sm" variant="primary">Agregar seguimiento</flux:button>
        </flux:modal.trigger>
    </x-sisat-header-action>

    <flux:modal :closable="false" name="inspection-store">
        <form class="space-y-4" wire:submit.prevent="submit">
            <flux:input label="Nuevo seguimiento" wire:model="name" />
            <flux:input
                label="Desde cuándo se empieza a contar"
                type="month"
                wire:model="start"
            />
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost" size="sm">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary" size="sm">Guardar</flux:button>
            </div>
        </form>
    </flux:modal>

</div>