<div>
    <flux:modal name="program-board-execution">
        <form class="space-y-4" wire:submit.prevent="submit">
            <div>
                <flux:heading>Registrar ejecución</flux:heading>
                <flux:text>{{ $item?->results['activity']['name'] }}</flux:text>
            </div>
            <flux:separator />

            <flux:input label="Fecha de ejecución" type="date" max="{{ date('Y-m-d') }}" wire:model="date" />

            <div class="grid grid-cols-2 gap-4">
                <flux:input label="Participantes" type="number" min="0" wire:model="participants" />
                <flux:input label="Convocados" type="number" min="1" wire:model="invited" readonly disabled />
            </div>

            <flux:input label="Evidencia (PDF, opcional)" type="file" accept="application/pdf" wire:model="document" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Registrar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
