<?php

use App\Enums\ExposureGroupsIdentificationStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Identificación del trabajador o grupos de exposición similar (GES) (literal 2.3.b).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return ExposureGroupsIdentificationStep::class;
    }
};
