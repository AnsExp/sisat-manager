<?php

namespace App\Modules\InformationAnalysis;

use App\Enums\ExposureAgentsAnalysisStep;
use App\Modules\StepChecklistCalculate;

class ExposureAgentsAnalysis extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return ExposureAgentsAnalysisStep::class;
    }
}
