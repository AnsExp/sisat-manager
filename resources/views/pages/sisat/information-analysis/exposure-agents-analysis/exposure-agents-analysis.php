<?php

use App\Enums\ExposureAgentsAnalysisStep;
use App\Livewire\Concerns\StepBoardPage;
use App\Models\SisatResult;
use App\Support\StepChecklist;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Análisis de los agentes de exposición: vías de entrada, tipos de exposición, VLP y efectos adversos (literal 2.3.c).
 * Tablero de pasos sobre los GES registrados en la identificación de grupos de
 * exposición similar (2.3.b, exposure_groups_identification).
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return ExposureAgentsAnalysisStep::class;
    }

    /**
     * GES de la empresa, tal como se ingresaron en 2.3.b.
     *
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function exposureGroups(): Collection
    {
        return StepChecklist::enteredItemsOf('exposure_groups_identification', $this->company);
    }

    /**
     * Un registro por GES, indexado por id del GES.
     *
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function records(): Collection
    {
        return StepChecklist::recordsFor($this->activity, $this->company, 'ges', $this->exposureGroups->pluck('id'));
    }
};
