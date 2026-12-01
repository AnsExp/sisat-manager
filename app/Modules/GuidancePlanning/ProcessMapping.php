<?php

namespace App\Modules\GuidancePlanning;

use App\Enums\ProcessMappingStep;
use App\Modules\StepChecklistCalculate;

class ProcessMapping extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return ProcessMappingStep::class;
    }
}
