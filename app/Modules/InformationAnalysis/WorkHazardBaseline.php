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
}
