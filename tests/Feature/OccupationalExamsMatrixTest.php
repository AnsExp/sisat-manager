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

/**
 * @return array{activity: SisatActivity, company: Company, module: SisatModule, workspace: Workspace}
 */
function createOccupationalMatrixContext(int $suffix = 1): array
{
    $ciiu = CIIU::forceCreate([
        'code' => 'C2511.0'.$suffix,
        'description' => 'Fabricación de estructuras metálicas',
        'level' => RiskLevel::HIGH,
    ]);

    $company = Company::forceCreate([
        'name' => 'Acme Corp '.$suffix,
        'slug' => 'acme-corp-'.$suffix,
        'ruc' => '099123456700'.$suffix,
        'ciiu_id' => $ciiu->id,
    ]);

    $workspace = $company->workspaces()->create(['name' => 'Planta']);

    $module = SisatModule::forceCreate([
        'name' => 'Análisis y Recopilación de Información',
        'slug' => 'information_analysis_'.$suffix,
    ]);

    $activity = SisatActivity::forceCreate([
        'sisat_module_id' => $module->id,
        'name' => 'Matriz de exámenes ocupacionales',
        'slug' => 'occupational_exams_matrix_'.$suffix,
        'responsable' => 'security_monitor',
        'rules' => [],
    ]);

    return compact('activity', 'company', 'module', 'workspace');
}

function occupationalMatrixPage(array $context)
{
    return Livewire::test(OCCUPATIONAL_EXAMS_MATRIX, [
        'module' => $context['module'],
        'activity' => $context['activity'],
        'company' => $context['company'],
    ]);
}

test('checking successive steps creates one result and preserves each timestamp', function () {
    $context = createOccupationalMatrixContext();
    $user = User::factory()->create();
    $this->actingAs($user);
    $this->travelTo('2026-03-01 10:00:00');

    $page = occupationalMatrixPage($context);
    $firstStep = OccupationalExamsMatrixStep::PRE_EMPLOYMENT_EXAMINATIONS;
    $secondStep = OccupationalExamsMatrixStep::PRIODIC_EXAMINATIONS;

    $page->dispatch('items-step-checked', itemId: $context['workspace']->id, step: $firstStep->value);

    $result = SisatResult::sole();

    expect($result->results)->toBe([
        'workspace' => ['id' => $context['workspace']->id],
        'status' => $firstStep->value,
        'stages' => [
            $firstStep->value => [
                'at' => '2026-03-01T10:00:00+00:00',
                'user_id' => $user->id,
            ],
        ],
    ]);

    $this->travel(1)->minutes();

    $page->dispatch('items-step-checked', itemId: $context['workspace']->id, step: $secondStep->value);
    $page->dispatch('items-step-checked', itemId: $context['workspace']->id, step: $firstStep->value);

    $result->refresh();

    expect(SisatResult::count())->toBe(1)
        ->and($result->results)->toBe([
            'workspace' => ['id' => $context['workspace']->id],
            'status' => $secondStep->value,
            'stages' => [
                $firstStep->value => [
                    'at' => '2026-03-01T10:00:00+00:00',
                    'user_id' => $user->id,
                ],
                $secondStep->value => [
                    'at' => '2026-03-01T10:01:00+00:00',
                    'user_id' => $user->id,
                ],
            ],
        ]);
});

test('steps cannot be saved out of order or for another company workspace', function () {
    $context = createOccupationalMatrixContext(1);
    $otherContext = createOccupationalMatrixContext(2);
    $this->actingAs(User::factory()->create());

    $page = occupationalMatrixPage($context);

    $page->dispatch(
        'items-step-checked',
        itemId: $context['workspace']->id,
        step: OccupationalExamsMatrixStep::PRIODIC_EXAMINATIONS->value,
    )->assertHasErrors('step');

    $page->dispatch(
        'items-step-checked',
        itemId: $otherContext['workspace']->id,
        step: OccupationalExamsMatrixStep::PRE_EMPLOYMENT_EXAMINATIONS->value,
    )->assertHasErrors('itemId');

    expect(SisatResult::count())->toBe(0);
});
