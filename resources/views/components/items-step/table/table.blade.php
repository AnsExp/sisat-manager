{{--
    Tabla genérica de un tablero de pasos (componente Blade, sin estado).

    <x-items-step.table :steps="MiEnum::class" label="Puesto">
        <livewire:items-step.table.row ... />   (una por ítem)
    </x-items-step.table>

    Para filas de grupo (por ejemplo, el área de los puestos) usa colspan="{{ count(MiEnum::cases()) + 2 }}".
--}}
@props(['steps', 'label'])

<flux:table>
    <flux:table.columns>
        <flux:table.column>{{ $label }}</flux:table.column>

        @foreach ($steps::cases() as $step)
            <flux:table.column align="center">{{ $step->label() }}</flux:table.column>
        @endforeach

        <flux:table.column />
    </flux:table.columns>

    <flux:table.rows>
        {{ $slot }}
    </flux:table.rows>
</flux:table>
