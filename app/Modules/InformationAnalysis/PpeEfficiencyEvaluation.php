<?php

namespace App\Modules\InformationAnalysis;

use App\Enums\PpeEfficiencyEvaluationStep;
use App\Modules\StepChecklistCalculate;

class PpeEfficiencyEvaluation extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return PpeEfficiencyEvaluationStep::class;
    }

    /**
     * Sin registros se considera cumplida (criterio que ya tenía la actividad).
     */
    protected function whenEmpty(): float
    {
        return 1;
    }
}
