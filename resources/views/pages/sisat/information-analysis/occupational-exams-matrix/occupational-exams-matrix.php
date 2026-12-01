<?php

use App\Enums\OccupationalExamsMatrixStep;
use App\Livewire\Concerns\StepBoardPage;
use App\Models\SisatResult;
use App\Support\StepChecklist;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Matriz de exámenes ocupacionales de acuerdo con los riesgos laborales y el
 * puesto de trabajo (literal 2.2.a). Tablero de pasos sobre las áreas de la
 * empresa, que vienen de otro módulo: aquí no se agregan.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return OccupationalExamsMatrixStep::class;
    }

    #[Computed]
    public function workspaces(): Collection
    {
        return $this->company->workspaces()->orderBy('name')->get();
    }

    /**
     * Un registro por área, indexado por id del área.
     *
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function records(): Collection
    {
        return StepChecklist::recordsFor($this->activity, $this->company, 'workspace', $this->workspaces->pluck('id'));
    }
};
