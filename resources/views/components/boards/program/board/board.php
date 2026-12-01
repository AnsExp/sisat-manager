<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatResult;
use App\Support\Boards\Board;
use Flux\Flux;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Programa anual de actividades (patrón «program» de la maqueta): capacitaciones,
 * campañas, simulacros, tamizajes…
 *
 * Una actividad programada por registro:
 *   results = [
 *     'activity' => ['name' => …], 'year' => 2026, 'month' => 1..12, 'invited' => n,
 *     'execution' => null | ['date' => …, 'participants' => n, 'invited' => n, 'document' => …, 'at' => …, 'user_id' => …],
 *   ]
 * Avance: ejecutadas ÷ programadas hasta el mes en curso.
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    public int $year;

    public function mount(Company $company, SisatActivity $activity): void
    {
        $this->company = $company;
        $this->activity = $activity;
        $this->year = now()->year;
    }

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'program');
    }

    /**
     * @return Collection<int, SisatResult>
     */
    #[Computed]
    public function items(): Collection
    {
        return Board::records($this->activity, $this->company)
            ->filter(fn (SisatResult $record) => ($record->results['year'] ?? null) === $this->year)
            ->sortBy([fn ($a, $b) => $a->results['month'] <=> $b->results['month'], fn ($a, $b) => $a->id <=> $b->id])
            ->values();
    }

    /**
     * @return array{executed: int, due: int, participants: int, invited: int}
     */
    #[Computed]
    public function totals(): array
    {
        $executed = $this->items->filter(fn ($item) => $this->state($item) === 'done');

        return [
            'executed' => $executed->count(),
            'due' => $this->items->filter(fn ($item) => $this->state($item) !== 'planned')->count(),
            'participants' => $executed->sum('results.execution.participants'),
            'invited' => $executed->sum('results.execution.invited'),
        ];
    }

    /**
     * 'done' (ejecutada), 'late' (su mes ya llegó y no se ejecutó) o 'planned'.
     */
    public function state(SisatResult $item): string
    {
        if (! empty($item->results['execution'])) {
            return 'done';
        }

        $month = sprintf('%04d-%02d', $item->results['year'], $item->results['month']);

        return $month <= now()->format('Y-m') ? 'late' : 'planned';
    }

    public function previousYear(): void
    {
        $this->year--;
        $this->reloadItems();
    }

    public function nextYear(): void
    {
        $this->year++;
        $this->reloadItems();
    }

    public function execute(int $id): void
    {
        $this->dispatch('program-board-execute', id: $id);
    }

    public function remove(int $id): void
    {
        Board::find($this->activity, $this->company, $id)?->delete();

        $this->reloadItems();
        Flux::toast(text: 'Actividad eliminada del programa.');
    }

    #[On('program-board-updated')]
    public function reloadItems(): void
    {
        unset($this->items, $this->totals);
    }
};
