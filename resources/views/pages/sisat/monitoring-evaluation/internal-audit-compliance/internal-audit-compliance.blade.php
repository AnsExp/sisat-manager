<div class="space-y-6">
    <x-items-step.given-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :items="$this->components->pluck('name', 'id')" label="Componente" summary-label="Componentes"
        empty-text="Ningún componente SISAT aplica a la empresa con su categoría actual." />
</div>
