<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Support\Boards\Board;
use App\Support\ControlSystemSchedule;
use Flux\Flux;
use Illuminate\Support\Collection;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Cronograma anual de verificaciones (patrón «schedule» de la maqueta): equipos
 * de emergencia, sistemas de control… Cada ítem tiene su frecuencia y en cada
 * mes que le toca se registra la verificación con su resultado.
 * Mismo formato de registro que 2.1.c (ver App\Support\ControlSystemSchedule).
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
        return Board::config($this->activity, 'schedule');
    }

    /**
     * @return Collection<int, ControlSystemSchedule>
     */
    #[Computed]
    public function items(): Collection
    {
        return Board::records($this->activity, $this->company)
            ->filter(fn ($result) => isset($result->results['system']['name']))
            ->sortBy(fn ($result) => mb_strtolower($result->results['system']['name']))
            ->map(fn ($result) => new ControlSystemSchedule($result))
            ->values();
    }

    /**
     * @return array{items: int, executed: int, due: int}
     */
    #[Computed]
    public function totals(): array
    {
        $executed = 0;
        $due = 0;

        foreach ($this->items as $item) {
            $compliance = $item->compliance($this->year);
            $executed += $compliance['executed'];
            $due += $compliance['due'];
        }

        return ['items' => $this->items->count(), 'executed' => $executed, 'due' => $due];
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

    public function remove(int $id): void
    {
        Board::find($this->activity, $this->company, $id)?->delete();

        $this->reloadItems();
        Flux::toast(text: 'Ítem eliminado del cronograma.');
    }

    #[On('schedule-board-updated')]
    public function reloadItems(): void
    {
        unset($this->items, $this->totals);
    }
};
