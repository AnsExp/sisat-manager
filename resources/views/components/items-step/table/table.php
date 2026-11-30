<?php

use App\Enums\Concerns\StepFlow;
use App\Models\Company;
use App\Models\SisatActivity;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    /**
     * Summary of steps
     *
     * @var array<StepFlow>
     */
    public $steps = [];

    public function mount(Company $company, SisatActivity $activity, array $steps)
    {
        $this->company = $company;
        $this->activity = $activity;
        $this->steps = $steps;
    }

    #[Computed]
    public function data()
    {
        $this->activity
            ->results()
            ->where('company_id', $this->company->id)
            ->paginate(10);
    }
};
