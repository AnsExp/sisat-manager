<?php

use App\Models\Company;
use App\Modules\ActivityCalculator;
use App\Modules\ModuleChecker;
use Illuminate\Support\Collection;
use Livewire\Component;

new class extends Component
{
    public Company $company;

    public Collection $modules;

    public float $progress = 0;

    public string $formattedProgress = '0,00';

    public string $badgeColor = 'rose';

    public string $barColor = 'bg-rose-500';

    public string $statusLabel = 'Bajo';

    public float $clampedProgress = 0;

    public function mount(): void
    {
        $this->init();
    }

    private function init(): void
    {
        $progressAccumulated = 0;
        $countAccumulated = 0;

        foreach ($this->modules as $module) {
            foreach (ModuleChecker::activitiesForModule($this->company, $module) as $activity) {
                $progressAccumulated += ActivityCalculator::calculate($this->company, $activity);
                $countAccumulated++;
            }
        }

        if ($countAccumulated > 0) {
            $this->progress = ($progressAccumulated / $countAccumulated) * 100;
        }

        $this->formattedProgress = number_format($this->progress, 2, ',', '.');
        $this->clampedProgress = max(0, min(100, $this->progress));

        [$this->badgeColor, $this->barColor, $this->statusLabel] = match (true) {
            $this->clampedProgress >= 80 => ['emerald', 'bg-emerald-500', 'Óptimo'],
            $this->clampedProgress >= 50 => ['amber', 'bg-amber-500', 'En progreso'],
            default => ['rose', 'bg-rose-500', 'Bajo'],
        };
    }
};
