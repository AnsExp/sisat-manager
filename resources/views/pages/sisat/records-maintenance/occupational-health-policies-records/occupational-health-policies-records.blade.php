<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :company="$company" :activity="$activity" add-text="Agregar documento" field-label="Documento"
        placeholder="Ej.: Política de salud en el trabajo" summary-label="Documentos" />
</div>
