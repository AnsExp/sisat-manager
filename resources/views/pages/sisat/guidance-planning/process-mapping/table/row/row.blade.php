@php
    /**
     * @var App\Models\SisatResult $result
     */
@endphp

<flux:table.row>
    <flux:table.cell>
        <div class="flex items-center gap-3">
            <div class="flex size-9 shrink-0 items-center justify-center rounded-lg border border-zinc-200 bg-zinc-50 text-zinc-500 dark:border-zinc-700 dark:bg-zinc-800 dark:text-zinc-400">
                <flux:icon name="rectangle-stack" class="size-4" />
            </div>
            <div class="min-w-0">
                <div class="truncate font-medium text-zinc-900 dark:text-zinc-100">
                    {{ $result->results['name'] }}
                </div>
                <div class="text-xs text-zinc-500">Proceso registrado</div>
            </div>
        </div>
    </flux:table.cell>
    <flux:table.cell>
        @if($result->results['process_map'] === null)
            <flux:badge size="sm" color="amber">Pendiente</flux:badge>
        @else
            <div class="flex items-center gap-2 text-sm text-zinc-700 dark:text-zinc-300">
                <flux:icon name="document-text" class="size-4 text-zinc-400" />
                <span class="max-w-56 truncate">{{ $result->results['process_map']['filename'] }}</span>
            </div>
        @endif
    </flux:table.cell>
    <flux:table.cell>
        <div class="flex justify-end gap-2">
            @if($result->results['process_map'] === null)
                <flux:button
                    size="sm"
                    variant="ghost"
                    icon="arrow-up-tray"
                    wire:click="$dispatch('process-map', {resultId: {{ $result->id }}})"
                >
                    Subir mapa
                </flux:button>
            @else
                <flux:button
                    wire:click="download"
                    variant="ghost"
                    size="sm"
                    icon="arrow-down-tray"
                >
                    Descargar
                </flux:button>
            @endif
        </div>
    </flux:table.cell>
</flux:table.row>