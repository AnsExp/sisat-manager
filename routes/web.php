<?php

use App\Models\Company;
use App\Models\SisatActivity;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('/sisat/{company:slug}/{module:slug}/{activity:slug}', 'pages::sisat.module')
        ->withoutScopedBindings()
        ->name('sisat.activity');

    Route::prefix('/companies')->group(function () {

        Route::livewire('/', 'pages::companies.index')->name('companies.index');
        Route::livewire('/{company:slug}', 'pages::companies.show')->name('companies.show');

    });

    Route::prefix('/employees')->group(function () {

        Route::livewire('/{employee}', 'pages::employees.show')->name('employees.show');

    });

});

Route::view('/test', 'test');

Route::get('/test/pdf', function () {
    $company = Company::find(5);
    $activity = SisatActivity::findBySlug('general_diagnosis');
    $module = $activity->module;
    $pdf = Pdf::loadView('documents.activities.general-diagnosis', compact('company', 'module', 'activity'));

    return $pdf->stream();
});

require __DIR__.'/settings.php';
