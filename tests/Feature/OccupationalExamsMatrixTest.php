<?php

use App\Enums\OccupationalExamsMatrixStep;
use App\Enums\RiskLevel;
use App\Models\CIIU;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Models\SisatResult;
use App\Models\User;
use App\Models\Workspace;
use Livewire\Livewire;

const OCCUPATIONAL_EXAMS_MATRIX = 'pages::sisat.information-analysis.occupational-exams-matrix';

beforeEach(function () {
    $ciiu = CIIU::forceCreate(['code' => 'C2511.01', 'description' => 'Fabricación de estructuras metálicas', 'level' => RiskLevel::HIGH]);

    $this->company = Company::forceCreate(['name' => 'Acme Corp', 'slug' => 'acme-corp', 'ruc' => '0991234567001', 'ciiu_id' => $ciiu->id]);
    $other = Company::forceCreate(['name' => 'Otra', 'slug' => 'otra', 'ruc' => '0991234567002', 'ciiu_id' => $ciiu->id]);

    $this->plant = Workspace::forceCreate(['name' => 'Planta', 'company_id' => $this->company->id]);
    $this->office = Workspace::forceCreate(['name' => 'Oficina', 'company_id' => $this->company->id]);
    Workspace::forceCreate(['name' => 'Bodega ajena', 'company_id' => $other->id]);

    $this->module = SisatModule::forceCreate(['name' => 'Análisis y Recopilación de Información', 'slug' => 'information_analysis']);
    $this->activity = SisatActivity::forceCreate([
        'sisat_module_id' => $this->module->id,
        'name' => 'Matriz de exámenes ocupacionales',
        'slug' => 'occupational_exams_matrix',
        'responsable' => 'security_monitor',
        'rules' => [],
    ]);

    $this->actingAs(User::factory()->create());
});

function occupationalMatrixPage()
{
    return Livewire::test(OCCUPATIONAL_EXAMS_MATRIX, [
        'module' => test()->module,
        'activity' => test()->activity,
        'company' => test()->company,
    ]);
}

test('the page keeps one record per company workspace, without duplicates', function () {
    occupationalMatrixPage()
        ->assertSee('Planta')
        ->assertSee('Oficina')
        ->assertDontSee('Bodega ajena');

    occupationalMatrixPage();

    expect(SisatResult::count())->toBe(2)
        ->and(SisatResult::all()->pluck('results.workspace.id')->sort()->values()->all())
        ->toBe([$this->plant->id, $this->office->id]);
});

test('checked steps are saved in the workspace record and counted on the page', function () {
    $page = occupationalMatrixPage();
    $record = $page->get('records')[$this->plant->id];

    Livewire::test('items-step.table.row', [
        'record' => $record,
        'steps' => OccupationalExamsMatrixStep::class,
        'display' => 'Planta',
    ])
        ->set('checks.pre_employment_examinations', true)
        ->set('checks.periodic_examinations', true);

    expect($record->fresh()->results['status'])->toBe('periodic_examinations');

    $page->dispatch('items-step-updated')
        ->assertSet('totals', [
            'items' => 2,
            'steps' => [
                'pre_employment_examinations' => 1,
                'periodic_examinations' => 1,
                'exit_examinations' => 0,
                'definied_frecuency' => 0,
            ],
        ])
        ->assertSee('(50 %)', false);
});
