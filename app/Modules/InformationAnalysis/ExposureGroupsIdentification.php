<?php

namespace App\Modules\InformationAnalysis;

use App\Enums\ExposureGroupsIdentificationStep;
use App\Modules\StepChecklistCalculate;

class ExposureGroupsIdentification extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return ExposureGroupsIdentificationStep::class;
    }
}
