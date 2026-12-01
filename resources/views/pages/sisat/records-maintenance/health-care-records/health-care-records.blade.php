<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :company="$company" :activity="$activity" add-text="Agregar atención" field-label="Atención (muestra)"
        placeholder="Ej.: AT-0412 · 03/11" summary-label="Atenciones" />
</div>
