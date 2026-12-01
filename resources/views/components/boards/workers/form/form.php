<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Flux\Flux;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\Features\SupportFileUploads\TemporaryUploadedFile;
use Livewire\WithFileUploads;

/**
 * Modal para registrar o actualizar el estado de un trabajador. Si ya tenía
 * registro, el anterior pasa a results.history.
 */
new class extends Component
{
    use WithFileUploads;

    public Company $company;

    public SisatActivity $activity;

    public ?int $employeeId = null;

    /** true si el trabajador venía elegido desde la fila (no se puede cambiar). */
    public bool $fixedEmployee = false;

    public string $date = '';

    /** @var array<string, string|null> */
    public array $fields = [];

    public string $state = '';

    public ?string $notes = null;

    public ?TemporaryUploadedFile $document = null;

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'workers');
    }

    #[On('worker-board-open')]
    public function open(?int $employeeId = null): void
    {
        $this->resetValidation();
        $this->reset(['employeeId', 'fixedEmployee', 'fields', 'state', 'notes', 'document']);

        $this->employeeId = $employeeId;
        $this->fixedEmployee = $employeeId !== null;
        $this->date = now()->toDateString();

        // Precarga los datos actuales del trabajador, si los tiene.
        $current = $this->recordOf($employeeId)?->results;
        $this->fields = $current['fields'] ?? array_fill_keys(array_keys($this->config['fields']), null);
        $this->state = $current['state'] ?? '';
        $this->notes = $current['notes'] ?? null;

        Flux::modal('worker-board-form')->show();
    }

    protected function rules(): array
    {
        $rules = [
            'employeeId' => ['required', Rule::exists('employees', 'id')->where('company_id', $this->company->id)],
            'date' => ['required', 'date', 'before_or_equal:today'],
            'state' => ['required', Rule::in(array_keys($this->config['states']))],
            'notes' => ['nullable', 'string', 'max:2000'],
            'document' => ['nullable', 'file', 'mimetypes:application/pdf', 'max:2048'],
        ];

        foreach ($this->config['fields'] as $key => $field) {
            $rules["fields.{$key}"] = ($field['type'] ?? null) === 'date'
                ? ['nullable', 'date']
                : ['nullable', Rule::in($field['options'])];
        }

        return $rules;
    }

    protected function validationAttributes(): array
    {
        $attributes = ['employeeId' => 'trabajador', 'date' => 'fecha', 'state' => 'resultado', 'notes' => 'observaciones', 'document' => 'evidencia'];

        foreach ($this->config['fields'] as $key => $field) {
            $attributes["fields.{$key}"] = mb_strtolower($field['label']);
        }

        return $attributes;
    }

    public function submit(): void
    {
        $this->validate();

        $record = $this->recordOf($this->employeeId);
        $previous = $record?->results;

        $results = Board::stamp() + [
            'employee' => ['id' => $this->employeeId],
            'state' => $this->state,
            'date' => $this->date,
            'fields' => array_intersect_key($this->fields, $this->config['fields']),
            'notes' => $this->notes,
            'document' => Board::storeDocument($this->document, $this->activity, $this->company, "employee-{$this->employeeId}"),
        ];

        // El registro anterior se conserva en el historial.
        $history = $previous['history'] ?? [];

        if ($previous) {
            unset($previous['history']);
            $history[] = $previous;
        }

        $results['history'] = $history;

        if ($record) {
            $record->update(['results' => $results]);
        } else {
            $this->activity->results()->create(['company_id' => $this->company->id, 'results' => $results]);
        }

        $this->dispatch('worker-board-updated');

        Flux::modal('worker-board-form')->close();
        Flux::toast(variant: 'success', text: 'Registro guardado.');
    }

    private function recordOf(?int $employeeId): ?SisatResult
    {
        if (! $employeeId) {
            return null;
        }

        return Board::records($this->activity, $this->company)
            ->first(fn (SisatResult $record) => ($record->results['employee']['id'] ?? null) === $employeeId);
    }
};
