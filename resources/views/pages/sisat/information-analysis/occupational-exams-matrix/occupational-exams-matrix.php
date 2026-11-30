<?php

use App\Enums\OccupationalExamsMatrixStep;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use Flux\Flux;
use Illuminate\Support\Collection;
use Livewire\Component;

/**
 * Evaluación y control de la eficacia de los equipos de protección personal y
 * colectiva (literal 2.1.b). El usuario arma la lista de ítems de protección y
 * cada ítem avanza por: requerido en matriz → eficacia evaluada → entregado a
 * expuestos → vigente.
 */
new class extends Component
{
    public Company $company;

    public SisatModule $module;

    public SisatActivity $activity;

    public Collection $workspaces;

    public array $data = [];

    public array $steps = [];

    public function mount(SisatModule $module, SisatActivity $activity, Company $company)
    {
        $this->module = $module;
        $this->company = $company;
        $this->activity = $activity;

        $this->workspaces = $company->workspaces()->orderBy('name')->get();
        $this->steps = OccupationalExamsMatrixStep::cases();
    }

    public function rules()
    {
        return [
            'data.workspace' => ['required', 'exists:workspaces,id'],
        ];
    }

    /**
     * Lo llama el formulario de items-step.store ($parent.store).
     */
    public function store()
    {
        $this->validate();

        // TODO: guardar el puesto seleccionado ($this->data['workspace'])

        $this->reset('data');
        Flux::modal('add-workspace')->close();
    }
};
