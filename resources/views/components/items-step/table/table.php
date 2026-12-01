<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Livewire\Component;

new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    public string $label = '';
};
