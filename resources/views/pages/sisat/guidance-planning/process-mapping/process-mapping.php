<?php

use App\Enums\ProcessMappingStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Mapeo de procesos de la actividad laboral y métodos de trabajo (literal 1.a).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return ProcessMappingStep::class;
    }
};
