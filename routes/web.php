<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::view('dashboard', 'dashboard')->name('dashboard');

    Route::livewire('/sisat/{company:slug}/{module:slug}/{activity:slug}', 'pages::sisat.module')
        ->withoutScopedBindings()
        ->name('sisat.activity');

    Route::prefix('/companies')->group(function () {

        Route::livewire('/', 'pages::companies.index')->name('companies.index');
        Route::livewire('/{company}', 'pages::companies.show')->name('companies.show');

    });

    Route::prefix('/employees')->group(function () {

        Route::livewire('/{employee}', 'pages::employees.show')->name('employees.show');

    });

});

Route::view('/test', 'test');
Route::get('/test/pdf', function () {
    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('test-pdf');
    return $pdf->stream();
});

require __DIR__.'/settings.php';
