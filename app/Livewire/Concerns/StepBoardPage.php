<?php

namespace App\Livewire\Concerns;

use App\Enums\Concerns\StepFlow;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Models\SisatResult;
use App\Support\StepChecklist;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;

/**
 * Página de una actividad con tablero de pasos (items-step).
 *
 * La página solo define steps(). Por defecto los ítems son los que el usuario
 * ingresa en el mismo módulo; para ítems de otro módulo (puestos, áreas, GES…)
 * sobrescribe records() con StepChecklist::recordsFor() y #[Computed].
 */
trait StepBoardPage
{
    public Company $company;

    public SisatModule $module;

    public SisatActivity $activity;

    /**
     * @return class-string<StepFlow>
     */
    abstract public function steps(): string;

    public function mount(SisatModule $module, SisatActivity $activity, Company $company): void
    {
        $this->module = $module;
        $this->company = $company;
        $this->activity = $activity;
    }

    /**
     * Un registro por ítem.
     *
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function records(): Collection
    {
        return StepChecklist::enteredItems($this->activity, $this->company);
    }

    /**
     * @return array{items: int, steps: array<string, int>}
     */
    #[Computed]
    public function totals(): array
    {
        return StepChecklist::totals($this->steps(), $this->records);
    }

    #[On('items-step-updated')]
    public function reloadSteps(): void
    {
        unset($this->records, $this->totals);
    }
}
