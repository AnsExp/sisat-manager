<?php

namespace App\Modules\MonitoringEvaluation;

use App\Enums\InternalAuditComplianceStep;
use App\Modules\StepChecklistCalculate;

class InternalAuditCompliance extends StepChecklistCalculate
{
    protected function steps(): string
    {
        return InternalAuditComplianceStep::class;
    }
}
