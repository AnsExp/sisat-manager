<flux:table>
    <flux:table.columns>
        <flux:table.column>Elemento</flux:table.column>
        @foreach($months as $month)
            <flux:table.column>{{ $month }}</flux:table.column>
        @endforeach
    </flux:table.columns>
    <flux:table.rows>
        @foreach($this->data as $item)
            <livewire:pages::sisat.information-analysis.basic-services-inspection.table.row :result="$item"
                :key="$item->id" />
        @endforeach
    </flux:table.rows>
</flux:table>