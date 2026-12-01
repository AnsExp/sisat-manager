<?php

namespace App\Support\Boards;

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\ControlSystemSchedule;
use Illuminate\Support\Collection;

/**
 * Avance (0 a 1) de una actividad con tablero genérico, según su patrón.
 * Lo usa ActivityCalculator para el dashboard de cumplimiento de la empresa.
 */
final class BoardProgress
{
    public static function calculate(Company $company, SisatActivity $activity): float
    {
        $config = Board::config($activity);
        $records = Board::records($activity, $company);

        [$done, $total] = match ($config['pattern']) {
            'cases' => self::cases($config, $records),
            'workers' => self::workers($config, $records, $company),
            'program' => self::program($records),
            'report' => self::report($records),
            'document' => self::document($config, $records),
            'schedule' => self::schedule($records),
            'controls' => self::controls($records),
        };

        return $total > 0 ? min(1, $done / $total) : 0.0;
    }

    /**
     * Casos en la última etapa ÷ casos.
     *
     * @return array{int, int}
     */
    private static function cases(array $config, Collection $records): array
    {
        $last = array_key_last($config['stages']);

        return [$records->where('results.status', $last)->count(), $records->count()];
    }

    /**
     * Trabajadores en el primer estado (el que cumple) ÷ población. Si la
     * actividad no tiene población propia, la población es toda la nómina.
     *
     * @return array{int, int}
     */
    private static function workers(array $config, Collection $records, Company $company): array
    {
        $ok = array_key_first($config['states']);
        $done = $records->where('results.state', $ok)->count();

        return [$done, $config['population'] ? $records->count() : $company->employees()->count()];
    }

    /**
     * Actividades ejecutadas ÷ actividades programadas hasta el mes en curso del año.
     *
     * @return array{int, int}
     */
    private static function program(Collection $records): array
    {
        $due = $records->filter(fn (SisatResult $record) => ($record->results['year'] ?? null) === now()->year
            && ($record->results['month'] ?? 13) <= now()->month);

        return [$due->filter(fn (SisatResult $record) => ! empty($record->results['execution']))->count(), $due->count()];
    }

    /**
     * Informes emitidos ÷ informes.
     *
     * @return array{int, int}
     */
    private static function report(Collection $records): array
    {
        return [$records->filter(fn (SisatResult $record) => ! empty($record->results['issued']))->count(), $records->count()];
    }

    /**
     * Contenidos mínimos marcados ÷ contenidos mínimos.
     *
     * @return array{int, int}
     */
    private static function document(array $config, Collection $records): array
    {
        $checks = $records->first()?->results['checks'] ?? [];

        return [count(array_intersect_key($checks, $config['checklist'])), count($config['checklist'])];
    }

    /**
     * Verificaciones ejecutadas ÷ exigibles a la fecha en el año en curso.
     *
     * @return array{int, int}
     */
    private static function schedule(Collection $records): array
    {
        $executed = 0;
        $due = 0;

        foreach ($records->filter(fn (SisatResult $record) => isset($record->results['system'])) as $record) {
            $compliance = (new ControlSystemSchedule($record))->compliance(now()->year);
            $executed += $compliance['executed'];
            $due += $compliance['due'];
        }

        return [$executed, $due];
    }

    /**
     * Medidas implementadas ÷ medidas.
     *
     * @return array{int, int}
     */
    private static function controls(Collection $records): array
    {
        return [$records->where('results.state', 'implemented')->count(), $records->count()];
    }
}
