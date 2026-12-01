<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :company="$company" :activity="$activity" add-text="Agregar riesgo" field-label="Riesgo significativo"
        placeholder="Ej.: Trabajo en altura" summary-label="Riesgos" />
</div>
