<?php

namespace App\Modules;

use App\Enums\Concerns\StepFlow;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;

/**
 * Avance de una actividad con tablero de pasos: registros completos (en el último
 * paso) ÷ registros. Cada actividad extiende esta clase en
 * App\Modules\{Modulo}\{Actividad} e indica su enum en steps().
 */
abstract class StepChecklistCalculate implements ActivityItem
{
    /**
     * @return class-string<StepFlow>
     */
    abstract protected function steps(): string;

    /**
     * Avance cuando la actividad aún no tiene registros.
     */
    protected function whenEmpty(): float
    {
        return 0;
    }

    public function calculate(Company $company, SisatActivity $activity)
    {
        // Solo registros del tablero (tienen 'status'), aunque sea null.
        $records = $activity->results()
            ->where('company_id', $company->id)
            ->get()
            ->filter(fn (SisatResult $record) => array_key_exists('status', $record->results ?? []));

        if ($records->isEmpty()) {
            return $this->whenEmpty();
        }

        $cases = $this->steps()::cases();
        $last = end($cases)->value;

        return $records->filter(fn (SisatResult $record) => $record->results['status'] === $last)->count() / $records->count();
    }
}
