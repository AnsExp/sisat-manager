<div class="space-y-6">
    {{-- Encabezado común a todas las actividades --}}
    <x-sisat-header :company="$company" :module="$module" :activity="$activity">
        <x-slot:aside>
            <livewire:pages::sisat.module.activity-progress :company="$company" :activity="$activity"
                :key="'progress-' . $company->id . '-' . $activity->id" />
        </x-slot:aside>

        @if ($this->documentExists())
            <x-slot:actions>
                <flux:button size="sm" icon="arrow-down-tray" wire:click="downloadActivityDocument">
                    Exportar
                </flux:button>
            </x-slot:actions>
        @endif
    </x-sisat-header>

    <livewire:dynamic-component :is="$livewire" :company="$company" :module="$module" :activity="$activity"
        :key="'sisat-' . $company->id . '-' . $module->id . '-' . $activity->id" />
</div>
