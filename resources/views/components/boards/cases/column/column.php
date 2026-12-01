<?php

use App\Models\Company;
use App\Models\Employee;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Carbon\CarbonInterface;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * Columna de una etapa del tablero de casos: 5 casos por página, los más
 * recientes arriba.
 */
new class extends Component
{
    use WithPagination;

    public const PER_PAGE = 5;

    public Company $company;

    public SisatActivity $activity;

    #[Locked]
    public string $stage;

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'cases');
    }

    #[Computed]
    public function cases()
    {
        return $this->activity
            ->results()
            ->where('company_id', $this->company->id)
            ->where('results->status', $this->stage)
            ->latest()
            ->latest('id')
            ->paginate(self::PER_PAGE, pageName: $this->pageName());
    }

    /**
     * @return Collection<int, Employee>
     */
    #[Computed]
    public function employees(): Collection
    {
        $ids = collect($this->cases->items())->pluck('results.employee.id')->filter()->unique();

        return Employee::whereIn('id', $ids)->get()->keyBy('id');
    }

    #[On('case-board-updated')]
    public function reloadCases(): void
    {
        unset($this->cases, $this->employees);

        // Si la página quedó vacía (el último caso pasó a otra etapa), vuelve a la última con casos.
        $last = max(1, $this->cases->lastPage());

        if ($this->getPage($this->pageName()) > $last) {
            $this->setPage($last, $this->pageName());
            unset($this->cases, $this->employees);
        }
    }

    public function advance(int $id): void
    {
        $this->dispatch('case-board-advance', id: $id);
    }

    public function employeeOf(SisatResult $case): ?Employee
    {
        return $this->employees->get($case->results['employee']['id'] ?? null);
    }

    public function reachedAt(SisatResult $case, string $stage): ?CarbonInterface
    {
        return $case->stageAt($stage);
    }

    private function pageName(): string
    {
        return "page-{$this->stage}";
    }
};
