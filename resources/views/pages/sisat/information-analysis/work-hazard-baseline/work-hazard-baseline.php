<?php

use App\Enums\WorkHazardBaselineStep;
use App\Livewire\Concerns\StepBoardPage;
use App\Models\SisatResult;
use App\Support\StepChecklist;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Línea base de identificación de peligros, evaluación de riesgos y medidas de
 * control (literal 2.1.a). Tablero de pasos sobre los puestos de la empresa,
 * agrupados por área; los puestos vienen de otro módulo. Cada puesto avanza por:
 * peligros identificados → riesgos evaluados → medidas definidas → vigente.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return WorkHazardBaselineStep::class;
    }

    #[Computed]
    public function workspaces(): Collection
    {
        return $this->company
            ->workspaces()
            ->with(['positions' => fn ($query) => $query->orderBy('name')])
            ->orderBy('name')
            ->get();
    }

    /**
     * Un registro por puesto, indexado por id del puesto.
     *
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function records(): Collection
    {
        $positionIds = $this->workspaces->flatMap->positions->pluck('id');

        return StepChecklist::recordsFor($this->activity, $this->company, 'position', $positionIds);
    }
};
