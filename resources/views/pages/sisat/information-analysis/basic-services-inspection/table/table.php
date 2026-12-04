<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Livewire\Attributes\Computed;
use Livewire\Attributes\On;
use Livewire\Component;

/**
 * exposición similar (2.3.b, exposure_groups_identification).
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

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
};
