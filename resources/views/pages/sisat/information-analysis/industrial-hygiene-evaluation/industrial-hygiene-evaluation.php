<?php

use App\Enums\IndustrialHygieneEvaluationStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Evaluación de higiene del trabajo y seguimiento de las medidas de control (literal 2.1.d).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return IndustrialHygieneEvaluationStep::class;
    }
};
