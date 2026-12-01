<?php

namespace App\Modules\RecordsMaintenance;

use App\Enums\HealthCareRecordsStep;
use App\Modules\StepChecklistCalculate;

class HealthCareRecords extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return HealthCareRecordsStep::class;
    }
}
