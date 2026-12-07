<div class="space-y-4">
    <div class="flex items-center gap-2">
        <flux:button size="sm" variant="ghost" icon="chevron-left" wire:click="previousYear"
            aria-label="Ver año anterior" />
        <flux:heading size="lg">Cronograma {{ $year }}</flux:heading>
        <flux:button size="sm" variant="ghost" icon="chevron-right" wire:click="nextYear"
            aria-label="Ver año siguiente" />
    </div>

    <flux:table :paginate="$this->data">
        <flux:table.columns>
            <flux:table.column>Elemento</flux:table.column>
            @foreach($months as $month)
                <flux:table.column>{{ $month }}</flux:table.column>
            @endforeach
            <flux:table.column></flux:table.column>
        </flux:table.columns>
        <flux:table.rows>
            @forelse($this->data as $item)
                <livewire:pages::sisat.information-analysis.basic-services-inspection.table.row :result="$item"
                    :year="$year" :key="$item->id . '-' . $year" />
            @empty
                <x-empty-state.row :colspan="count($months) + 2" icon="clipboard-document-check"
                    title="Aún no hay seguimientos"
                    description="Usa «Agregar seguimiento» para crear el primero." />
            @endforelse
        </flux:table.rows>
    </flux:table>
</div>
