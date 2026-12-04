<div class="space-y-5">
    <section class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="p-5 sm:p-6">
            <x-sisat-header :company="$company" :module="$module" :activity="$activity" />
        </div>

        <div class="flex flex-col gap-4 border-t border-zinc-100 bg-zinc-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-zinc-800 dark:bg-zinc-950/40">
            <div>
                <flux:heading size="sm">Mapeo de procesos</flux:heading>
                <flux:subheading size="sm">
                    Registra las actividades y adjunta su representación gráfica.
                </flux:subheading>
            </div>

            <flux:modal.trigger name="process-mapping">
                <flux:button variant="primary" icon="plus">
                    Nuevo proceso
                </flux:button>
            </flux:modal.trigger>
        </div>
    </section>

    <livewire:pages::sisat.guidance-planning.process-mapping.store :company="$company" :activity="$activity" />
    <livewire:pages::sisat.guidance-planning.process-mapping.process-map :company="$company" :activity="$activity" />
    <livewire:pages::sisat.guidance-planning.process-mapping.table :company="$company" :activity="$activity" />
</div>