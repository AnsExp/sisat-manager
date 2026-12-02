<?php

use App\Enums\RiskLevel;
use App\Enums\SafetyPlansStep;
use App\Models\CIIU;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Models\SisatResult;
use App\Models\User;
use App\Models\Workspace;
use App\Modules\ActivityCalculator;
use App\Modules\ModuleChecker;
use Livewire\Livewire;

/**
 * Actividades que usan el tablero de pasos genérico (items-step).
 * [módulo, actividad, texto que debe verse en la página]
 */
dataset('step board activities', [
    ['guidance_planning', 'process_mapping', 'Agregar proceso'],
    ['information_analysis', 'work_hazard_baseline', 'Peligros identificados'],
    ['information_analysis', 'ppe_efficiency_evaluation', 'Agregar EPP'],
    ['information_analysis', 'industrial_hygiene_evaluation', 'Agregar agente'],
    ['information_analysis', 'occupational_exams_matrix', 'Exámenes de ingreso'],
    ['information_analysis', 'exposure_groups_identification', 'Agregar GES'],
    ['information_analysis', 'exposure_agents_analysis', 'Vía de entrada'],
    ['preventive_actions', 'safety_plans', 'Agregar riesgo'],
    ['emergency_preparedness', 'emergency_contingency_plans', 'Rutas y señalética'],
    ['emergency_preparedness', 'brigade_recruitment_training', 'Agregar brigada'],
    ['occupational_diseases', 'similar_exposure_groups_diseases', 'Enfermedad OIT asociada'],
    ['records_maintenance', 'occupational_health_policies_records', 'Agregar documento'],
    ['records_maintenance', 'health_care_records', 'Agregar atención'],
    ['records_maintenance', 'occupational_exposure_records', 'Exposición detectada'],
    ['records_maintenance', 'compliance_evidence_records', 'Agregar requisito'],
    ['monitoring_evaluation', 'internal_audit_compliance', 'Literales verificados'],
]);

beforeEach(function () {
    ModuleChecker::flush();
    ActivityCalculator::flush();

    $ciiu = CIIU::forceCreate(['code' => 'C2511.01', 'description' => 'Fabricación de estructuras metálicas', 'level' => RiskLevel::HIGH]);
    $this->company = Company::forceCreate(['name' => 'Acme Corp', 'slug' => 'acme-corp', 'ruc' => '0991234567001', 'ciiu_id' => $ciiu->id]);
    Workspace::forceCreate(['name' => 'Planta principal', 'company_id' => $this->company->id]);

    $this->actingAs(User::factory()->create());
});

function stepBoardActivity(string $moduleSlug, string $activitySlug, array $rules = []): SisatActivity
{
    $module = SisatModule::firstOrCreate(['slug' => $moduleSlug], ['name' => Str::headline($moduleSlug)]);

    return SisatActivity::forceCreate([
        'sisat_module_id' => $module->id,
        'name' => Str::headline($activitySlug),
        'slug' => $activitySlug,
        'responsable' => 'security_monitor',
        'rules' => $rules,
    ]);
}

test('each step board activity page renders', function (string $moduleSlug, string $activitySlug, string $expected) {
    $activity = stepBoardActivity($moduleSlug, $activitySlug);

    $this->get(route('sisat.activity', [$this->company, $activity->module, $activity]))
        ->assertOk()
        ->assertSee($expected);
})->with('step board activities');

test('process mapping exports a PDF download', function () {
    $activity = stepBoardActivity('guidance_planning', 'process_mapping');

    Livewire::test('pages::sisat.guidance-planning.process-mapping', [
        'module' => $activity->module,
        'activity' => $activity,
        'company' => $this->company,
    ])
        ->call('export')
        ->assertFileDownloaded('mapeo-procesos.pdf', null, 'application/pdf');
});

test('GES entered in 2.3.b become the items of the GES based activities', function () {
    $groups = stepBoardActivity('information_analysis', 'exposure_groups_identification');
    $agents = stepBoardActivity('information_analysis', 'exposure_agents_analysis');

    Livewire::test('items-step.store', ['company' => $this->company, 'activity' => $groups])
        ->set('name', 'GES 1 – Ruido')
        ->call('save')
        ->assertHasNoErrors();

    $ges = SisatResult::sole();

    $page = Livewire::test('pages::sisat.information-analysis.exposure-agents-analysis', [
        'module' => $agents->module,
        'activity' => $agents,
        'company' => $this->company,
    ])->assertSee('GES 1 – Ruido');

    $record = $page->get('records')[$ges->id];

    expect($record->sisat_activity_id)->toBe($agents->id)
        ->and($record->results)->toBe(['ges' => ['id' => $ges->id], 'status' => null, 'stages' => []]);
});

test('internal audit lists the SISAT components that apply to the company', function () {
    $audit = stepBoardActivity('monitoring_evaluation', 'internal_audit_compliance', [
        ['workers_min' => 0, 'levels' => [RiskLevel::HIGH->value]],
    ]);
    SisatModule::forceCreate(['name' => '8. Cuidado de la Salud General', 'slug' => 'general_health_care']);

    Livewire::test('pages::sisat.monitoring-evaluation.internal-audit-compliance', [
        'module' => $audit->module,
        'activity' => $audit,
        'company' => $this->company,
    ])
        ->assertSee($audit->module->name)
        ->assertDontSee('8. Cuidado de la Salud General')
        ->assertSet('totals.items', 1);
});

test('the progress of a step board activity is complete records over records', function () {
    $plans = stepBoardActivity('preventive_actions', 'safety_plans');

    foreach (['Trabajo en altura', 'Espacios confinados'] as $name) {
        Livewire::test('items-step.store', ['company' => $this->company, 'activity' => $plans])->set('name', $name)->call('save');
    }

    $row = Livewire::test('items-step.table.row', [
        'record' => SisatResult::first(),
        'steps' => SafetyPlansStep::class,
    ]);

    foreach (SafetyPlansStep::cases() as $step) {
        $row->set("checks.{$step->value}", true);
    }

    expect(ActivityCalculator::calculate($this->company, $plans))->toBe(0.5);
});
