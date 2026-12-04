<div>
    <flux:modal name="step-document-store">
        <form class="space-y-4" wire:submit.prevent="store">

            <flux:select wire:model="step" label="Evidencia de:">
                <flux:select.option value>Seleccione una opción...</flux:select.option>
                @foreach($this->steps() as $step)
                    <flux:select.option value="{{ $step->value }}">{{ $step->label() }}</flux:select.option>
                @endforeach
            </flux:select>

            <flux:input wire:model="file" type="file" label="Evidencia" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" type="submit">Guardar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>