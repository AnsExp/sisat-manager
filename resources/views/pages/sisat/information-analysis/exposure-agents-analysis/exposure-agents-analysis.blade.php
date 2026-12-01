<div class="space-y-6">
    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    <x-items-step.given-board :steps="$this->steps()" :records="$this->records" :totals="$this->totals"
        :items="$this->exposureGroups->mapWithKeys(fn ($ges) => [$ges->id => $ges->results['item']['name']])"
        label="GES" summary-label="GES"
        empty-text="Aún no hay GES. Regístralos en «Identificación del trabajador o grupos de exposición similar» (2.3.b)." />
</div>
