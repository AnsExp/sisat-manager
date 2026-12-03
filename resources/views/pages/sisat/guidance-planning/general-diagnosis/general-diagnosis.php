<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Support\GeneralDiagnosisQuery;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    /** @var array{total: int, considered: int, diagnosed: int, undiagnosed: int, withdrawn: int, expiring: int} */
    public array $stats = [];

    public Company $company;

    public SisatModule $module;

    public SisatActivity $activity;

    public function mount(SisatModule $module, SisatActivity $activity, Company $company)
    {
        $this->module = $module;
        $this->company = $company;
        $this->activity = $activity;
        $this->calculateStats();
    }

    #[On('upload-document')]
    public function uploadDocument()
    {
        $this->calculateStats();
    }

    private function calculateStats()
    {
        $this->stats = (new GeneralDiagnosisQuery($this->company, $this->activity))->stats();
    }
};
