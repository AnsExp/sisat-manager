<x-layouts::app :title="__('Dashboard')">
    <div class="space-y-6">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <flux:heading size="xl" level="1">Empresas</flux:heading>
                <flux:text class="mt-1">Abre una empresa para ver su cumplimiento y sus actividades.</flux:text>
            </div>
            <flux:button size="sm" icon="building-office-2" :href="route('companies.index')" wire:navigate>
                Gestionar empresas
            </flux:button>
        </div>

        <livewire:pages::dashboard.companies-board />
    </div>
</x-layouts::app>
