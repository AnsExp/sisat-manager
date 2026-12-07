<?php

use App\Models\Company;
use Livewire\Component;

new class extends Component
{
    public Company $company;

    public float $progress = 0;
};
