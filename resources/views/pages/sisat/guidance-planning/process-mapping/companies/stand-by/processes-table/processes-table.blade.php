<div>
    <flux:table :paginate="$this->data">
        <flux:table.columns>
            <flux:table.column>Nombre</flux:table.column>
            <flux:table.column>Firma de seguridad</flux:table.column>
            <flux:table.column>Cumple</flux:table.column>
            <flux:table.column></flux:table.column>
        </flux:table.columns>

        <flux:table.rows>
            @forelse ($this->data as $result)
                <livewire:pages::sisat.guidance-planning.process-mapping.processes-table-row :result="$result" />
            @empty
                <x-empty-state.row :colspan="4" icon="squares-2x2"
                    title="Aún no hay procedimientos"
                    description="Usa «Agregar procedimiento» para registrar el primero." />
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>