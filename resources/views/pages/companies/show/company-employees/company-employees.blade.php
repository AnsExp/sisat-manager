@php
    $employees = $this->employees;
@endphp

<div class="flex flex-col lg:flex-row">
    {{-- Filtro por área y cargo: fijo en escritorio, plegable en móvil --}}
    <div x-data="{ open: false }"
        class="border-b border-zinc-200 lg:w-64 lg:shrink-0 lg:border-r lg:border-b-0 dark:border-zinc-700">
        <button type="button" x-on:click="open = !open"
            class="flex w-full items-center justify-between px-4 py-3 text-sm font-medium text-zinc-700 lg:hidden dark:text-zinc-200">
            <span class="flex items-center gap-2">
                <flux:icon name="funnel" variant="micro" class="text-zinc-400" />
                Filtrar por área y cargo
            </span>
            <flux:icon name="chevron-down" variant="mini" class="text-zinc-400 transition-transform"
                x-bind:class="open && 'rotate-180'" />
        </button>
        <div class="hidden p-2 lg:block" x-bind:class="open && 'block!'">
            <livewire:pages::companies.show.workspaces-panel :company="$company" />
        </div>
    </div>

    {{-- Listado --}}
    <div class="min-w-0 flex-1">
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-zinc-200 px-4 py-3 dark:border-zinc-700">
            <div class="flex items-center gap-2">
                <flux:heading>{{ $this->filterLabel }}</flux:heading>
                <flux:badge size="sm">{{ $employees->total() }}</flux:badge>
            </div>
            <flux:input wire:model.live.debounce.300ms="search" icon="magnifying-glass" size="sm"
                placeholder="Buscar por nombre o cédula" class="w-full sm:max-w-64" clearable />
        </div>

        @if ($employees->isEmpty())
            <div class="flex flex-col items-center gap-2 px-4 py-12 text-center">
                <flux:icon name="users" class="size-8 text-zinc-300 dark:text-zinc-600" />
                <flux:text>{{ $search ? 'No se encontraron empleados.' : 'No hay empleados registrados aquí.' }}</flux:text>
            </div>
        @else
            {{-- Escritorio: tabla --}}
            <div class="hidden px-4 md:block">
                <flux:table>
                    <flux:table.columns>
                        <flux:table.column>Empleado</flux:table.column>
                        <flux:table.column>Cédula</flux:table.column>
                        <flux:table.column>Cargo</flux:table.column>
                        <flux:table.column></flux:table.column>
                    </flux:table.columns>
                    <flux:table.rows>
                        @foreach ($employees as $employee)
                            <flux:table.row :key="$employee->id">
                                <flux:table.cell>
                                    <div class="flex items-center gap-3">
                                        <div class="min-w-0">
                                            <div class="truncate font-medium text-zinc-800 dark:text-white">
                                                {{ $employee->display_name() }}
                                            </div>
                                            @if ($employee->email)
                                                <div class="truncate text-xs text-zinc-500">{{ $employee->email }}</div>
                                            @endif
                                        </div>
                                    </div>
                                </flux:table.cell>
                                <flux:table.cell class="font-mono tabular-nums">{{ $employee->id_card }}</flux:table.cell>
                                <flux:table.cell>
                                    <div class="text-zinc-800 dark:text-zinc-200">{{ $employee->position->name }}</div>
                                    <div class="text-xs text-zinc-500">{{ $employee->workspace->name }}</div>
                                </flux:table.cell>
                                <flux:table.cell>
                                    <div class="flex justify-end">
                                        <flux:button href="{{ route('employees.show', $employee) }}" variant="ghost"
                                            size="xs" icon-trailing="chevron-right" inset="top bottom">
                                            Ficha
                                        </flux:button>
                                    </div>
                                </flux:table.cell>
                            </flux:table.row>
                        @endforeach
                    </flux:table.rows>
                </flux:table>
            </div>

            {{-- Móvil: lista de tarjetas --}}
            <div class="divide-y divide-zinc-100 md:hidden dark:divide-zinc-700/60">
                @foreach ($employees as $employee)
                    <a href="{{ route('employees.show', $employee) }}" wire:key="m-{{ $employee->id }}"
                        class="flex items-center gap-3 px-4 py-3 active:bg-zinc-50 dark:active:bg-zinc-700/40">
                        <div class="min-w-0 flex-1">
                            <div class="truncate font-medium text-zinc-800 dark:text-white">{{ $employee->display_name() }}</div>
                            <div class="truncate text-xs text-zinc-500">
                                <span class="font-mono">{{ $employee->id_card }}</span>
                                · {{ $employee->position->name }} · {{ $employee->workspace->name }}
                            </div>
                        </div>
                        <flux:icon name="chevron-right" variant="micro" class="shrink-0 text-zinc-300" />
                    </a>
                @endforeach
            </div>

            <div class="border-t border-zinc-200 px-4 dark:border-zinc-700">
                <flux:pagination :paginator="$employees" />
            </div>
        @endif
    </div>
</div>
