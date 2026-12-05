<?php

use App\Enums\RiskLevel;
use App\Models\CIIU;
use App\Models\Company;
use Livewire\Livewire;

test('progress renders low state when the company has no activities', function () {
    $ciiu = CIIU::create([
        'code' => 'A0111',
        'description' => 'Cultivo de cereales',
        'level' => RiskLevel::LOW,
    ]);

    $company = Company::create([
        'name' => 'Acme Corp',
        'ruc' => '20123456789',
        'address' => 'Av. Principal 123',
        'email' => 'contact@acme.com',
        'ciiu_id' => $ciiu->id,
    ]);

    Livewire::test('pages::companies.show.progress', [
        'company' => $company,
        'modules' => collect(),
    ])
        ->assertSet('progress', 0)
        ->assertSet('formattedProgress', '0,00')
        ->assertSet('badgeColor', 'rose')
        ->assertSet('statusLabel', 'Bajo')
        ->assertSet('clampedProgress', 0)
        ->assertSee('0,00%');
});
