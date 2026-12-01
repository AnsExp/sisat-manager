<?php

use App\Enums\PpeEfficiencyEvaluationStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Evaluación y control de la eficacia de los equipos de protección personal y colectiva (literal 2.1.b).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return PpeEfficiencyEvaluationStep::class;
    }
};
