@use('Illuminate\Support\Carbon')

@php
    $config = $this->config;
    $counts = $this->counts;
    $tones = ['ok' => 'green', 'warn' => 'amber', 'bad' => 'red'];
@endphp

<div class="space-y-4">
    @if ($config['confidential'])
        <flux:callout icon="lock-closed" color="zinc">
            <flux:callout.text>
                Información confidencial: solo la ven los profesionales de la salud del SISAT (Arts. 44 y 45).
            </flux:callout.text>
        </flux:callout>
    @endif

    <div class="flex flex-wrap items-center justify-between gap-4">
        <x-sisat-header-action>
            <flux:button size="sm" variant="primary" wire:click="open">{{ $config['action'] }}</flux:button>
        </x-sisat-header-action>

        <flux:input wire:model.live.debounce.300ms="search" size="sm" icon="magnifying-glass"
            placeholder="Buscar trabajador, cédula o puesto" class="max-w-64" />
    </div>

    {{-- Filtro por estado --}}
    <div class="flex flex-wrap gap-2">
        <flux:button size="xs" :variant="$filter === 'all' ? 'primary' : 'outline'" wire:click="$set('filter', 'all')">
            Todos · {{ $this->employees->count() }}
        </flux:button>
        @foreach ($config['states'] as $key => $state)
            <flux:button size="xs" :variant="$filter === $key ? 'primary' : 'outline'" wire:click="$set('filter', '{{ $key }}')">
                {{ $state['label'] }} · {{ $counts[$key] ?? 0 }}
            </flux:button>
        @endforeach
        @unless ($config['population'])
            <flux:button size="xs" :variant="$filter === 'none' ? 'primary' : 'outline'" wire:click="$set('filter', 'none')">
                Sin registro · {{ $counts['none'] ?? 0 }}
            </flux:button>
        @endunless
    </div>

    <flux:table :paginate="$this->rows">
        <flux:table.columns>
            <flux:table.column>Trabajador</flux:table.column>
            <flux:table.column>Puesto / área</flux:table.column>
            @foreach ($config['fields'] as $field)
                <flux:table.column>{{ $field['label'] }}</flux:table.column>
            @endforeach
            <flux:table.column>Estado</flux:table.column>
            <flux:table.column />
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->rows as $employee)
                @php
                    $record = $this->recordOf($employee);
                    $state = $config['states'][$record?->results['state'] ?? ''] ?? null;
                @endphp
                <flux:table.row wire:key="worker-{{ $employee->id }}">
                    <flux:table.cell>
                        <p class="font-medium">{{ $employee->display_name() }}</p>
                        <p class="text-xs text-zinc-500">CI {{ Str::mask($employee->id_card, '•', 6) }}</p>
                    </flux:table.cell>
                    <flux:table.cell>
                        <p>{{ $employee->position?->name ?? '—' }}</p>
                        <p class="text-xs text-zinc-500">{{ $employee->workspace?->name }}</p>
                    </flux:table.cell>
                    @foreach ($config['fields'] as $key => $field)
                        @php $value = $record?->results['fields'][$key] ?? null; @endphp
                        <flux:table.cell>
                            @if ($value && ($field['type'] ?? null) === 'date')
                                {{ Carbon::parse($value)->translatedFormat('d/m/Y') }}
                            @else
                                {{ $value ?? '—' }}
                            @endif
                        </flux:table.cell>
                    @endforeach
                    <flux:table.cell>
                        @if ($state)
                            <flux:badge size="sm" :color="$tones[$state['tone']] ?? 'zinc'">{{ $state['label'] }}</flux:badge>
                        @else
                            <flux:badge size="sm">Sin registro</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell align="end">
                        <flux:button size="xs" wire:click="open({{ $employee->id }})">{{ $record ? 'Actualizar' : 'Registrar' }}</flux:button>
                    </flux:table.cell>
                </flux:table.row>
            @empty
                @php
                    [$emptyTitle, $emptyText] = match (true) {
                        $search !== '' || $filter !== 'all' => ['Sin resultados', 'Prueba con otra búsqueda o filtro.'],
                        (bool) $config['population'] => ['Aún no hay registros', 'Usa «' . $config['action'] . '» para registrar el primero.'],
                        default => ['Aún no hay trabajadores', 'Registra trabajadores en la ficha de la empresa.'],
                    };
                @endphp
                <x-empty-state.row :colspan="count($config['fields']) + 4" icon="users" :title="$emptyTitle" :description="$emptyText" />
            @endforelse
        </flux:table.rows>
    </flux:table>

    <livewire:boards.workers.form :company="$company" :activity="$activity" />
</div>
