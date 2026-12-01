<?php

namespace App\Modules\RecordsMaintenance;

use App\Enums\ComplianceEvidenceRecordsStep;
use App\Modules\StepChecklistCalculate;

class ComplianceEvidenceRecords extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return ComplianceEvidenceRecordsStep::class;
    }
}
