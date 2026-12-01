<?php

use App\Enums\RiskLevel;
use App\Models\CIIU;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Models\SisatResult;

/**
 * El mapeo de procesos (1.a) pasó a ser un tablero de pasos; la carga del mapa
 * ya no tiene componente propio. Estas pruebas cubren la migración de los
 * procesos guardados con el formato anterior.
 */
beforeEach(function () {
    $ciiu = CIIU::forceCreate(['code' => 'C2511.01', 'description' => 'Fabricación de estructuras metálicas', 'level' => RiskLevel::HIGH]);
    $this->company = Company::forceCreate(['name' => 'Acme Corp', 'slug' => 'acme-corp', 'ruc' => '0991234567001', 'ciiu_id' => $ciiu->id]);
    $module = SisatModule::forceCreate(['name' => '1. Orientación y Planificación', 'slug' => 'guidance_planning']);

    $this->activity = SisatActivity::forceCreate([
        'sisat_module_id' => $module->id,
        'name' => 'Mapeo de procesos',
        'slug' => 'process_mapping',
        'responsable' => 'security_monitor',
        'rules' => [],
    ]);

    $this->migration = require database_path('migrations/2026_12_01_000000_move_process_mapping_results_to_step_checklist.php');
});

function legacyProcess(string $name, ?string $path): SisatResult
{
    return test()->activity->results()->create([
        'company_id' => test()->company->id,
        'results' => ['map' => ['path' => $path, 'sha256' => $path ? str_repeat('a', 64) : null], 'name' => $name],
    ]);
}

test('legacy processes move to the step checklist format keeping their map', function () {
    $withMap = legacyProcess('Soldadura', 'guidance_planning/process_mapping/mapa.pdf');
    $withoutMap = legacyProcess('Bodega', null);

    $this->migration->up();

    expect($withMap->fresh()->results)
        ->toMatchArray([
            'item' => ['name' => 'Soldadura'],
            'status' => 'map',
            'map' => ['path' => 'guidance_planning/process_mapping/mapa.pdf', 'sha256' => str_repeat('a', 64)],
        ])
        ->and($withMap->fresh()->stageAt('map'))->not->toBeNull()
        ->and($withoutMap->fresh()->results)->toMatchArray([
            'item' => ['name' => 'Bodega'],
            'status' => null,
            'stages' => [],
        ]);
});

test('the migration can be rolled back to the previous format', function () {
    $process = legacyProcess('Soldadura', 'guidance_planning/process_mapping/mapa.pdf');

    $this->migration->up();
    $this->migration->down();

    expect($process->fresh()->results)->toBe([
        'name' => 'Soldadura',
        'map' => ['path' => 'guidance_planning/process_mapping/mapa.pdf', 'sha256' => str_repeat('a', 64)],
    ]);
});
