<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :company="$company" :activity="$activity" add-text="Agregar proceso" field-label="Proceso / área"
        placeholder="Ej.: Producción - corte" summary-label="Procesos" />

    <flux:button size="sm" variant="primary" wire:click="export">Exportar</flux:button>

</div>