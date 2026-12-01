<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Flux\Flux;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Plan de control de riesgos según la jerarquía de controles (patrón «controls»
 * de la maqueta).
 *
 * Una medida por registro:
 *   results = [
 *     'measure' => ['hazard' => …, 'level' => …, 'hierarchy' => …, 'measure' => …, 'owner' => …, 'due' => Y-m-d],
 *     'state' => 'planned' | 'in_progress' | 'implemented',
 *     'states' => ['{estado}' => ['at' => …, 'user_id' => …]],
 *   ]
 * Una medida no implementada con el plazo vencido se muestra como «Vencida».
 * Avance: implementadas ÷ medidas.
 */
new class extends Component
{
    public const LEVELS = [
        'moderate' => 'Moderado',
        'important' => 'Importante',
        'intolerable' => 'Intolerable',
    ];

    /** Jerarquía de controles, de la más eficaz a la menos eficaz. */
    public const HIERARCHY = [
        'elimination' => 'Eliminación',
        'substitution' => 'Sustitución',
        'engineering' => 'Ingeniería',
        'administrative' => 'Administrativo',
        'ppe' => 'EPP',
    ];

    public const STATES = [
        'planned' => 'Planificada',
        'in_progress' => 'En curso',
        'implemented' => 'Implementada',
    ];

    public Company $company;

    public SisatActivity $activity;

    /** @var array{hazard: string, level: string, hierarchy: string, measure: string, owner: string, due: string} */
    public array $form = [];

    public function mount(Company $company, SisatActivity $activity): void
    {
        $this->company = $company;
        $this->activity = $activity;
        $this->resetForm();
    }

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'controls');
    }

    /**
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function measures(): Collection
    {
        return Board::records($this->activity, $this->company)
            ->filter(fn (SisatResult $record) => isset($record->results['measure']))
            ->sortBy(fn (SisatResult $record) => array_search($record->results['measure']['hierarchy'], array_keys(self::HIERARCHY), true))
            ->values();
    }

    public function isOverdue(SisatResult $record): bool
    {
        return $record->results['state'] !== 'implemented' && $record->results['measure']['due'] < now()->toDateString();
    }

    public function store(): void
    {
        $this->validate([
            'form.hazard' => ['required', 'string', 'max:160'],
            'form.level' => ['required', Rule::in(array_keys(self::LEVELS))],
            'form.hierarchy' => ['required', Rule::in(array_keys(self::HIERARCHY))],
            'form.measure' => ['required', 'string', 'max:200'],
            'form.owner' => ['required', 'string', 'max:120'],
            'form.due' => ['required', 'date'],
        ], [], [
            'form.hazard' => 'peligro / riesgo', 'form.level' => 'nivel de riesgo', 'form.hierarchy' => 'jerarquía',
            'form.measure' => 'medida', 'form.owner' => 'responsable', 'form.due' => 'plazo',
        ]);

        $this->activity->results()->create([
            'company_id' => $this->company->id,
            'results' => [
                'measure' => $this->form,
                'state' => 'planned',
                'states' => ['planned' => Board::stamp()],
            ],
        ]);

        $this->resetForm();
        unset($this->measures);

        Flux::modal('controls-board-store')->close();
        Flux::toast(variant: 'success', text: 'Medida de control agregada.');
    }

    public function changeState(int $id, string $state): void
    {
        $record = Board::find($this->activity, $this->company, $id);

        if (! $record || ! isset(self::STATES[$state])) {
            return;
        }

        $results = $record->results;
        $results['state'] = $state;
        $results['states'][$state] = Board::stamp();
        $record->update(['results' => $results]);

        unset($this->measures);
    }

    public function remove(int $id): void
    {
        Board::find($this->activity, $this->company, $id)?->delete();
        unset($this->measures);
    }

    private function resetForm(): void
    {
        $this->resetValidation();
        $this->form = ['hazard' => '', 'level' => '', 'hierarchy' => '', 'measure' => '', 'owner' => '', 'due' => now()->endOfYear()->toDateString()];
    }
};
