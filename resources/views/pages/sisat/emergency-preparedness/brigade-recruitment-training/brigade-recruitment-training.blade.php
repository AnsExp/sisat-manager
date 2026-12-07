<div class="space-y-6">
    <x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :company="$company" :activity="$activity" add-text="Agregar brigada" field-label="Brigada"
        placeholder="Ej.: Primeros auxilios" summary-label="Brigadas" />
</div>
