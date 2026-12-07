<div class="space-y-5">
    <x-sisat-header-action>
        <flux:modal.trigger name="process-mapping">
            <flux:button size="sm" variant="primary" icon="plus">Nuevo proceso</flux:button>
        </flux:modal.trigger>
    </x-sisat-header-action>

    <livewire:pages::sisat.guidance-planning.process-mapping.store :company="$company" :activity="$activity" />
    <livewire:pages::sisat.guidance-planning.process-mapping.process-map :company="$company" :activity="$activity" />
    <livewire:pages::sisat.guidance-planning.process-mapping.table :company="$company" :activity="$activity" />
</div>