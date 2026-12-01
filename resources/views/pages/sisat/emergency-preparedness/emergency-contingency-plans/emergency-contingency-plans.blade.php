<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <x-items-step.given-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :items="$this->workspaces->pluck('name', 'id')" label="Centro / área" summary-label="Áreas"
        empty-text="La empresa no tiene áreas registradas." />
</div>
