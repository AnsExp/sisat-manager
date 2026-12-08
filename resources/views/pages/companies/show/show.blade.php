@php
    /**
     * @var App\Models\Company $company
     * @var Illuminate\Support\Collection<int,App\Models\SisatModule> $modules
     */
@endphp

<div class="space-y-6">
    <livewire:pages::companies.show.company-header :company="$company" :progress="$progress"
        :key="'company-header-' . $version" />

    {{-- Objetivos: el buscador filtra actividades en el navegador (ignora mayúsculas y tildes) --}}
    @php
        $activityNames = $modules->flatMap(
            fn($module) => App\Modules\ModuleChecker::activitiesForModule($company, $module)->pluck('name'),
        );
    @endphp
    <div class="space-y-4" x-data="{
        search: '',
        names: @js($activityNames),
        normalize: (text) => text.normalize('NFD').replace(/\p{Diacritic}/gu, '').toLowerCase(),
        matches(name) { return this.normalize(name).includes(this.normalize(this.search.trim())) },
        get searching() { return this.search.trim() !== '' },
    }">
        <div class="flex flex-wrap items-end justify-between gap-4">
            <div>
                <flux:heading size="lg" level="2">Objetivos a cumplir</flux:heading>
                <flux:subheading>Avance de cada módulo según sus actividades.</flux:subheading>
            </div>
            <flux:input x-model="search" icon="magnifying-glass" size="sm" placeholder="Buscar actividad"
                class="max-w-64" clearable />
        </div>

        <div class="space-y-2">
            @foreach ($modules as $module)
                <livewire:pages::companies.show.sisat-module :company="$company" :module="$module"
                    :key="'sisat-module-' . $module->id . '-' . $version" />
            @endforeach
        </div>

        <div x-show="searching && !names.some(name => matches(name))" style="display: none"
            class="rounded-lg border border-dashed border-zinc-300 py-8 text-center dark:border-zinc-600">
            <flux:text>No se encontraron actividades para «<span x-text="search.trim()"></span>».</flux:text>
        </div>
    </div>
    <div class="flex flex-wrap items-end justify-between gap-4">
        <div>
            <flux:heading size="lg" level="2">Estructura Organizacional y Personal</flux:heading>
            <flux:subheading>Gestiona las áreas de trabajo, cargos y nómina asignada para evaluaciones.
            </flux:subheading>
        </div>
        <div class="flex gap-2">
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
    <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
        <livewire:pages::companies.show.company-employees :company="$company"
            :key="'company-employees-' . $version" />
    </div>
    <livewire:pages::companies.show.form-workspace :company="$company" />
    <livewire:pages::companies.show.form-position :company="$company" />
    <livewire:pages::companies.show.form-employee :company="$company" />

    <livewire:pages::companies.index.form-store :company="$company" />
</div>