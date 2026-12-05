<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

/**
 * exposición similar (2.3.b, exposure_groups_identification).
 */
new class extends Component
{
    use WithPagination;

    public Company $company;

    public SisatActivity $activity;

    public int $year;

    public array $months = [
        'ENE',
        'FEB',
        'MAR',
        'ABR',
        'MAY',
        'JUN',
        'JUL',
        'AGO',
        'SEP',
        'OCT',
        'NOV',
        'DIC',
    ];

    public function mount(Company $company, SisatActivity $activity): void
    {
        $this->company = $company;
        $this->activity = $activity;
        $this->year = now()->year;
    }

    #[Computed]
    public function data()
    {
        return $this->activity
            ->results()
            ->where('company_id', $this->company->id)
            ->paginate(10);
    }

    #[On('inspection-stored')]
    public function reload(): void
    {
        unset($this->data);
    }

    public function previousYear(): void
    {
        $this->year--;
        $this->resetPage();
    }

    public function nextYear(): void
    {
        $this->year++;
        $this->resetPage();
    }
};
