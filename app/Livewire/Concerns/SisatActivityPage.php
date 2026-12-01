<?php

namespace App\Livewire\Concerns;

use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;

/**
 * Página de una actividad SISAT: recibe la empresa, el módulo y la actividad
 * que resuelve la ruta sisat/{company}/{module}/{activity}.
 */
trait SisatActivityPage
{
    public Company $company;

    public SisatModule $module;

    public SisatActivity $activity;

    public function mount(SisatModule $module, SisatActivity $activity, Company $company): void
    {
        $this->module = $module;
        $this->company = $company;
        $this->activity = $activity;
    }
}
