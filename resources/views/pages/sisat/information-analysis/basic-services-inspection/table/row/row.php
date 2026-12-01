<?php

use App\Models\SisatResult;
use Livewire\Component;

/**
 * exposición similar (2.3.b, exposure_groups_identification).
 */
new class extends Component
{
    public SisatResult $result;

    public array $months = [];

    public function mount()
    {

        $currentYear = now()->year;

        for ($i = 0; $i < 12; $i++) {
            $month = "{$currentYear}-".str_pad($i + 1, 2, '0', STR_PAD_LEFT);
            $this->months[] = [
                'month' => $month,
                'evaluated' => $this->monthEvaluated($month),
            ];
        }

    }

    private function monthEvaluated(string $month)
    {
        foreach ($this->result->results['schedule'] as $schedule) {
            if (str($schedule['timestamp'])->startsWith($month)) {
                return true;
            }
        }

        return false;
    }
};
