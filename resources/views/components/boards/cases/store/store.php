<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Support\Boards\Board;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Modal para registrar un caso en el tablero de casos. El caso empieza en la
 * primera etapa de config.stages.
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    public string $type = '';

    public ?int $employeeId = null;

    public string $date = '';

    public string $description = '';

    public function mount(Company $company, SisatActivity $activity): void
    {
        $this->company = $company;
        $this->activity = $activity;
        $this->date = now()->toDateString();
    }

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'cases');
    }

    protected function rules(): array
    {
        return [
            'type' => ['required', Rule::in(array_keys($this->config['types']))],
            'employeeId' => $this->config['employee']
                ? ['required', Rule::exists('employees', 'id')->where('company_id', $this->company->id)]
                : ['nullable'],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['nullable', 'string', 'max:2000'],
        ];
    }

    protected function validationAttributes(): array
    {
        return ['type' => 'tipo', 'employeeId' => 'trabajador', 'date' => 'fecha', 'description' => 'descripción'];
    }

    public function submit(): void
    {
        $this->validate();

        $first = array_key_first($this->config['stages']);

        $this->activity->results()->create([
            'company_id' => $this->company->id,
            'results' => [
                'type' => $this->type,
                'employee' => $this->config['employee'] ? ['id' => $this->employeeId] : null,
                'date' => $this->date,
                'description' => $this->description,
                'status' => $first,
                'stages' => [$first => Board::stamp()],
            ],
        ]);

        $this->reset('type', 'employeeId', 'description');
        $this->date = now()->toDateString();
        $this->dispatch('case-board-updated');

        Flux::modal('case-board-store')->close();
        Flux::toast(variant: 'success', text: "Se registró: {$this->config['item']}.");
    }
};
