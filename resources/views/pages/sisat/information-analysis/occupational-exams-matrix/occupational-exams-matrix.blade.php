@php
    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatModule $module
     * @var App\Models\SisatActivity $activity
     */
@endphp

<div class="space-y-6">

    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <livewire:items-step.table :steps="$steps" :company="$company" :activity="$activity" label="Puesto">
        @foreach ($workspaces as $workspace)
            <livewire:items-step.table.row :display="$workspace->name" :item-id="$workspace->id"
                :steps="$steps" :key="$workspace->id" />
        @endforeach
    </livewire:items-step.table>

</div>