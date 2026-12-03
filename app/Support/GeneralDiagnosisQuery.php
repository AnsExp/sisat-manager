<?php

namespace App\Support;

use App\Enums\EvaluationType;
use App\Models\Company;
use App\Models\SisatActivity;
use Carbon\CarbonInterface;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Query\Builder as QueryBuilder;

/**
 * Reglas del diagnostico general de los trabajadores de una empresa, segun el
 * ultimo examen registrado de cada uno (results.employee.id / results.evaluation):
 *
 *   - Sin examenes: sin diagnosticar.
 *   - Ultimo examen con menos de un año: diagnosticado.
 *   - Ultimo examen con un año o mas: sin diagnosticar.
 *   - Ultimo examen de retiro (withdrawal): no se considera en ningun caso.
 */
final class GeneralDiagnosisQuery
{
    public function __construct(
        public readonly Company $company,
        public readonly SisatActivity $activity,
    ) {}

    /**
     * Fecha a partir de la cual un examen sigue vigente.
     */
    public static function validSince(): CarbonInterface
    {
        return now()->subYear();
    }

    /**
     * Trabajadores considerados (sin retirados), con las columnas del ultimo
     * examen disponibles como latest.employee_id, latest.type y latest.created_at.
     */
    public function employees(): Builder
    {
        return $this->company
            ->employees()
            ->getQuery()
            ->select('employees.*')
            ->leftJoinSub($this->latestResults(), 'latest', 'latest.employee_id', '=', 'employees.id')
            ->where(fn ($q) => $q
                ->whereNull('latest.type')
                ->orWhere('latest.type', '!=', EvaluationType::WITHDRAWAL->value));
    }

    public function diagnosed(): Builder
    {
        return $this->employees()->where('latest.created_at', '>', self::validSince());
    }

    public function undiagnosed(): Builder
    {
        return $this->employees()->where(fn ($q) => $q
            ->whereNull('latest.employee_id')
            ->orWhere('latest.created_at', '<=', self::validSince()));
    }

    /**
     * Todos los conteos en una sola consulta.
     *
     * @return array{total: int, considered: int, diagnosed: int, undiagnosed: int, withdrawn: int, expiring: int}
     */
    public function stats(int $expiringDays = 30): array
    {
        $validSince = self::validSince();
        $expiringBefore = $validSince->copy()->addDays($expiringDays);
        $withdrawal = EvaluationType::WITHDRAWAL->value;

        $row = $this->company
            ->employees()
            ->getQuery()
            ->leftJoinSub($this->latestResults(), 'latest', 'latest.employee_id', '=', 'employees.id')
            ->selectRaw('COUNT(*) AS total')
            ->selectRaw('COUNT(*) FILTER (WHERE latest.type = ?) AS withdrawn', [$withdrawal])
            ->selectRaw(
                'COUNT(*) FILTER (WHERE latest.type IS DISTINCT FROM ? AND latest.created_at > ?) AS diagnosed',
                [$withdrawal, $validSince]
            )
            ->selectRaw(
                'COUNT(*) FILTER (WHERE latest.type IS DISTINCT FROM ? AND latest.created_at > ? AND latest.created_at <= ?) AS expiring',
                [$withdrawal, $validSince, $expiringBefore]
            )
            ->first();

        $total = (int) $row->total;
        $withdrawn = (int) $row->withdrawn;
        $diagnosed = (int) $row->diagnosed;
        $considered = $total - $withdrawn;

        return [
            'total' => $total,
            'considered' => $considered,
            'diagnosed' => $diagnosed,
            'undiagnosed' => $considered - $diagnosed,
            'withdrawn' => $withdrawn,
            'expiring' => (int) $row->expiring,
        ];
    }

    /**
     * Ultimo resultado de la actividad por trabajador (PostgreSQL DISTINCT ON).
     */
    private function latestResults(): QueryBuilder
    {
        return $this->activity
            ->results()
            ->getQuery()
            ->getQuery()
            ->selectRaw("DISTINCT ON ((results->'employee'->>'id')::bigint)
                (results->'employee'->>'id')::bigint AS employee_id,
                results->'evaluation'->>'type' AS type,
                created_at")
            ->where('company_id', $this->company->id)
            ->whereRaw("results->'employee'->>'id' IS NOT NULL")
            ->orderByRaw("(results->'employee'->>'id')::bigint")
            ->orderByDesc('created_at')
            ->orderByDesc('id');
    }
}
