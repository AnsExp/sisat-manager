<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Support\Boards\Board;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * Tablero genérico de casos por etapas (patrón «cases» de la maqueta).
 *
 * Cada caso es un registro:
 *   results = [
 *     'type' => clave de config.types, 'employee' => ['id' => …] | null,
 *     'date' => Y-m-d, 'description' => …,
 *     'status' => etapa actual,
 *     'stages' => ['{etapa}' => ['at' => …, 'user_id' => …, 'date' => …, 'details' => …, 'document' => …|null]],
 *   ]
 * Configuración (config/sisat_boards.php): item, employee, types, stages.
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    #[Computed]
    public function config(): array
    {
        return Board::config($this->activity, 'cases');
    }

    /**
     * Casos que alcanzaron cada etapa, de forma acumulada.
     *
     * @return array<string, int>
     */
    #[Computed]
    public function totals(): array
    {
        $current = Board::records($this->activity, $this->company)->pluck('results.status');
        $totals = [];

        foreach (array_keys($this->config['stages']) as $stage) {
            $totals[$stage] = $current->filter(fn ($status) => Board::hasReached($this->config['stages'], $status, $stage))->count();
        }

        return $totals;
    }

    #[On('case-board-updated')]
    public function reloadTotals(): void
    {
        unset($this->totals);
    }
};
