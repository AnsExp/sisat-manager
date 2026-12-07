@use('Illuminate\Support\Carbon')

@php
    $config = $this->config;
    $selected = $this->selected;
    $issuedCount = $this->reports->filter(fn ($report) => ! empty($report->results['issued']))->count();
@endphp

<div class="space-y-6">
    <div class="flex flex-wrap items-center justify-between gap-4">
        <x-sisat-header-action>
            <flux:modal.trigger name="report-board-period">
                <flux:button size="sm" variant="primary">Agregar período</flux:button>
            </flux:modal.trigger>
        </x-sisat-header-action>

        <div class="text-sm">
            <span class="text-zinc-500 dark:text-zinc-400">Informes emitidos</span>
            <span class="font-semibold">{{ $issuedCount }} de {{ $this->reports->count() }}</span>
        </div>
    </div>

    <flux:card class="grid gap-6 md:grid-cols-[minmax(200px,1fr)_2fr]">
        {{-- Períodos --}}
        <div class="space-y-1">
            @forelse ($this->reports as $report)
                @php $issued = ! empty($report->results['issued']); @endphp
                <button type="button" wire:click="select({{ $report->id }})" wire:key="report-{{ $report->id }}"
                    @class([
                        'flex w-full items-center justify-between gap-2 rounded-lg px-3 py-2 text-left text-sm',
                        'bg-zinc-100 dark:bg-zinc-700' => $selected?->id === $report->id,
                    ])>
                    <span class="font-medium">{{ $report->results['period']['label'] }}</span>
                    <flux:badge size="sm" :color="$issued ? 'green' : 'amber'">{{ $issued ? 'Emitido' : 'En elaboración' }}</flux:badge>
                </button>
            @empty
                <x-empty-state icon="calendar" title="Aún no hay períodos" class="min-h-32! py-6!"
                    description="Usa «Agregar período» para crear el primero." />
            @endforelse
        </div>

        {{-- Contenido del período elegido --}}
        @if ($selected)
            @php
                $issued = $selected->results['issued'] ?? null;
                $done = count(array_intersect_key($selected->results['sections'] ?? [], $config['sections']));
            @endphp
            <div class="space-y-4">
                <div class="flex flex-wrap items-center gap-3">
                    <flux:heading size="lg">{{ $selected->results['period']['label'] }}</flux:heading>
                    <flux:text class="text-xs">{{ $done }} de {{ count($config['sections']) }} secciones</flux:text>
                    <div class="ml-auto flex gap-2">
                        @unless ($issued)
                            <flux:button size="xs" variant="ghost" icon="trash" wire:click="remove"
                                wire:confirm="¿Eliminar este período?" />
                            <flux:button size="sm" variant="primary" wire:click="openIssue" :disabled="! $this->isComplete($selected)">
                                Emitir informe
                            </flux:button>
                        @endunless
                    </div>
                </div>

                <div class="space-y-2">
                    @foreach ($config['sections'] as $key => $label)
                        <flux:checkbox wire:key="section-{{ $selected->id }}-{{ $key }}" :label="$label"
                            :checked="isset($selected->results['sections'][$key])" :disabled="(bool) $issued"
                            wire:click="toggleSection('{{ $key }}')" />
                    @endforeach
                </div>

                @if ($issued)
                    <flux:callout icon="check-circle" color="green">
                        <flux:callout.text>
                            Emitido el {{ Carbon::parse($issued['date'])->translatedFormat('d/m/Y') }} · entregado a {{ $issued['to'] }}
                            @if ($issued['document']) · constancia: {{ $issued['document']['name'] }} @endif
                        </flux:callout.text>
                    </flux:callout>
                @endif
            </div>
        @elseif ($this->reports->isNotEmpty())
            <x-empty-state icon="cursor-arrow-rays" title="Selecciona un período"
                description="Elige un período de la lista para completar o revisar su informe." />
        @else
            <x-empty-state icon="document-chart-bar" title="El informe aún no tiene contenido"
                description="Cuando agregues un período, aquí podrás completar sus secciones y emitirlo." />
        @endif
    </flux:card>

    {{-- Agregar período --}}
    <flux:modal name="report-board-period" class="md:w-96">
        <form class="space-y-4" wire:submit.prevent="addPeriod">
            <flux:heading>Agregar período</flux:heading>
            <flux:separator />
            <flux:input label="Período" wire:model="label" list="report-board-suggestions" placeholder="Ej.: {{ $config['suggestions'][0] ?? '2026' }}" />
            <datalist id="report-board-suggestions">
                @foreach ($config['suggestions'] as $suggestion)
                    <option value="{{ $suggestion }}"></option>
                @endforeach
            </datalist>
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Agregar</flux:button>
            </div>
        </form>
    </flux:modal>

    {{-- Emitir informe --}}
    <flux:modal name="report-board-issue" class="md:w-104">
        <form class="space-y-4" wire:submit.prevent="issue">
            <flux:heading>Emitir {{ $selected?->results['period']['label'] }}</flux:heading>
            <flux:separator />
            <flux:input label="Fecha de emisión" type="date" max="{{ date('Y-m-d') }}" wire:model="issuedOn" />
            <flux:input label="Entregado a" wire:model="deliveredTo" placeholder="Ej.: Gerencia general" />
            <flux:input label="Constancia de recepción (PDF, opcional)" type="file" accept="application/pdf" wire:model="document" />
            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Emitir</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
