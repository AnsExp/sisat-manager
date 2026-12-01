<?php

use App\Enums\InternalAuditComplianceStep;
use App\Livewire\Concerns\StepBoardPage;
use App\Models\SisatModule;
use App\Models\SisatResult;
use App\Modules\ModuleChecker;
use App\Support\StepChecklist;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Análisis del cumplimiento (auditoría interna) de la gestión de los SISAT por
 * categoría (literal 10.e). Tablero de pasos sobre los componentes SISAT que
 * aplican a la empresa según su categoría.
 */
new class extends Component
{
    use StepBoardPage;

    public function steps(): string
    {
        return InternalAuditComplianceStep::class;
    }

    #[Computed]
    public function components(): Collection
    {
        return SisatModule::with('activities')
            ->orderBy('id')
            ->get()
            ->filter(fn (SisatModule $module) => ModuleChecker::activitiesForModule($this->company, $module)->isNotEmpty())
            ->values();
    }

    /**
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function records(): Collection
    {
        return StepChecklist::recordsFor($this->activity, $this->company, 'module', $this->components->pluck('id'));
    }
};
