<?php

use App\Enums\EmergencyContingencyPlansStep;
use App\Livewire\Concerns\StepBoardPage;
use App\Models\SisatResult;
use App\Support\StepChecklist;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Planes de emergencia y contingencia (literal 6.b).
 * Tablero de pasos sobre las áreas de la empresa, que vienen de otro módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return EmergencyContingencyPlansStep::class;
    }

    #[Computed]
    public function workspaces(): Collection
    {
        return $this->company->workspaces()->orderBy('name')->get();
    }

    /**
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function records(): Collection
    {
        return StepChecklist::recordsFor($this->activity, $this->company, 'workspace', $this->workspaces->pluck('id'));
    }
};
