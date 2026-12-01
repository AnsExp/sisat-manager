<?php

use App\Enums\ComplianceEvidenceRecordsStep;
use App\Livewire\Concerns\StepBoardPage;
use Livewire\Component;

/**
 * Evidencia del cumplimiento de políticas, programas y lineamientos de salud en el trabajo (literal 9.g).
 * Tablero de pasos sobre ítems que el usuario ingresa en este módulo.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return ComplianceEvidenceRecordsStep::class;
    }
};
