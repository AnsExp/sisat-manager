<?php

use App\Models\Company;
use App\Models\SisatModule;
use App\Modules\ActivityCalculator;
use App\Modules\ModuleChecker;
use Illuminate\Support\Collection;
use Livewire\Component;

new class extends Component
{
    public Company $company;

    public SisatModule $module;

    public Collection $activities;

    /** @var array<int, float> Progress (0-100) per activity id */
    public array $progress = [];

    public function mount(Company $company, SisatModule $module)
    {
        $this->company = $company;
        $this->module = $module;
        $this->init();
    }

    private function init()
    {
        $this->activities = ModuleChecker::activitiesForModule($this->company, $this->module);

        foreach ($this->activities as $activity) {
            $this->progress[$activity->id] = ActivityCalculator::calculate($this->company, $activity) * 100;
        }
    }

    public function moduleProgress(): float
    {
        return $this->progress ? array_sum($this->progress) / count($this->progress) : 0;
    }

    public function completedCount(): int
    {
        return count(array_filter($this->progress, fn (float $value) => $value >= 100));
    }
};
