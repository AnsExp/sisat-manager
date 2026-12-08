<div class="space-y-6">
    {{-- Encabezado común a todas las actividades --}}
    <x-sisat-header :company="$company" :module="$module" :activity="$activity">

        <x-slot:aside>
            <livewire:pages::sisat.module.activity-progress :company="$company" :activity="$activity" :key="'progress-' . $company->id . '-' . $activity->id" />
        </x-slot:aside>

        <x-slot:actions>
            {{-- Anexos generales de la actividad (evidencias, no ponderan) --}}
            <livewire:pages::sisat.module.activity-documents :company="$company" :activity="$activity"
                :key="'documents-' . $company->id . '-' . $activity->id" />
        </x-slot:actions>
    </x-sisat-header>

    <livewire:pages::sisat.module.activity-documents-table :company="$company" :activity="$activity" />
    <livewire:pages::sisat.module.activity-documents-import :company="$company" :activity="$activity" />

    <livewire:dynamic-component :is="$livewire" :company="$company" :module="$module" :activity="$activity"
        :key="'sisat-' . $company->id . '-' . $module->id . '-' . $activity->id" />
</div>