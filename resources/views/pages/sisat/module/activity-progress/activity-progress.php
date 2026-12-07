<?php

use App\Models\Company;
use App\Models\SisatActivity;
use App\Modules\ActivityCalculator;
use Livewire\Attributes\Computed;
use Livewire\Component;

/**
 * Avance (0-100) de una actividad para una empresa.
 * La vista se refresca sola cuando otro componente de la página guarda cambios.
 */
new class extends Component
{
    public Company $company;

    public SisatActivity $activity;

    #[Computed]
    public function progress(): float
    {
        return ActivityCalculator::calculate($this->company, $this->activity) * 100;
    }
};
