@use('Illuminate\Support\Carbon')

@php
    $config = $this->config;
    $results = $this->record->results;
    $stages = array_keys($this::STAGES);
    $currentIndex = array_search($results['stage'], $stages, true);
    $next = $this->nextStage();
    $done = count(array_intersect_key($results['checks'] ?? [], $config['checklist']));
    $actions = ['review' => 'Enviar a revisión', 'approved' => 'Aprobar', 'current' => 'Publicar como vigente'];
@endphp

<div class="space-y-6">
    {{-- Estado del documento --}}
    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <flux:heading size="lg">Estado del documento</flux:heading>
            @if ($next)
                <flux:button size="sm" variant="primary" wire:click="advance"
                    :disabled="in_array($next, ['approved', 'current'], true) && ! $this->isComplete()">
                    {{ $actions[$next] }}
                </flux:button>
            @else
                <flux:badge color="green">Vigente</flux:badge>
            @endif
        </div>

        <div class="grid grid-cols-2 gap-2 md:grid-cols-4">
            @foreach ($this::STAGES as $key => $label)
                @php
                    $index = $loop->index;
                    $at = $results['stages'][$key]['at'] ?? null;
                @endphp
                <div @class([
                    'rounded-lg border px-3 py-2 text-sm',
                    'border-green-500 bg-green-50 dark:bg-green-950' => $index < $currentIndex || $results['stage'] === 'current',
                    'border-blue-500' => $index === $currentIndex && $results['stage'] !== 'current',
                    'border-zinc-200 text-zinc-400 dark:border-zinc-700' => $index > $currentIndex,
                ])>
                    <p class="font-medium">{{ $label }}</p>
                    <p class="text-xs text-zinc-500">
                        {{ $index <= $currentIndex && $at ? Carbon::parse($at)->timezone(config('app.timezone'))->translatedFormat('d/m/Y H:i') : '' }}
                    </p>
                </div>
            @endforeach
        </div>
    </flux:card>

    {{-- Contenidos mínimos --}}
    <flux:card class="space-y-4">
        <div class="flex flex-wrap items-center gap-3">
            <flux:heading size="lg">Contenidos mínimos</flux:heading>
            <flux:text class="text-xs">{{ $done }} de {{ count($config['checklist']) }} · marque cada contenido cuando esté incluido</flux:text>
        </div>

        <div class="space-y-2">
            @foreach ($config['checklist'] as $key => $label)
                <flux:checkbox wire:key="check-{{ $key }}" :label="$label" :checked="isset($results['checks'][$key])"
                    wire:click="toggleCheck('{{ $key }}')" />
            @endforeach
        </div>
    </flux:card>

    {{-- Versiones --}}
    <flux:card class="space-y-4">
        <div class="flex items-center justify-between gap-4">
            <flux:heading size="lg">Documentos y versiones</flux:heading>
            <flux:modal.trigger name="document-board-version">
                <flux:button size="sm">Subir nueva versión</flux:button>
            </flux:modal.trigger>
        </div>

        <flux:table>
            <flux:table.columns>
                <flux:table.column>Documento</flux:table.column>
                <flux:table.column>Versión</flux:table.column>
                <flux:table.column>Fecha</flux:table.column>
                <flux:table.column>Cambios</flux:table.column>
                <flux:table.column />
            </flux:table.columns>
            <flux:table.rows>
                @forelse (array_reverse($results['versions'] ?? [], true) as $index => $version)
                    <flux:table.row wire:key="version-{{ $index }}">
                        <flux:table.cell class="font-medium">{{ $version['name'] }}</flux:table.cell>
                        <flux:table.cell>v{{ $index + 1 }}.0</flux:table.cell>
                        <flux:table.cell>{{ Carbon::parse($version['at'])->timezone(config('app.timezone'))->translatedFormat('d/m/Y') }}</flux:table.cell>
                        <flux:table.cell class="text-zinc-500">{{ $version['notes'] ?? '—' }}</flux:table.cell>
                        <flux:table.cell align="end">
                            <flux:button size="xs" variant="ghost" icon="arrow-down-tray" wire:click="download({{ $index }})" />
                        </flux:table.cell>
                    </flux:table.row>
                @empty
                    <x-empty-state.row :colspan="5" icon="document-arrow-up"
                        title="Aún no hay versiones"
                        description="Sube la primera versión del documento para iniciar su revisión." />
                @endforelse
            </flux:table.rows>
        </flux:table>
    </flux:card>

    <flux:modal name="document-board-version" class="md:w-104">
        <form class="space-y-4" wire:submit.prevent="uploadVersion">
            <flux:heading>Subir nueva versión</flux:heading>
            <flux:separator />
            <flux:input label="Documento" wire:model="name" list="document-board-suggestions"
                placeholder="Ej.: {{ $config['suggestions'][0] ?? 'Plan' }}" />
            <datalist id="document-board-suggestions">
                @foreach ($config['suggestions'] as $suggestion)
                    <option value="{{ $suggestion }}"></option>
                @endforeach
            </datalist>
            <flux:textarea label="Cambios de esta versión" rows="2" wire:model="notes" />
            <flux:input label="Archivo (PDF)" type="file" accept="application/pdf" wire:model="file" />
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Subir</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
