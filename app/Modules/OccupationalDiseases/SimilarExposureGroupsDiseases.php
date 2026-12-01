<?php

namespace App\Modules\OccupationalDiseases;

use App\Enums\SimilarExposureGroupsDiseasesStep;
use App\Modules\StepChecklistCalculate;

class SimilarExposureGroupsDiseases extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return SimilarExposureGroupsDiseasesStep::class;
    }
}
