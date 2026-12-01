<div class="space-y-6">

    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <livewire:pages::sisat.information-analysis.basic-services-inspection.store
        :company="$company" :activity="$activity" />

    <livewire:pages::sisat.information-analysis.basic-services-inspection.table
        :company="$company" :activity="$activity" />

</div>
