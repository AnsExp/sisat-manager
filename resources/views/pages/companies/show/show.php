<?php

use App\Models\Company;
use App\Models\SisatModule;
use App\Modules\CompanyCompliance;
use Illuminate\Support\Collection;
use Livewire\Attributes\On;
use Livewire\Component;

new class extends Component
{
    public Collection $modules;

    public Company $company;

    public float $progress = 0;

    /** Incremented on reload so child components get a new key and remount with fresh data */
    public int $version = 0;

    public function mount()
    {
        $this->init();
    }

    private function init()
    {
        $this->modules = SisatModule::all();
        $this->progress = CompanyCompliance::progress($this->company, $this->modules);
    }

    #[On('reload-data')]
    public function reloadData()
    {
        $this->company->refresh();
        $this->init();
        $this->version++;
    }

    public function render()
    {
        return $this->view()->title($this->company->name);
    }
};
