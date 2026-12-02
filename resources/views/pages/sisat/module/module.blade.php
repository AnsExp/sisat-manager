<div>

    <livewire:dynamic-component :is="$livewire" :company="$company" :module="$module" :activity="$activity"
        :key="'sisat-' . $company->id . '-' . $module->id . '-' . $activity->id" />

    @if ($this->documentExists())
        <div class="flex justify-end">
            <flux:button icon="arrow-down-tray" wire:click="downloadActivityDocument" class="rounded-full shadow-lg w-full">
                Exportar
            </flux:button>
        </div>
    @endif

</div>