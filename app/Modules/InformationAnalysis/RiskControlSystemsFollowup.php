<?php

namespace App\Modules\InformationAnalysis;

use App\Enums\VerificationState;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Modules\ActivityItem;
use App\Support\ControlSystemSchedule;

/**
 * Avance del seguimiento de sistemas de control (literal 2.1.c): verificaciones
 * ejecutadas ÷ verificaciones programadas del año hasta el mes en curso (incluido).
 * Las programadas a futuro no cuentan; el resultado (conforme o no) y el atraso
 * no importan, solo si se ejecutó.
 */
class RiskControlSystemsFollowup implements ActivityItem
{
    public function calculate(Company $company, SisatActivity $activity)
    {
        $executed = 0;
        $scheduled = 0;

        $systems = $activity->results()
            ->where('company_id', $company->id)
            ->get()
            ->filter(fn (SisatResult $result) => isset($result->results['system']['name']))
            ->map(fn (SisatResult $result) => new ControlSystemSchedule($result));

        foreach ($systems as $system) {
            foreach (ControlSystemSchedule::monthsOf(now()->year) as $month) {
                $state = $system->state($month);

                // DONE, LATE y DUE: programadas en un mes que ya llegó.
                if ($state->isOpenable()) {
                    $scheduled++;
                    $executed += $state === VerificationState::DONE ? 1 : 0;
                }
            }
        }

        return $scheduled === 0 ? 0.0 : $executed / $scheduled;
    }
}
