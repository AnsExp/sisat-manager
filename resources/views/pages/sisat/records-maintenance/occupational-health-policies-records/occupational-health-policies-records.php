<?php

use App\Enums\OccupationalHealthPoliciesRecordsStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Políticas, programas y lineamientos de salud en el trabajo (literal 9.a).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return OccupationalHealthPoliciesRecordsStep::class;
    }
};
