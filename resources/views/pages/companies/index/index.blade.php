@php
    $companies = $this->data;
    $metrics = $this->metrics;
    $riskDots = ['low' => 'bg-green-500', 'medium' => 'bg-amber-500', 'high' => 'bg-red-500'];
@endphp

<div class="space-y-6">
    {{-- Encabezado --}}
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="xl" level="1">Empresas</flux:heading>
            <flux:text class="mt-1">Gestiona las empresas registradas y su nivel de riesgo.</flux:text>
        </div>
        <flux:modal.trigger name="form-store">
            <flux:button icon="plus" size="sm" variant="primary" wire:click="$dispatch('load-data')">
                Nueva empresa
            </flux:button>
        </flux:modal.trigger>
    </div>

    {{-- Métricas --}}
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
        <div class="flex items-center justify-between rounded-lg border border-zinc-200 px-5 py-4 dark:border-zinc-700">
            <div>
                <flux:text size="sm">Total de empresas</flux:text>
                <flux:heading size="xl" class="mt-1 tabular-nums">{{ number_format($metrics['companies']) }}
                </flux:heading>
            </div>
            <flux:icon name="building-office-2" class="size-6 text-zinc-400 dark:text-zinc-500" />
        </div>

        @foreach ($metrics['levels'] as $level => $count)
            @php $percent = $metrics['companies'] ? round($count * 100 / $metrics['companies']) : 0; @endphp
            <div class="rounded-lg border border-zinc-200 px-5 py-4 dark:border-zinc-700">
                <div class="flex items-center gap-2">
                    <span class="size-2 rounded-full {{ $riskDots[$level] }}"></span>
                    <flux:text size="sm">Riesgo {{ str(App\Enums\RiskLevel::from($level)->label())->lower() }}</flux:text>
                </div>
                <div class="mt-1 flex items-baseline gap-2">
                    <flux:heading size="xl" class="tabular-nums">{{ number_format($count) }}</flux:heading>
                    <flux:text size="sm" class="tabular-nums">{{ $percent }}%</flux:text>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Listado --}}
    <div class="rounded-lg border border-zinc-200 dark:border-zinc-700">
        <div class="flex items-center justify-between gap-4 border-b border-zinc-200 px-5 py-3 dark:border-zinc-700">
            <flux:heading>Listado</flux:heading>
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" size="sm"
                placeholder="Buscar por nombre o RUC" class="max-w-64" clearable />
        </div>

        <div class="px-5">
            <flux:table :paginate="$companies">
                <flux:table.columns>
                    <flux:table.column>Empresa</flux:table.column>
                    <flux:table.column>Riesgo</flux:table.column>
                    <flux:table.column>Empleados</flux:table.column>
                    <flux:table.column>Categoria</flux:table.column>
                    <flux:table.column></flux:table.column>
                </flux:table.columns>
                <flux:table.rows>
                    @forelse ($companies as $company)
                        <flux:table.row :key="$company->id">
                            <flux:table.cell>
                                <div class="min-w-0">
                                    <div class="truncate font-medium text-zinc-800 dark:text-white">{{ $company->name }}
                                    </div>
                                    <div class="font-mono text-xs text-zinc-500">{{ $company->ruc }}</div>
                                </div>
                            </flux:table.cell>
                            <flux:table.cell>
                                <flux:badge size="sm" inset="top bottom" :color="$company->ciiu->level->color()">
                                    {{ $company->ciiu->level->label() }}
                                </flux:badge>
                            </flux:table.cell>
                            <flux:table.cell>{{ $company->employees_count }}
                            </flux:table.cell>
                            <flux:table.cell>{{ $this->category($company) }}</flux:table.cell>
                            <flux:table.cell>
                                <div class="flex justify-end gap-1">
                                    <flux:tooltip content="Ver">
                                        <flux:button variant="ghost" size="xs" icon="eye" inset="top bottom"
                                            href="{{ route('companies.show', $company) }}" />
                                    </flux:tooltip>
                                    <flux:tooltip content="Editar">
                                        <flux:button variant="ghost" size="xs" icon="pencil" inset="top bottom"
                                            wire:click="$dispatch('load-data',{id:{{ $company->id }}})" />
                                    </flux:tooltip>
                                    <flux:tooltip content="Eliminar">
                                        <flux:button variant="ghost" size="xs" icon="trash" inset="top bottom" color="red"
                                            wire:click="delete({{ $company->id }})"
                                            wire:confirm="¿Esta seguro de eliminar la compañía {{ $company->name }}? Esta acción es irreversible" />
                                    </flux:tooltip>
                                </div>
                            </flux:table.cell>
                        </flux:table.row>
                    @empty
                        <flux:table.row>
                            <flux:table.cell colspan="5" class="py-10 text-center">
                                <flux:text>
                                    {{ $search ? 'No se encontraron empresas.' : 'Aún no hay empresas registradas.' }}
                                </flux:text>
                            </flux:table.cell>
                        </flux:table.row>
                    @endforelse
                </flux:table.rows>
            </flux:table>
        </div>
    </div>

    <livewire:pages::companies.index.form-store />
</div>