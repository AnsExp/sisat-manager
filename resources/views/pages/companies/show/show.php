<?php

use App\Models\Company;
use App\Models\SisatModule;
use App\Modules\CompanyCompliance;
use Illuminate\Support\Collection;
use Livewire\Component;

new class extends Component
{
    public Collection $modules;

    public Company $company;

    public float $progress = 0;

    public function mount(Company $company)
    {
        $this->company = $company;
        $this->modules = SisatModule::all();
        $this->init();
    }

    private function init()
    {
        $this->progress = CompanyCompliance::progress($this->company, $this->modules);
    }

    public function render()
    {
        return $this->view()->title($this->company->name);
    }
};
