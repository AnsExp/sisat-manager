<?php

use App\Enums\OccupationalExamsMatrixStep;
use App\Enums\RiskLevel;
use App\Models\CIIU;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Models\SisatResult;
use App\Models\User;
use App\Support\StepChecklist;
use Livewire\Livewire;

beforeEach(function () {
    $ciiu = CIIU::forceCreate(['code' => 'C2511.01', 'description' => 'Fabricación de estructuras metálicas', 'level' => RiskLevel::HIGH]);
    $company = Company::forceCreate(['name' => 'Acme Corp', 'slug' => 'acme-corp', 'ruc' => '0991234567001', 'ciiu_id' => $ciiu->id]);
    $module = SisatModule::forceCreate(['name' => 'Análisis', 'slug' => 'information_analysis']);
    $activity = SisatActivity::forceCreate([
        'sisat_module_id' => $module->id,
        'name' => 'Matriz de exámenes ocupacionales',
        'slug' => 'occupational_exams_matrix',
        'responsable' => 'security_monitor',
        'rules' => [],
    ]);

    $this->record = $activity->results()->create([
        'company_id' => $company->id,
        'results' => ['item' => ['name' => 'Ítem A'], 'status' => null, 'stages' => []],
    ]);

    $this->actingAs(User::factory()->create());
});

function stepRow(SisatResult $record, bool $removable = false)
{
    return Livewire::test('items-step.table.row', [
        'record' => $record,
        'steps' => OccupationalExamsMatrixStep::class,
        'display' => 'Ítem A',
        'removable' => $removable,
    ]);
}

test('a step can only be checked after its previous step', function () {
    [$first, $second] = OccupationalExamsMatrixStep::cases();

    stepRow($this->record)
        ->set("checks.{$second->value}", true)
        ->assertSet("checks.{$second->value}", false)
        ->set("checks.{$first->value}", true)
        ->assertSet("checks.{$first->value}", true)
        ->assertDispatched('items-step-updated')
        ->set("checks.{$second->value}", true)
        ->assertSet("checks.{$second->value}", true);

    expect($this->record->fresh()->results['status'])->toBe($second->value)
        ->and($this->record->fresh()->stageAt($first->value))->not->toBeNull();
});

test('a completed step can only be unchecked from the end of the sequence', function () {
    [$first, $second] = OccupationalExamsMatrixStep::cases();

    stepRow($this->record)
        ->set("checks.{$first->value}", true)
        ->set("checks.{$second->value}", true)
        ->set("checks.{$first->value}", false)
        ->assertSet("checks.{$first->value}", true)
        ->set("checks.{$second->value}", false)
        ->set("checks.{$first->value}", false)
        ->assertSet("checks.{$first->value}", false);

    expect($this->record->fresh()->results)->toMatchArray(['status' => null, 'stages' => []]);
});

test('a reloaded row shows the saved steps', function () {
    $first = OccupationalExamsMatrixStep::PRE_EMPLOYMENT_EXAMINATIONS;

    stepRow($this->record)->set("checks.{$first->value}", true);

    stepRow($this->record->fresh())
        ->assertSet("checks.{$first->value}", true)
        ->assertSet('checks.'.OccupationalExamsMatrixStep::PRIODIC_EXAMINATIONS->value, false);
});

test('only removable rows can delete their record', function () {
    stepRow($this->record)->call('remove');
    expect(SisatResult::count())->toBe(1);

    stepRow($this->record, removable: true)->call('remove')->assertDispatched('items-step-updated');
    expect(SisatResult::count())->toBe(0);
});

test('totals count every record and how many reached each step', function () {
    stepRow($this->record)->set('checks.'.OccupationalExamsMatrixStep::PRE_EMPLOYMENT_EXAMINATIONS->value, true);

    $other = $this->record->replicate();
    $other->results = ['item' => ['name' => 'Ítem B'], 'status' => null, 'stages' => []];
    $other->save();

    expect(StepChecklist::totals(OccupationalExamsMatrixStep::class, SisatResult::all()))->toBe([
        'items' => 2,
        'steps' => [
            'pre_employment_examinations' => 1,
            'periodic_examinations' => 0,
            'exit_examinations' => 0,
            'definied_frecuency' => 0,
        ],
    ]);
});

test('the row only accepts step enums', function () {
    Livewire::test('items-step.table.row', ['record' => $this->record, 'steps' => RiskLevel::class]);
})->throws(Exception::class, 'debe ser un enum que implemente StepFlow');
