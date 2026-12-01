<?php

namespace App\Modules\EmergencyPreparedness;

use App\Enums\EmergencyContingencyPlansStep;
use App\Modules\StepChecklistCalculate;

class EmergencyContingencyPlans extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return EmergencyContingencyPlansStep::class;
    }
}
