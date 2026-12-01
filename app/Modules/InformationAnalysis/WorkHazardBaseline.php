<?php

namespace App\Modules\InformationAnalysis;

use App\Enums\WorkHazardBaselineStep;
use App\Modules\StepChecklistCalculate;

class WorkHazardBaseline extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return WorkHazardBaselineStep::class;
    }

    /**
     * Sin registros se considera cumplida (criterio que ya tenía la actividad).
     */
    protected function whenEmpty(): float
    {
        return 1;
    }
}
