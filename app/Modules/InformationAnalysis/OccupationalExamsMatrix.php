<?php

namespace App\Modules\InformationAnalysis;

use App\Enums\OccupationalExamsMatrixStep;
use App\Modules\StepChecklistCalculate;

class OccupationalExamsMatrix extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return OccupationalExamsMatrixStep::class;
    }
}
