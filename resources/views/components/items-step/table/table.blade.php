<div>
    <flux:table>
        <flux:table.columns>
            <flux:table.column>Agente</flux:table.column>
            @foreach ($steps as $step)
                <flux:table.column align="center">{{ $step->label() }}</flux:table.column>
            @endforeach
            <flux:table.column />
        </flux:table.columns>

        <flux:table.rows>
        </flux:table.rows>
    </flux:table>
</div>