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
}
