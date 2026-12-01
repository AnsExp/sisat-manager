<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :company="$company" :activity="$activity" add-text="Agregar EPP" field-label="EPP / protección"
        placeholder="Ej.: Protector auditivo, Guardas de prensas" summary-label="Ítems" :summary="false" />
</div>
