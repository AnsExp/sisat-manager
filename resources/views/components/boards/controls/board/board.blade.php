@use('Illuminate\Support\Carbon')

@php
    $measures = $this->measures;
    $byLevel = $measures->countBy('results.measure.hierarchy');
    $implemented = $measures->where('results.state', 'implemented')->count();
    $levelColors = ['moderate' => 'zinc', 'important' => 'amber', 'intolerable' => 'red'];
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <x-sisat-header-action>
            <flux:modal.trigger name="controls-board-store">
                <flux:button size="sm" variant="primary">Nueva medida</flux:button>
            </flux:modal.trigger>
        </x-sisat-header-action>

        <div class="text-sm">
            <span class="text-zinc-500 dark:text-zinc-400">Medidas implementadas</span>
            <span class="font-semibold">{{ $implemented }} de {{ $measures->count() }}</span>
            @if ($measures->isNotEmpty())
                <span class="text-xs text-zinc-500">({{ round($implemented / $measures->count() * 100) }} %)</span>
            @endif
        </div>
    </div>

    {{-- Medidas por nivel de la jerarquía --}}
    <flux:card>
        <div class="flex flex-wrap items-end gap-2">
            @foreach ($this::HIERARCHY as $key => $label)
                <div class="min-w-24 flex-1 text-center">
                    <div @class([
                        'grid place-items-center rounded-md font-bold',
                        'bg-green-100 dark:bg-green-900' => $loop->index < 3,
                        'bg-amber-100 dark:bg-amber-900' => $loop->index >= 3,
                    ]) style="height: {{ 18 + ($byLevel[$key] ?? 0) * 14 }}px">
                        {{ $byLevel[$key] ?? 0 }}
                    </div>
                    <p class="mt-1 text-xs text-zinc-500">{{ $loop->iteration }}. {{ $label }}</p>
                </div>
            @endforeach
        </div>
    </flux:card>

    <flux:table>
        <flux:table.columns>
            <flux:table.column>Peligro / riesgo</flux:table.column>
            <flux:table.column>Nivel</flux:table.column>
            <flux:table.column>Jerarquía</flux:table.column>
            <flux:table.column>Medida</flux:table.column>
            <flux:table.column>Responsable</flux:table.column>
            <flux:table.column>Plazo</flux:table.column>
            <flux:table.column>Estado</flux:table.column>
            <flux:table.column />
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($measures as $record)
                @php $measure = $record->results['measure']; @endphp
                <flux:table.row wire:key="measure-{{ $record->id }}">
                    <flux:table.cell class="font-medium">{{ $measure['hazard'] }}</flux:table.cell>
                    <flux:table.cell>
                        <flux:badge size="sm" :color="$levelColors[$measure['level']] ?? 'zinc'">{{ $this::LEVELS[$measure['level']] ?? '—' }}</flux:badge>
                    </flux:table.cell>
                    <flux:table.cell>{{ $this::HIERARCHY[$measure['hierarchy']] ?? '—' }}</flux:table.cell>
                    <flux:table.cell>{{ $measure['measure'] }}</flux:table.cell>
                    <flux:table.cell>{{ $measure['owner'] }}</flux:table.cell>
                    <flux:table.cell>
                        {{ Carbon::parse($measure['due'])->translatedFormat('d/m/Y') }}
                        @if ($this->isOverdue($record))
                            <flux:badge size="sm" color="red">Vencida</flux:badge>
                        @endif
                    </flux:table.cell>
                    <flux:table.cell>
                        <flux:select size="sm" wire:change="changeState({{ $record->id }}, $event.target.value)">
                            @foreach ($this::STATES as $key => $label)
                                <flux:select.option :value="$key" :selected="$record->results['state'] === $key">{{ $label }}</flux:select.option>
                            @endforeach
                        </flux:select>
                    </flux:table.cell>
                    <flux:table.cell align="end">
                        <flux:button size="xs" variant="ghost" icon="trash" wire:click="remove({{ $record->id }})"
                            wire:confirm="¿Eliminar esta medida?" />
                    </flux:table.cell>
                </flux:table.row>
            @empty
                <x-empty-state.row :colspan="8" icon="shield-check"
                    title="Aún no hay medidas de control"
                    description="Usa «Nueva medida» para registrar la primera." />
            @endforelse
        </flux:table.rows>
    </flux:table>

    <flux:modal name="controls-board-store" class="md:w-120">
        <form class="space-y-4" wire:submit.prevent="store">
            <flux:heading>Nueva medida de control</flux:heading>
            <flux:separator />

            <flux:input label="Peligro / riesgo" wire:model="form.hazard" list="controls-board-hazards"
                placeholder="Ej.: {{ $this->config['suggestions'][0][0] ?? 'Ruido' }}" />
            <datalist id="controls-board-hazards">
                @foreach ($this->config['suggestions'] as [$hazard])
                    <option value="{{ $hazard }}"></option>
                @endforeach
            </datalist>

            <div class="grid grid-cols-2 gap-4">
                <flux:select label="Nivel de riesgo" wire:model="form.level">
                    <flux:select.option value="">Seleccione una opcion...</flux:select.option>
                    @foreach ($this::LEVELS as $key => $label)
                        <flux:select.option :value="$key">{{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
                <flux:select label="Nivel de la jerarquía" wire:model="form.hierarchy">
                    <flux:select.option value="">Seleccione una opcion...</flux:select.option>
                    @foreach ($this::HIERARCHY as $key => $label)
                        <flux:select.option :value="$key">{{ $loop->iteration }}. {{ $label }}</flux:select.option>
                    @endforeach
                </flux:select>
            </div>

            <flux:input label="Medida" wire:model="form.measure" list="controls-board-measures" />
            <datalist id="controls-board-measures">
                @foreach ($this->config['suggestions'] as [, $measure])
                    <option value="{{ $measure }}"></option>
                @endforeach
            </datalist>

            <div class="grid grid-cols-2 gap-4">
                <flux:input label="Responsable" wire:model="form.owner" />
                <flux:input label="Plazo" type="date" wire:model="form.due" />
            </div>

            <flux:callout icon="information-circle" color="blue">
                <flux:callout.text>
                    Elija primero el nivel más alto posible: eliminación → sustitución → ingeniería → administrativo → EPP.
                </flux:callout.text>
            </flux:callout>

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Agregar</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
