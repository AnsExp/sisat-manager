<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Livewire\Component;

/**
 * exposición similar (2.3.b, exposure_groups_identification).
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;
};
