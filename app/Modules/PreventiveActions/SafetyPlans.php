<?php

namespace App\Modules\PreventiveActions;

use App\Enums\SafetyPlansStep;
use App\Modules\StepChecklistCalculate;

class SafetyPlans extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return SafetyPlansStep::class;
    }
}
