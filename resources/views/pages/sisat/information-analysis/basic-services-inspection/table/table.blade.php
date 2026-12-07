<flux:table>
    <flux:table.columns>
        <flux:table.column>Elemento</flux:table.column>
        @foreach($months as $month)
            <flux:table.column>{{ $month }}</flux:table.column>
        @endforeach
    </flux:table.columns>
    <flux:table.rows>
        @forelse($this->data as $item)
            <livewire:pages::sisat.information-analysis.basic-services-inspection.table.row :result="$item"
                :key="$item->id" />
        @empty
            <x-empty-state.row :colspan="count($months) + 1" icon="clipboard-document-check"
                title="Aún no hay seguimientos"
                description="Usa «Agregar seguimiento» para crear el primero." />
        @endforelse
    </flux:table.rows>
</flux:table>