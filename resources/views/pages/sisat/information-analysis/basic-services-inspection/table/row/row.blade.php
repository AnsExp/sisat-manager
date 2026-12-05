@php
    $months = $this->months;
    $current = now()->format('Y-m');
@endphp

<flux:table.row>
    <flux:table.cell>{{ $result->results['item']['name'] }}</flux:table.cell>
    @foreach ($months as $month)
        <flux:table.cell align="center">
            <button type="button" wire:click="toggle('{{ $month['month'] }}')" @disabled($month['future'] || $month['before_start'])
                title="{{ $month['label'] }} · {{ $month['evaluated'] ? 'Ejecutada' : ($month['before_start'] ? 'Antes del inicio del seguimiento' : ($month['future'] ? 'Programada' : ($month['month'] === $current ? 'Pendiente este mes' : 'Atrasada'))) }}"
                @class([
                    'inline-grid size-6 place-items-center rounded-md text-xs font-bold',
                    'cursor-pointer' => !$month['future'] && !$month['before_start'],
                    'bg-green-100 text-green-700 dark:bg-green-900/40 dark:text-green-400' => $month['evaluated'],
                    'bg-red-100 text-red-700 dark:bg-red-900/40 dark:text-red-400' => !$month['evaluated'] && !$month['future'] && !$month['before_start'] && $month['month'] !== $current,
                    'border border-dashed border-zinc-400 dark:border-zinc-500' => !$month['evaluated'] && !$month['before_start'] && $month['month'] === $current,
                    'border border-dashed border-zinc-300 text-zinc-400 opacity-50 dark:border-zinc-600' => $month['future'] || $month['before_start'],
                ])>
                @if ($month['evaluated'])
                    ✓
                @elseif ($month['before_start'])
                    <span aria-hidden="true"></span>
                @elseif ($month['future'])
                    ·
                @elseif ($month['month'] !== $current)
                    !
                @endif
            </button>
        </flux:table.cell>
    @endforeach
    <flux:table.cell>
        <flux:button wire:click="delete" icon="trash" variant="ghost" size="xs" color="red"
            wire:confirm="¿Seguro que deseas eliminar este elemento? Esta acción no se puede deshacer." />
    </flux:table.cell>
</flux:table.row>