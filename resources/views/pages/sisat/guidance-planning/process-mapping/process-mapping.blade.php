<div class="space-y-6">

    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <flux:modal.trigger name="process-mapping">
        <flux:button size="sm" variant="primary">Nuevo proyecto</flux:button>
    </flux:modal.trigger>

    <livewire:pages::sisat.guidance-planning.process-mapping.store :company="$company" :activity="$activity" />
    <livewire:pages::sisat.guidance-planning.process-mapping.process-map :company="$company" :activity="$activity" />
    <livewire:pages::sisat.guidance-planning.process-mapping.table :company="$company" :activity="$activity" />

</div>