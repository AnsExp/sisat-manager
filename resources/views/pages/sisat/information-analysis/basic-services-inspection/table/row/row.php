<?php

use App\Models\SisatResult;
use Flux\Flux;
use Illuminate\Support\Facades\Date;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Fila del cronograma de inspecciones (2.1.e): un elemento y sus 12 meses del año
 * en curso. Cada mes que ya llegó se marca o desmarca con un clic; los meses
 * futuros quedan bloqueados.
 */
new class extends Component
{
    public SisatResult $result;

    public int $year;

    public function mount(SisatResult $result, ?int $year = null): void
    {
        $this->result = $result;
        $this->year = $year ?? now()->year;
    }

    /**
     * @return list<array{month: string, label: string, evaluated: bool, future: bool}>
     */
    #[Computed]
    public function months(): array
    {
        $current = now()->format('Y-m');
        $start = $this->result->results['item']['start']
            ?? $this->result->created_at?->format('Y-m')
            ?? now()->format('Y-m');
        $labels = ['ENE', 'FEB', 'MAR', 'ABR', 'MAY', 'JUN', 'JUL', 'AGO', 'SEP', 'OCT', 'NOV', 'DIC'];

        return array_map(function (string $label, int $i) use ($current, $start) {
            $month = sprintf('%04d-%02d', $this->year, $i + 1);

            return [
                'month' => $month,
                'label' => $label,
                'evaluated' => $this->monthEvaluated($month),
                'future' => $this->year > now()->year || $month > $current,
                'before_start' => $month < $start,
            ];
        }, $labels, array_keys($labels));
    }

    public function toggle(string $month): void
    {
        $start = $this->result->results['item']['start']
            ?? $this->result->created_at?->format('Y-m')
            ?? now()->format('Y-m');

        // Solo meses del año en curso que ya llegaron y pertenecen al seguimiento.
        if (! preg_match('/^\d{4}-\d{2}$/', $month)
            || $month < $start
            || $month > now()->format('Y-m')
            || ! str_starts_with($month, (string) $this->year)) {
            return;
        }

        // Otra pestaña pudo cambiar el registro mientras tanto.
        $this->result->refresh();
        $results = $this->result->results;
        $schedule = $results['schedule'] ?? [];

        if ($this->monthEvaluated($month)) {
            $schedule = array_filter($schedule, fn (array $entry) => ! str($entry['timestamp'])->startsWith($month));
        } else {
            $schedule[] = [
                'timestamp' => min(now(), Date::parse("{$month}-01")->endOfMonth())->toDateTimeString(),
            ];
        }

        $results['schedule'] = array_values($schedule);
        $this->result->update(['results' => $results]);

        unset($this->months);
    }

    private function monthEvaluated(string $month): bool
    {
        foreach ($this->result->results['schedule'] ?? [] as $entry) {
            if (str($entry['timestamp'])->startsWith($month)) {
                return true;
            }
        }

        return false;
    }

    public function delete()
    {
        $this->result->delete();
        $this->dispatch('inspection-stored');
        Flux::toast("Se ha eliminado el elemento {$this->result->results['item']['name']}");
    }
};
