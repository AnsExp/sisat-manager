<?php

namespace App\Modules\InformationAnalysis;

use App\Enums\IndustrialHygieneEvaluationStep;
use App\Modules\StepChecklistCalculate;

class IndustrialHygieneEvaluation extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return IndustrialHygieneEvaluationStep::class;
    }
}
