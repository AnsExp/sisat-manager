@php
    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatModule $module
     * @var App\Models\SisatActivity $activity
     * @var Illuminate\Support\Collection<int,App\Models\SisatModule> $modules
     */
@endphp

<div class="mx-auto w-full max-w-7xl space-y-8">
    <div class="grid items-stretch gap-4 lg:grid-cols-[minmax(0,1.45fr)_minmax(18rem,0.85fr)]">
        <livewire:pages::companies.show.heading :company="$company" />
        <livewire:pages::companies.show.progress :company="$company" :modules="$modules" />
    </div>

    <section class="space-y-4">
        <div class="space-y-1">
            <flux:heading size="lg" level="2">Objetivos a cumplir</flux:heading>
            <flux:subheading>Avance por módulo y actividad.</flux:subheading>
        </div>

        <div class="space-y-3">
            @foreach ($modules as $module)
                <livewire:pages::companies.show.sisat-module :company="$company" :module="$module" />
            @endforeach
        </div>
    </section>

    <section class="space-y-4">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
            <div class="space-y-1">
                <flux:heading size="lg" level="2">Estructura organizacional y personal</flux:heading>
                <flux:subheading>Gestiona las áreas de trabajo, cargos y nómina asignada para evaluaciones.</flux:subheading>
            </div>
            <div class="flex flex-wrap gap-2">
                <flux:modal.trigger name="form-workspace">
                    <flux:button size="sm" icon="plus">Área</flux:button>
                </flux:modal.trigger>
                <flux:modal.trigger name="form-position">
                    <flux:button size="sm" icon="plus">Cargo</flux:button>
                </flux:modal.trigger>
                <flux:modal.trigger name="form-employee">
                    <flux:button size="sm" icon="plus" variant="primary">Empleado</flux:button>
                </flux:modal.trigger>
            </div>
        </div>

        <livewire:pages::companies.show.company-employees :company="$company" />
    </section>

    <livewire:pages::companies.show.form-workspace :company="$company" />
    <livewire:pages::companies.show.form-position :company="$company" />
    <livewire:pages::companies.show.form-employee :company="$company" />
</div>