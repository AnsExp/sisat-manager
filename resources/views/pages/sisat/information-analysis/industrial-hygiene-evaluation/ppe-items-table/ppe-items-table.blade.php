@use('App\Enums\IndustrialHygieneEvaluationStep')

<div>
    <flux:table>
        <flux:table.columns>
            <flux:table.column>Agente</flux:table.column>
            @foreach (IndustrialHygieneEvaluationStep::cases() as $step)
                <flux:table.column align="center">{{ $step->label() }}</flux:table.column>
            @endforeach
            <flux:table.column />
        </flux:table.columns>

        <flux:table.rows>
            @foreach ($this->items as $item)
                <livewire:pages::sisat.information-analysis.ppe-efficiency-evaluation.ppe-item-row :item="$item"
                    :key="'ppe-item-' . $item->id" />
            @endforeach
        </flux:table.rows>
    </flux:table>
</div>
