<?php

namespace App\Modules\GuidancePlanning;

use App\Models\Company;
use App\Models\SisatActivity;
use App\Modules\ActivityItem;
use App\Support\GeneralDiagnosisQuery;

class MentalDiagnosis implements ActivityItem
{
    /**
     * Porcentaje de trabajadores considerados con diagnostico mental vigente.
     */
    public function calculate(Company $company, SisatActivity $activity)
    {
        $stats = (new GeneralDiagnosisQuery($company, $activity))->stats();

        if ($stats['considered'] === 0) {
            return 0;
        }

        return $stats['diagnosed'] / $stats['considered'];
    }
}
