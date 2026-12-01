<?php

use App\Enums\HealthCareRecordsStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Registros de atenciones de salud (muestra a revisar) (literal 9.b).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return HealthCareRecordsStep::class;
    }
};
