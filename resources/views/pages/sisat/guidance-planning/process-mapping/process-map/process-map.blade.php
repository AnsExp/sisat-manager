<div>
    @if($result)
        <flux:modal name="document-mapping">
            <form class="space-y-4" wire:submit.prevent="submit">
                {{-- Etapa actual → etapa nueva --}}
                <div>
                    <flux:heading size="lg">Mapa del proceso</flux:heading>
                    <flux:subheading>{{ $result->results['name'] }}</flux:subheading>
                </div>

                <flux:input label="Archivo" type="file" wire:model="document" />

                <div class="flex justify-end gap-2">
                    <flux:modal.close>
                        <flux:button variant="ghost">Cancelar</flux:button>
                    </flux:modal.close>
                    <flux:button type="submit" variant="primary">Guardar</flux:button>
                </div>
            </form>
        </flux:modal>
    @endif
</div>