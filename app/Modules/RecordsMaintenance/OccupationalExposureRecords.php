<?php

namespace App\Modules\RecordsMaintenance;

use App\Enums\OccupationalExposureRecordsStep;
use App\Modules\StepChecklistCalculate;

class OccupationalExposureRecords extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return OccupationalExposureRecordsStep::class;
    }
}
