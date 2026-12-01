<?php

use App\Enums\BrigadeRecruitmentTrainingStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Reclutamiento, selección, conformación, entrenamiento y evaluación de brigadistas (literal 6.e).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return BrigadeRecruitmentTrainingStep::class;
    }
};
