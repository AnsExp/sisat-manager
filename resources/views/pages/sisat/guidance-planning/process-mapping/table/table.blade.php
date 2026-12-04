<section class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900 p-6">
    <div class="flex items-center justify-between border-b border-zinc-100 px-5 py-4 sm:px-6 dark:border-zinc-800">
        <div>
            <flux:heading size="sm">Procesos registrados</flux:heading>
            <flux:subheading size="sm">{{ $this->data->total() }} {{ $this->data->total() === 1 ? 'registro' : 'registros' }}</flux:subheading>
        </div>
        <flux:badge size="sm" color="zinc">Listado</flux:badge>
    </div>

    @if($this->data->isEmpty())
        <div class="flex min-h-48 flex-col items-center justify-center gap-3 px-6 py-10 text-center">
            <div class="flex size-11 items-center justify-center rounded-full bg-zinc-100 text-zinc-500 dark:bg-zinc-800 dark:text-zinc-400">
                <flux:icon name="squares-2x2" class="size-5" />
            </div>
            <div>
                <flux:heading size="sm">Aún no hay procesos</flux:heading>
                <flux:subheading size="sm">Crea el primer proceso para comenzar el mapeo.</flux:subheading>
            </div>
        </div>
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