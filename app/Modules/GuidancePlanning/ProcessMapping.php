<?php

namespace App\Modules\GuidancePlanning;

use App\Models\Company;
use App\Models\SisatActivity;
use App\Modules\ActivityItem;

class ProcessMapping implements ActivityItem
{
    public function calculate(Company $company, SisatActivity $activity)
    {
        $totalResults = $activity
            ->results()
            ->where('company_id', $company->id)
            ->count();

        if ($totalResults === 0) {
            return 0;
        }

        $results = $activity
            ->results()
            ->where('company_id', $company->id)
            ->whereNotNull('results->process_map')
            ->count();

        return $results / $totalResults;
    }
}
