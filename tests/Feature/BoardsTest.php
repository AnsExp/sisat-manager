<?php

use App\Enums\RiskLevel;
use App\Models\CIIU;
use App\Models\Company;
use App\Models\Employee;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Models\SisatResult;
use App\Models\User;
use App\Modules\ActivityCalculator;
use App\Modules\ModuleChecker;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

/*
 * Tableros genéricos (resources/views/components/boards/*) configurados en
 * config/sisat_boards.php.
 */

beforeEach(function () {
    Storage::fake('local');
    ModuleChecker::flush();
    ActivityCalculator::flush();
    $this->travelTo('2026-06-15 10:00:00');

    $ciiu = CIIU::forceCreate(['code' => 'C2511.01', 'description' => 'Fabricación de estructuras metálicas', 'level' => RiskLevel::HIGH]);
    $this->company = Company::forceCreate(['name' => 'Acme Corp', 'slug' => 'acme-corp', 'ruc' => '0991234567001', 'ciiu_id' => $ciiu->id]);
    $this->employee = Employee::forceCreate([
        'first_name' => 'Juan', 'last_name' => 'Pérez', 'id_card' => '1712345678',
        'birthday' => '1990-01-01', 'company_id' => $this->company->id,
    ]);

    $this->actingAs(User::factory()->create());
});

/**
 * Crea la actividad (y su módulo) con el slug de config/sisat_boards.php.
 */
function boardActivity(string $slug): SisatActivity
{
    $modules = [
        'information_analysis' => ['medical_psychological_evaluation', 'preemployment_medical_exam', 'periodic_medical_exam', 'reintegration_medical_exam', 'exit_medical_exam', 'vulnerable_groups_followup', 'epidemiological_surveillance_analysis', 'health_promotion_evaluation', 'specialized_epidemiological_monitoring', 'work_reintegration_program', 'epidemiological_findings_report'],
        'communication_training' => ['risk_communication_worker', 'health_safety_training'],
        'preventive_actions' => ['hierarchy_risk_controls'],
        'emergency_preparedness' => ['major_accident_risk_evaluation', 'emergency_action_plan', 'first_response_training', 'emergency_equipment_maintenance', 'drills_execution'],
        'occupational_diseases' => ['clinical_findings_analysis', 'non_occupational_factors_exclusion', 'occupational_disease_investigation'],
        'general_health_care' => ['immunization_program', 'public_health_programs', 'primary_health_care_program', 'workplace_mental_health_program'],
        'records_maintenance' => ['occupational_diseases_records', 'work_accidents_records', 'control_entities_records'],
        'monitoring_evaluation' => ['health_work_data_analysis', 'trends_indicators_analysis', 'new_health_services_needs'],
    ];

    $moduleSlug = collect($modules)->search(fn ($slugs) => in_array($slug, $slugs, true));
    $module = SisatModule::firstOrCreate(['slug' => $moduleSlug], ['name' => Str::headline($moduleSlug)]);

    return SisatActivity::forceCreate([
        'sisat_module_id' => $module->id,
        'name' => Str::headline($slug),
        'slug' => $slug,
        'responsable' => 'security_monitor',
        'rules' => [],
    ]);
}

function boardComponent(string $name, SisatActivity $activity)
{
    return Livewire::test("boards.{$name}", ['company' => test()->company, 'activity' => $activity]);
}

test('every configured activity page renders its board', function (string $slug) {
    $activity = boardActivity($slug);

    $this->get(route('sisat.activity', [$this->company, $activity->module, $activity]))->assertOk();

    expect(ActivityCalculator::calculate($this->company, $activity))->toBe(0.0);
})->with(array_keys(require __DIR__.'/../../config/sisat_boards.php'));

test('cases: a case is registered in the first stage and advances keeping each stage', function () {
    $activity = boardActivity('work_reintegration_program');

    boardComponent('cases.store', $activity)
        ->set('type', 'lesion_por_at')
        ->set('employeeId', $this->employee->id)
        ->set('date', '2026-06-10')
        ->set('description', 'Fractura de muñeca')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertDispatched('case-board-updated');

    $case = SisatResult::sole();
    expect($case->results['status'])->toBe('gestor_asignado');

    foreach (['en_rehabilitacion', 'reinsertado', 'seguimiento_6_meses'] as $stage) {
        boardComponent('cases.advance', $activity)
            ->call('open', $case->id)
            ->assertSet('to', $stage)
            ->set('details', "Etapa {$stage}")
            ->set('document', UploadedFile::fake()->create('acta.pdf', 10, 'application/pdf'))
            ->call('submit')
            ->assertHasNoErrors();
    }

    $case->refresh();

    expect($case->results['status'])->toBe('seguimiento_6_meses')
        ->and($case->stage('en_rehabilitacion')['details'])->toBe('Etapa en_rehabilitacion')
        ->and($case->stageAt('gestor_asignado'))->not->toBeNull()
        ->and(ActivityCalculator::calculate($this->company, $activity))->toBe(1.0);

    Storage::disk('local')->assertExists($case->stage('reinsertado')['document']['path']);

    boardComponent('cases.board', $activity)
        ->assertSet('totals', ['gestor_asignado' => 1, 'en_rehabilitacion' => 1, 'reinsertado' => 1, 'seguimiento_6_meses' => 1]);
});

test('cases: boards without worker do not ask for one', function () {
    $activity = boardActivity('control_entities_records');

    boardComponent('cases.store', $activity)
        ->set('type', 'iess')
        ->call('submit')
        ->assertHasNoErrors();

    expect(SisatResult::sole()->results['employee'])->toBeNull();
});

test('workers: a record per worker keeps the previous one in its history', function () {
    $activity = boardActivity('medical_psychological_evaluation');

    foreach (['por_vencer', 'certificado_vigente'] as $state) {
        boardComponent('workers.form', $activity)
            ->call('open', $this->employee->id)
            ->set('fields.aptitud', 'Apto')
            ->set('fields.vence', '2027-06-01')
            ->set('state', $state)
            ->call('submit')
            ->assertHasNoErrors()
            ->assertDispatched('worker-board-updated');
    }

    $record = SisatResult::sole();

    expect($record->results['state'])->toBe('certificado_vigente')
        ->and($record->results['fields'])->toBe(['aptitud' => 'Apto', 'vence' => '2027-06-01'])
        ->and($record->results['history'])->toHaveCount(1)
        ->and($record->results['history'][0]['state'])->toBe('por_vencer')
        ->and(ActivityCalculator::calculate($this->company, $activity))->toBe(1.0);

    boardComponent('workers.board', $activity)
        ->assertSee('Juan')
        ->assertSee('Certificado vigente')
        ->set('filter', 'por_vencer')
        ->assertDontSee('CI 171234');
});

test('workers: options outside the configuration are rejected', function () {
    boardComponent('workers.form', boardActivity('medical_psychological_evaluation'))
        ->call('open', $this->employee->id)
        ->set('fields.aptitud', 'Inventado')
        ->set('state', 'por_vencer')
        ->call('submit')
        ->assertHasErrors('fields.aptitud');
});

test('program: activities are scheduled, executed and counted up to the current month', function () {
    $activity = boardActivity('health_safety_training');

    foreach ([3, 9] as $month) {
        Livewire::test('boards.program.store', ['company' => $this->company, 'activity' => $activity, 'year' => 2026])
            ->set('name', "Capacitación {$month}")
            ->set('month', $month)
            ->set('invited', 20)
            ->call('submit')
            ->assertHasNoErrors();
    }

    $march = SisatResult::orderBy('id')->first();

    boardComponent('program.execution', $activity)
        ->call('open', $march->id)
        ->set('participants', 18)
        ->call('submit')
        ->assertHasNoErrors();

    expect($march->fresh()->results['execution']['participants'])->toBe(18)
        ->and(ActivityCalculator::calculate($this->company, $activity))->toBe(1.0);

    boardComponent('program.board', $activity)
        ->assertSet('totals', ['executed' => 1, 'due' => 1, 'participants' => 18, 'invited' => 20]);
});

test('report: a report is issued only with all its sections', function () {
    $activity = boardActivity('epidemiological_findings_report');
    $board = boardComponent('report.board', $activity)
        ->set('label', 'Informe 2026')
        ->call('addPeriod')
        ->assertHasNoErrors();

    $board->call('openIssue')->set('deliveredTo', 'Gerencia')->call('issue');
    expect(SisatResult::sole()->results['issued'])->toBeNull();

    foreach (array_keys(config('sisat_boards.epidemiological_findings_report.sections')) as $section) {
        $board->call('toggleSection', $section);
    }

    $board->call('openIssue')->set('deliveredTo', 'Gerencia')->call('issue')->assertHasNoErrors();

    expect(SisatResult::sole()->results['issued']['to'])->toBe('Gerencia')
        ->and(ActivityCalculator::calculate($this->company, $activity))->toBe(1.0);
});

test('document: it is approved only with every minimum content and versions are kept', function () {
    $activity = boardActivity('emergency_action_plan');
    $board = boardComponent('document.board', $activity);

    $board->call('advance');
    expect(SisatResult::sole()->results['stage'])->toBe('review');

    $board->call('advance');
    expect(SisatResult::sole()->results['stage'])->toBe('review');

    foreach (array_keys(config('sisat_boards.emergency_action_plan.checklist')) as $check) {
        $board->call('toggleCheck', $check);
    }

    $board->call('advance')->call('advance')
        ->set('name', 'Plan de acción')
        ->set('file', UploadedFile::fake()->create('plan.pdf', 20, 'application/pdf'))
        ->call('uploadVersion')
        ->assertHasNoErrors();

    $results = SisatResult::sole()->results;

    expect($results['stage'])->toBe('current')
        ->and($results['versions'])->toHaveCount(1)
        ->and(ActivityCalculator::calculate($this->company, $activity))->toBe(1.0);

    // Si falta un contenido, vuelve a revisión.
    $board->call('toggleCheck', array_key_first(config('sisat_boards.emergency_action_plan.checklist')));
    expect(SisatResult::sole()->results['stage'])->toBe('review');
});

test('controls: measures change state and overdue ones are flagged', function () {
    $activity = boardActivity('hierarchy_risk_controls');
    $board = boardComponent('controls.board', $activity)
        ->set('form.hazard', 'Ruido en prensas')
        ->set('form.level', 'important')
        ->set('form.hierarchy', 'engineering')
        ->set('form.measure', 'Encapsulado acústico')
        ->set('form.owner', 'Jefe de planta')
        ->set('form.due', '2026-01-31')
        ->call('store')
        ->assertHasNoErrors()
        ->assertSee('Vencida');

    $measure = SisatResult::sole();
    $board->call('changeState', $measure->id, 'implemented')->assertDontSee('Vencida');

    expect($measure->fresh()->results['state'])->toBe('implemented')
        ->and($measure->fresh()->results['states'])->toHaveKeys(['planned', 'implemented'])
        ->and(ActivityCalculator::calculate($this->company, $activity))->toBe(1.0);
});

test('schedule: items are scheduled by frequency and verified month by month', function () {
    $activity = boardActivity('emergency_equipment_maintenance');

    boardComponent('schedule.store', $activity)
        ->set('name', 'Extintores')
        ->set('frequency', 1)
        ->set('start', '2026-05')
        ->call('submit')
        ->assertHasNoErrors();

    $item = SisatResult::sole();

    boardComponent('schedule.verification', $activity)
        ->call('open', $item->id, '2026-05')
        ->set('date', '2026-05-20')
        ->set('outcome', 'conforming')
        ->call('submit')
        ->assertHasNoErrors();

    boardComponent('schedule.board', $activity)
        ->assertSee('Extintores')
        ->assertSet('totals', ['items' => 1, 'executed' => 1, 'due' => 1]);

    expect(ActivityCalculator::calculate($this->company, $activity))->toBe(1.0);
});
