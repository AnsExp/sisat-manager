<?php

use App\Enums\SafetyPlansStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Planes de seguridad de acuerdo con los riesgos laborales identificados (literal 4.b).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return SafetyPlansStep::class;
    }
};
