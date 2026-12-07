<div>
    @php($extended = $slots->has('default'))

    <x-sisat-header-action>
        <flux:modal.trigger :name="$modal">
            <flux:button size="sm" variant="primary">{{ $addText }}</flux:button>
        </flux:modal.trigger>
    </x-sisat-header-action>

    <flux:modal :name="$modal" class="md:w-96">
        {{-- Con slot: campos, reglas y guardado los define el padre. Sin slot: input simple. --}}
        <form class="space-y-4" wire:submit.prevent="{{ $extended ? '$parent.' . $submit : 'save' }}">
            <flux:heading>{{ $addText }}</flux:heading>
            <flux:separator />

            @if ($extended)
                {{ $slot }}
            @else
                <flux:input wire:model="name" :label="$fieldLabel" :placeholder="$placeholder" />
            @endif

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button variant="primary" type="submit">Guardar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
