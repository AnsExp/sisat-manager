<?php

use App\Enums\RiskLevel;
use App\Models\CIIU;
use App\Models\Company;
use App\Models\SisatActivity;
use App\Models\SisatModule;
use App\Models\SisatResult;
use App\Models\User;
use Livewire\Livewire;

beforeEach(function () {
    $this->travelTo('2026-06-15 10:00:00');

    $ciiu = CIIU::forceCreate([
        'code' => 'C2511.01',
        'description' => 'Fabricación de estructuras metálicas',
        'level' => RiskLevel::HIGH,
    ]);

    $this->company = Company::forceCreate([
        'name' => 'Acme Corp',
        'slug' => 'acme-corp',
        'ruc' => '0991234567001',
        'ciiu_id' => $ciiu->id,
    ]);

    $module = SisatModule::forceCreate([
        'name' => '2. Análisis y Recopilación de Información',
        'slug' => 'information_analysis',
    ]);

    $this->activity = SisatActivity::forceCreate([
        'sisat_module_id' => $module->id,
        'name' => 'Inspección a los servicios básicos',
        'slug' => 'basic_services_inspection',
        'responsable' => 'security_monitor',
        'rules' => [],
    ]);

    $this->actingAs(User::factory()->create());
});

test('the inspection store saves the lower tracking month', function () {
    Livewire::test('pages::sisat.information-analysis.basic-services-inspection.store', [
        'company' => $this->company,
        'activity' => $this->activity,
    ])
        ->set('name', 'Servicio de agua')
        ->set('start', '2025-04')
        ->call('submit')
        ->assertHasNoErrors()
        ->assertDispatched('inspection-stored');

    expect(SisatResult::sole()->results)->toBe([
        'item' => [
            'name' => 'Servicio de agua',
            'start' => '2025-04',
        ],
        'schedule' => [],
    ]);
});

test('the row excludes months before the lower tracking month', function () {
    $result = $this->activity->results()->create([
        'company_id' => $this->company->id,
        'results' => [
            'item' => [
                'name' => 'Servicio eléctrico',
                'start' => '2026-04',
            ],
            'schedule' => [],
        ],
    ]);

    $row = Livewire::test('pages::sisat.information-analysis.basic-services-inspection.table.row', [
        'result' => $result,
    ]);

    $months = collect($row->get('months'));

    expect($months->firstWhere('month', '2026-03')['before_start'])->toBeTrue()
        ->and($months->firstWhere('month', '2026-04')['before_start'])->toBeFalse();

    $row->call('toggle', '2026-03');

    expect($result->fresh()->results['schedule'])->toBe([]);

    $row->call('toggle', '2026-04');

    expect($result->fresh()->results['schedule'])->toHaveCount(1)
        ->and($result->fresh()->results['schedule'][0]['timestamp'])->toStartWith('2026-04');
});

test('the table starts in the current year and supports historical navigation', function () {
    $table = Livewire::test('pages::sisat.information-analysis.basic-services-inspection.table', [
        'company' => $this->company,
        'activity' => $this->activity,
    ])
        ->assertSet('year', 2026);

    $table->call('previousYear')->assertSet('year', 2025);
    $table->call('nextYear')->assertSet('year', 2026);
});

test('historical and future years rebuild the month states around the lower limit', function () {
    $result = $this->activity->results()->create([
        'company_id' => $this->company->id,
        'results' => [
            'item' => [
                'name' => 'Servicio eléctrico',
                'start' => '2026-10',
            ],
            'schedule' => [],
        ],
    ]);

    $historical = Livewire::test('pages::sisat.information-analysis.basic-services-inspection.table.row', [
        'result' => $result,
        'year' => 2025,
    ])->get('months');

    expect(collect($historical)->every(fn (array $month) => $month['before_start']))->toBeTrue();

    $future = Livewire::test('pages::sisat.information-analysis.basic-services-inspection.table.row', [
        'result' => $result,
        'year' => 2027,
    ]);

    $futureMonths = collect($future->get('months'));

    expect($futureMonths->every(fn (array $month) => $month['future']))->toBeTrue()
        ->and($futureMonths->every(fn (array $month) => ! $month['before_start']))->toBeTrue();
});

test('the table paginates inspections ten per page', function () {
    foreach (range(1, 11) as $number) {
        $this->activity->results()->create([
            'company_id' => $this->company->id,
            'results' => [
                'item' => [
                    'name' => "Servicio {$number}",
                    'start' => '2026-01',
                ],
                'schedule' => [],
            ],
        ]);
    }

    Livewire::test('pages::sisat.information-analysis.basic-services-inspection.table', [
        'company' => $this->company,
        'activity' => $this->activity,
    ])
        ->assertSet('data.currentPage', 1)
        ->assertSet('data.perPage', 10)
        ->assertSet('data.total', 11);
});
