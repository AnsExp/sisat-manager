<?php

namespace App\Support;

use App\Enums\Concerns\StepFlow;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Lista de pasos de un ítem, guardada en su único registro de sisat_results:
 *
 *   results = [
 *     '{sujeto}' => ['id' => …] | ['name' => …],   // puesto, área, ítem ingresado…
 *     'status'   => último paso marcado | null,
 *     'stages'   => ['{paso}' => ['at' => ISO8601, 'user_id' => …], …],
 *   ]
 *
 * Los pasos se marcan en orden y se desmarcan desde el último, así el registro
 * nunca tiene un paso sin los anteriores. Un ítem está completo cuando su
 * status es el último paso: % de cumplimiento = completos ÷ registros.
 */
final class StepChecklist
{
    /**
     * @param  class-string<StepFlow>  $steps
     */
    public function __construct(
        public readonly SisatResult $record,
        public readonly string $steps,
    ) {
        self::assertSteps($steps);
    }

    /**
     * Último paso marcado, o null si no tiene ninguno.
     */
    public function current(): ?StepFlow
    {
        return $this->steps::tryFrom($this->record->results['status'] ?? '');
    }

    public function isChecked(StepFlow $step): bool
    {
        return $this->current()?->hasReached($step) ?? false;
    }

    public function isComplete(): bool
    {
        return $this->current()?->isLast() ?? false;
    }

    /**
     * Un paso se puede cambiar si el anterior está marcado y el siguiente no.
     */
    public function canToggle(StepFlow $step): bool
    {
        $previous = $step->previous();
        $next = $step->next();

        return ($previous === null || $this->isChecked($previous))
            && ($next === null || ! $this->isChecked($next));
    }

    public function reachedAt(StepFlow $step): ?CarbonInterface
    {
        return $this->record->stageAt($step->value);
    }

    /**
     * Marca o desmarca un paso y guarda el registro.
     *
     * @return bool false si el paso no se puede cambiar (fuera de orden).
     */
    public function toggle(StepFlow $step, bool $checked): bool
    {
        if (! $this->canToggle($step)) {
            return false;
        }

        if ($checked === $this->isChecked($step)) {
            return true;
        }

        $results = $this->record->results;

        if ($checked) {
            $results['stages'][$step->value] = ['at' => now()->toIso8601String(), 'user_id' => auth()->id()];
            $results['status'] = $step->value;
        } else {
            unset($results['stages'][$step->value]);
            $results['status'] = $step->previous()?->value;
        }

        $this->record->results = $results;
        $this->record->save();

        return true;
    }

    /**
     * Cuántos registros alcanzaron cada paso, de forma acumulada: un ítem completo
     * cuenta también en los pasos anteriores.
     *
     * @param  class-string<StepFlow>  $steps
     * @param  iterable<SisatResult>  $records
     * @return array{items: int, steps: array<string, int>}
     */
    public static function totals(string $steps, iterable $records): array
    {
        self::assertSteps($steps);

        $current = collect($records)->map(fn (SisatResult $record) => $steps::tryFrom($record->results['status'] ?? ''));
        $totals = ['items' => $current->count(), 'steps' => []];

        foreach ($steps::cases() as $step) {
            $totals['steps'][$step->value] = $current->filter(fn (?StepFlow $reached) => $reached?->hasReached($step))->count();
        }

        return $totals;
    }

    /**
     * Registros de ítems que ya existen en otro módulo (puestos, áreas, empleados…),
     * uno por ítem. Crea el registro de los ítems que aún no lo tienen, para que
     * todos cuenten en el total aunque no tengan pasos marcados.
     *
     * @param  string  $subject  Clave del ítem dentro de results ('position', 'workspace'…).
     * @param  iterable<int>  $ids
     * @return Collection<int, SisatResult> Registros indexados por id del ítem.
     */
    public static function recordsFor(SisatActivity $activity, Company $company, string $subject, iterable $ids): Collection
    {
        $ids = collect($ids)->map(fn ($id) => (int) $id)->unique();

        // Se filtra en PHP: comparar el id del JSON en SQL difiere entre PostgreSQL y SQLite.
        $existing = $activity->results()
            ->where('company_id', $company->id)
            ->get()
            ->filter(fn (SisatResult $record) => isset($record->results[$subject]['id']))
            ->keyBy(fn (SisatResult $record) => (int) $record->results[$subject]['id']);

        return $ids->mapWithKeys(fn (int $id) => [
            $id => $existing->get($id) ?? $activity->results()->create([
                'company_id' => $company->id,
                'results' => [$subject => ['id' => $id], 'status' => null, 'stages' => []],
            ]),
        ]);
    }

    /**
     * Registros de ítems ingresados por el usuario en el mismo módulo
     * (results.item.name), ordenados por nombre.
     *
     * @return Collection<int, SisatResult>
     */
    public static function enteredItems(SisatActivity $activity, Company $company): Collection
    {
        return $activity->results()
            ->where('company_id', $company->id)
            ->get()
            ->filter(fn (SisatResult $record) => isset($record->results['item']['name']))
            ->sortBy(fn (SisatResult $record) => mb_strtolower($record->results['item']['name']))
            ->values();
    }

    /**
     * Ítems ingresados en otra actividad (por slug), para usarlos como ítems dados.
     * Ejemplo: los GES de 'exposure_groups_identification' en el análisis de agentes.
     *
     * @return Collection<int, SisatResult>
     */
    public static function enteredItemsOf(string $activitySlug, Company $company): Collection
    {
        $activity = SisatActivity::firstWhere('slug', $activitySlug);

        return $activity ? self::enteredItems($activity, $company) : collect();
    }

    /**
     * @param  class-string  $steps
     */
    public static function assertSteps(string $steps): void
    {
        if (! is_subclass_of($steps, StepFlow::class)) {
            throw new InvalidArgumentException("{$steps} debe ser un enum que implemente StepFlow.");
        }
    }
}
