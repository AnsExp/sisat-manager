<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Support\StepChecklist;
use Flux\Flux;
use Livewire\Attributes\Locked;
use Livewire\Component;

/**
 * Botón + modal para agregar ítems a un tablero de pasos.
 *
 * Modo simple (sin slot): pide un nombre y crea aquí mismo el registro del ítem,
 * sin pasos marcados: results = ['item' => ['name' => …], 'status' => null, 'stages' => []].
 * No permite nombres repetidos. Emite `items-step-updated`.
 *
 * Modo extendido (con slot): los campos del slot pertenecen al componente padre
 * (en Livewire 4 el contenido de un slot se enlaza al padre), así que las reglas
 * y el guardado viven en el padre. El formulario llama al método del padre
 * indicado en `submit` (por defecto `store`), que debe validar, guardar y cerrar
 * el modal con Flux::modal($modal)->close().
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    #[Locked]
    public string $addText = '';

    #[Locked]
    public string $fieldLabel = '';

    #[Locked]
    public string $placeholder = '';

    #[Locked]
    public string $modal = '';

    #[Locked]
    public string $submit = 'store';

    public string $name = '';

    public function mount(
        Company $company,
        SisatActivity $activity,
        string $addText = 'Agregar ítem',
        string $fieldLabel = 'Nombre',
        string $placeholder = '',
        string $modal = 'items-step-store',
        string $submit = 'store',
    ) {
        $this->company = $company;
        $this->activity = $activity;
        $this->addText = $addText;
        $this->fieldLabel = $fieldLabel;
        $this->placeholder = $placeholder;
        $this->modal = $modal;
        $this->submit = $submit;
    }

    protected function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:120',
                function (string $attribute, string $value, Closure $fail) {
                    if ($this->alreadyListed($value)) {
                        $fail('Este ítem ya está en la lista.');
                    }
                },
            ],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['name' => mb_strtolower($this->fieldLabel)];
    }

    /**
     * Guardado del modo simple.
     */
    public function save(): void
    {
        $this->name = trim($this->name);
        $this->validate();

        $this->activity->results()->create([
            'company_id' => $this->company->id,
            'results' => [
                'item' => ['name' => $this->name],
                'status' => null,
                'stages' => [],
            ],
        ]);

        $this->reset('name');
        $this->dispatch('items-step-updated');

        Flux::modal($this->modal)->close();
        Flux::toast(variant: 'success', text: 'Ítem agregado a la lista.');
    }

    private function alreadyListed(string $name): bool
    {
        return StepChecklist::enteredItems($this->activity, $this->company)
            ->contains(fn ($record) => mb_strtolower($record->results['item']['name']) === mb_strtolower(trim($name)));
    }
};

/**
 * guidance-planning/process-mapping
 * information-analysis/work-hazard-baseline
 * information-analysis/ppe-efficiency-evaluation
 * information-analysis/industrial-hygiene-evaluation
 * information-analysis/occupational-exams-matrix
 * information-analysis/exposure-groups-identification
 * information-analysis/exposure-agents-analysis
 * preventive-actions/safety-plans
 * emergency-preparedness/emergency-contingency-plans
 * emergency-preparedness/brigade-recruitment-training
 * occupational-diseases/similar-exposure-groups-diseases
 * records-maintenance/occupational-health-policies-records
 * records-maintenance/health-care-records
 * records-maintenance/occupational-exposure-records
 * records-maintenance/compliance-evidence-records
 * monitoring-evaluation/internal-audit-compliance
 */
