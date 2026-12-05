<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <livewire:items-step.document :company="$company" :activity="$activity" :steps="$this->steps()" />

    <x-items-step.given-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :items="$this->workspaces->pluck('name', 'id')" label="Área" summary-label="Áreas"
        empty-text="La empresa no tiene áreas registradas." />
</div>