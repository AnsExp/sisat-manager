<?php

namespace App\Modules\EmergencyPreparedness;

use App\Enums\BrigadeRecruitmentTrainingStep;
use App\Modules\StepChecklistCalculate;

class BrigadeRecruitmentTraining extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return BrigadeRecruitmentTrainingStep::class;
    }
}
