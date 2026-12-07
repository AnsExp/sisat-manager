<?php

namespace App\Modules;

use App\Models\Company;
use App\Models\SisatModule;
use Illuminate\Support\Collection;

class CompanyCompliance
{
    /**
     * Cumplimiento de la empresa (0-100): promedio del avance de todas
     * las actividades que le aplican.
     *
     * @param  Collection<int, SisatModule>|null  $modules  módulos ya cargados, para reutilizarlos entre empresas
     */
    public static function progress(Company $company, ?Collection $modules = null): float
    {
        $modules ??= SisatModule::all();

        $total = 0;
        $count = 0;

        foreach ($modules as $module) {
            foreach (ModuleChecker::activitiesForModule($company, $module) as $activity) {
                $total += ActivityCalculator::calculate($company, $activity);
                $count++;
            }
        }

        return $count === 0 ? 0 : ($total / $count) * 100;
    }
}
