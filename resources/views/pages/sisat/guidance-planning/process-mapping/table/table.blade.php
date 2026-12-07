<section class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 p-6">
    <div class="flex items-center justify-between border-b border-zinc-100 px-5 py-4 sm:px-6 dark:border-zinc-800">
        <div>
            <flux:heading size="sm">Procesos registrados</flux:heading>
            <flux:subheading size="sm">{{ $this->data->total() }} {{ $this->data->total() === 1 ? 'registro' : 'registros' }}</flux:subheading>
        </div>
        <flux:badge size="sm" color="zinc">Listado</flux:badge>
    </div>

    @if($this->data->isEmpty())
        <x-empty-state icon="squares-2x2" title="Aún no hay procesos"
            description="Usa «Nuevo proceso» para comenzar el mapeo." />
    @else
        <flux:table :paginate="$this->data">
            <flux:table.columns>
                <flux:table.column>Proceso</flux:table.column>
                <flux:table.column>Mapa del proceso</flux:table.column>
                <flux:table.column></flux:table.column>
            </flux:table.columns>
            <flux:table.rows>
                @foreach ($this->data as $result)
                    <livewire:pages::sisat.guidance-planning.process-mapping.table.row :key="$result->id" :result="$result" />
                @endforeach
            </flux:table.rows>
        </flux:table>
    @endif
</section>