<?php

use App\Enums\OccupationalExamsMatrixStep;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use Flux\Flux;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\On;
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

    public function mount()
    {
        $this->workspaces = $this->company->workspaces()->orderBy('name')->get();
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

        $this->reset('data');
        Flux::modal('add-workspace')->close();
    }

    #[On('items-step-checked')]
    public function updateStep(int $itemId, string $step): void
    {
        $step = OccupationalExamsMatrixStep::tryFrom($step);

        if ($step === null) {
            throw ValidationException::withMessages([
                'step' => 'El paso seleccionado no es válido.',
            ]);
        }

        if (! $this->company->workspaces()->whereKey($itemId)->exists()) {
            throw ValidationException::withMessages([
                'itemId' => 'El puesto seleccionado no pertenece a esta empresa.',
            ]);
        }

        $result = $this->activity
            ->results()
            ->where('company_id', $this->company->id)
            ->where('results->workspace->id', $itemId)
            ->first();

        $results = $result?->results ?? [
            'workspace' => ['id' => $itemId],
            'status' => null,
            'stages' => [],
        ];

        if (isset($results['stages'][$step->value])) {
            return;
        }

        $currentStatus = $results['status'] ?? null;
        $currentStep = is_string($currentStatus)
            ? OccupationalExamsMatrixStep::tryFrom($currentStatus)
            : null;

        if ($currentStatus !== null && $currentStep === null) {
            throw new LogicException('El resultado tiene un paso guardado no válido.');
        }

        $expectedStep = $currentStep?->next() ?? OccupationalExamsMatrixStep::PRE_EMPLOYMENT_EXAMINATIONS;

        if ($step !== $expectedStep) {
            throw ValidationException::withMessages([
                'step' => 'Los pasos deben completarse en orden.',
            ]);
        }

        $results['workspace']['id'] = $itemId;
        $results['stages'] ??= [];
        $results['stages'][$step->value] = [
            'at' => now()->toIso8601String(),
            'user_id' => auth()->id(),
        ];
        $results['status'] = $step->value;

        if ($result === null) {
            $result = $this->activity->results()->make([
                'company_id' => $this->company->id,
                'results' => $results,
            ]);
        } else {
            $result->results = $results;
        }

        $result->save();
    }
};
