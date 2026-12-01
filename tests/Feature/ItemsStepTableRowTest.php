<?php

use App\Enums\OccupationalExamsMatrixStep;
use Livewire\Livewire;

test('a step can only be checked after its previous step', function () {
    $steps = OccupationalExamsMatrixStep::cases();
    $firstStep = $steps[0];
    $secondStep = $steps[1];

    $row = Livewire::test('items-step.table.row', [
        'display' => 'Puesto A',
        'itemId' => 42,
        'steps' => $steps,
    ]);

    $row->set("checks.{$secondStep->value}", true)
        ->assertSet("checks.{$secondStep->value}", false)
        ->assertNotDispatched('items-step-checked')
        ->set("checks.{$firstStep->value}", true)
        ->assertSet("checks.{$firstStep->value}", true)
        ->assertDispatched('items-step-checked', itemId: 42, step: $firstStep->value)
        ->set("checks.{$secondStep->value}", true)
        ->assertSet("checks.{$secondStep->value}", true);
});

test('a completed step can only be unchecked from the end of the sequence', function () {
    $steps = OccupationalExamsMatrixStep::cases();
    $firstStep = $steps[0];
    $secondStep = $steps[1];

    $row = Livewire::test('items-step.table.row', [
        'display' => 'Puesto A',
        'itemId' => 42,
        'steps' => $steps,
    ]);

    $row->set("checks.{$firstStep->value}", true)
        ->set("checks.{$secondStep->value}", true)
        ->set("checks.{$firstStep->value}", false)
        ->assertSet("checks.{$firstStep->value}", true)
        ->set("checks.{$secondStep->value}", false)
        ->assertSet("checks.{$secondStep->value}", false)
        ->set("checks.{$firstStep->value}", false)
        ->assertSet("checks.{$firstStep->value}", false);
});
