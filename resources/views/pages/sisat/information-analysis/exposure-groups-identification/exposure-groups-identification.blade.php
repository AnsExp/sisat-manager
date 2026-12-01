<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <x-items-step.entered-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :company="$company" :activity="$activity" add-text="Agregar GES" field-label="Grupo de exposición similar (GES)"
        placeholder="Ej.: GES 1 – Ruido y vibración (producción)" summary-label="GES" />
</div>
