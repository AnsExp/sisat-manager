@php
    /**
     * @var App\Models\SisatResult $result
     */
@endphp

<flux:table.row>
    <flux:table.cell>
        {{ $result->results['name'] }}
    </flux:table.cell>
    <flux:table.cell>
        @if($result->results['process_map'] === null)
            <flux:button size="xs" wire:click="$dispatch('process-map', {resultId: {{ $result->id }}})">
                Subir mapa
            </flux:button>
        @else
            {{ $result->results['process_map']['filename'] }}
        @endif
    </flux:table.cell>
    <flux:table.cell>
        @if($result->results['process_map'] !== null)
            <div class="flex gap-2 justify-end">
                <flux:button wire:click="download" variant="ghost" size="xs" icon="arrow-down-tray" />
            </div>
        @endif
    </flux:table.cell>
</flux:table.row>