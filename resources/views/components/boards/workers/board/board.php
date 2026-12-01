<?php

use App\Models\Company;
use App\Models\Employee;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Tablero genérico por trabajador (patrón «workers» de la maqueta).
 *
 * Un registro por trabajador:
 *   results = [
 *     'employee' => ['id' => …], 'state' => clave de config.states,
 *     'date' => Y-m-d, 'fields' => ['{campo}' => valor], 'notes' => …, 'document' => …|null,
 *     'at' => …, 'user_id' => …,
 *     'history' => [registros anteriores con la misma forma, sin history],
 *   ]
 * Con config.population la lista son solo los trabajadores registrados (ingresos,
 * retiros…); sin ella, toda la nómina. Cumple el primer estado de config.states.
 */
new class extends Component
{
    use WithPagination;

    public const PER_PAGE = 15;

    /** Filtro: 'all', 'none' (sin registro) o una clave de config.states. */
    public string $filter = 'all';

    public string $search = '';

    public Company $company;

    public SisatActivity $activity;

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'workers');
    }

    /**
     * Registros indexados por id del trabajador.
     *
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function records(): Collection
    {
        return Board::records($this->activity, $this->company)
            ->filter(fn (SisatResult $record) => isset($record->results['employee']['id']))
            ->keyBy(fn (SisatResult $record) => $record->results['employee']['id']);
    }

    /**
     * Trabajadores de la lista: la población registrada o toda la nómina.
     *
     * @return Collection<int, Employee>
     */
    #[Computed]
    public function employees(): Collection
    {
        return $this->company->employees()
            ->with(['position', 'workspace'])
            ->when($this->config['population'], fn ($query) => $query->whereIn('id', $this->records->keys()))
            ->orderBy('first_name')
            ->orderBy('last_name')
            ->get();
    }

    /**
     * Cuántos trabajadores hay en cada estado ('none' = sin registro).
     *
     * @return array<string, int>
     */
    #[Computed]
    public function counts(): array
    {
        $states = $this->employees->map(fn (Employee $employee) => $this->stateOf($employee) ?? 'none');

        return $states->countBy()->all();
    }

    #[Computed]
    public function rows(): LengthAwarePaginator
    {
        $search = mb_strtolower(trim($this->search));

        $rows = $this->employees
            ->filter(fn (Employee $employee) => match ($this->filter) {
                'all' => true,
                'none' => $this->stateOf($employee) === null,
                default => $this->stateOf($employee) === $this->filter,
            })
            ->filter(fn (Employee $employee) => $search === '' || str_contains(
                mb_strtolower($employee->display_name().' '.$employee->id_card.' '.$employee->position?->name),
                $search,
            ))
            ->values();

        $page = $this->getPage();

        return new LengthAwarePaginator($rows->forPage($page, self::PER_PAGE), $rows->count(), self::PER_PAGE, $page);
    }

    public function updatedFilter(): void
    {
        $this->resetPage();
    }

    public function updatedSearch(): void
    {
        $this->resetPage();
    }

    public function stateOf(Employee $employee): ?string
    {
        return $this->records->get($employee->id)?->results['state'];
    }

    public function recordOf(Employee $employee): ?SisatResult
    {
        return $this->records->get($employee->id);
    }

    public function open(?int $employeeId = null): void
    {
        $this->dispatch('worker-board-open', employeeId: $employeeId);
    }

    #[On('worker-board-updated')]
    public function reloadRows(): void
    {
        unset($this->records, $this->employees, $this->counts, $this->rows);
    }
};
