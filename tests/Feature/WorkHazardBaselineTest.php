<?php

use App\Enums\RiskLevel;
use App\Enums\WorkHazardBaselineStep;
use App\Models\CIIU;
use App\Models\Company;
use App\Models\Position;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Models\SisatResult;
use App\Models\User;
use App\Models\Workspace;
use Livewire\Livewire;

beforeEach(function () {
    $ciiu = CIIU::forceCreate(['code' => 'C2511.01', 'description' => 'Fabricación de estructuras metálicas', 'level' => RiskLevel::HIGH]);

    $this->company = Company::forceCreate([
        'name' => 'Acme Corp',
        'slug' => 'acme-corp',
        'ruc' => '0991234567001',
        'ciiu_id' => $ciiu->id,
    ]);

    $workspace = Workspace::forceCreate(['name' => 'Producción', 'company_id' => $this->company->id]);
    $this->welder = Position::forceCreate(['name' => 'Soldador', 'workspace_id' => $workspace->id]);
    $this->driver = Position::forceCreate(['name' => 'Chofer', 'workspace_id' => $workspace->id]);

    $module = SisatModule::forceCreate(['name' => '2. Análisis y Recopilación de Información', 'slug' => 'information_analysis']);

    $this->activity = SisatActivity::forceCreate([
        'sisat_module_id' => $module->id,
        'name' => 'Línea base de peligros y riesgos',
        'slug' => 'work_hazard_baseline',
        'responsable' => 'security_monitor',
        'rules' => [],
    ]);

    $this->actingAs(User::factory()->create());
});

const WORK_HAZARD_BASELINE = 'pages::sisat.information-analysis.work-hazard-baseline';

function baselinePage()
{
    return Livewire::test(WORK_HAZARD_BASELINE, [
        'module' => test()->activity->module,
        'activity' => test()->activity,
        'company' => test()->company,
    ]);
}

function positionRow(Position $position)
{
    return Livewire::test('items-step.table.row', [
        'record' => baselinePage()->get('records')[$position->id],
        'steps' => WorkHazardBaselineStep::class,
        'display' => $position->name,
    ]);
}

function baselineOf(Position $position): SisatResult
{
    return SisatResult::all()->first(fn ($record) => $record->results['position']['id'] === $position->id);
}

test('the page keeps one record per position', function () {
    baselinePage();
    baselinePage();

    expect(SisatResult::count())->toBe(2)
        ->and(baselineOf($this->welder)->results)->toBe(['position' => ['id' => $this->welder->id], 'status' => null, 'stages' => []]);
});

test('marking the steps in order keeps them in the position record with each timestamp', function () {
    $row = positionRow($this->welder);

    foreach (WorkHazardBaselineStep::cases() as $step) {
        $row->set("checks.{$step->value}", true)->assertDispatched('items-step-updated');
    }

    $baseline = baselineOf($this->welder);

    expect(SisatResult::count())->toBe(2)
        ->and($baseline->results['status'])->toBe('current')
        ->and($baseline->stageAt('identified'))->not->toBeNull()
        ->and($baseline->stageAt('current'))->not->toBeNull();
});

test('the page counts accumulated positions per step over all positions', function () {
    $welder = positionRow($this->welder);
    foreach (WorkHazardBaselineStep::cases() as $step) {
        $welder->set("checks.{$step->value}", true);
    }
    positionRow($this->driver)->set('checks.identified', true);

    baselinePage()
        ->assertSet('totals', [
            'items' => 2,
            'steps' => ['identified' => 2, 'evaluated' => 1, 'controls_defined' => 1, 'current' => 1],
        ])
        ->assertSee('Soldador')
        ->assertSee('Chofer');
});

test('the activity page renders the baseline table', function () {
    $this->get(route('sisat.activity', [$this->company, $this->activity->module, $this->activity]))
        ->assertOk()
        ->assertSee('Producción')
        ->assertSee('Soldador')
        ->assertSee('Con línea base vigente');
});
