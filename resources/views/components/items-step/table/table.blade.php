<div>
    <flux:table>
        <flux:table.columns>

            <flux:table.column align="center">{{ $label }}</flux:table.column>

            @foreach ($steps as $step)
                <flux:table.column wire:key="column-{{ $step->value }}" align="center">
                    {{ $step->label() }}
                </flux:table.column>
            @endforeach

            <flux:table.column />
        </flux:table.columns>

        <flux:table.rows>
            {{ $slot }}
        </flux:table.rows>
    </flux:table>
</div>