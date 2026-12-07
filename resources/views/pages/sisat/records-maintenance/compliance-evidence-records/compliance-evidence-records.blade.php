<div class="space-y-6">
    <x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :company="$company" :activity="$activity" add-text="Agregar requisito" field-label="Requisito"
        placeholder="Ej.: Matriz IPER" summary-label="Requisitos" />
</div>
