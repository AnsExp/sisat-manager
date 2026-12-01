<?php

namespace App\Modules\RecordsMaintenance;

use App\Enums\OccupationalHealthPoliciesRecordsStep;
use App\Modules\StepChecklistCalculate;

class OccupationalHealthPoliciesRecords extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return OccupationalHealthPoliciesRecordsStep::class;
    }
}
