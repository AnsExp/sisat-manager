<div>
    <flux:modal name="process-mapping">
        <form class="space-y-4" wire:submit.prevent="submit">
            {{-- Etapa actual → etapa nueva --}}
            <flux:heading>
                Nuevo proceso
            </flux:heading>

            <flux:input labbel="Nuevo proceso" wire:model="name" placeholder="Ej.: Mover producto" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Guardar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>