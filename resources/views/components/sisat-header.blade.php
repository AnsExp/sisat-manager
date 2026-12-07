@php
    /**
     * @var App\Models\SisatModule $module
     * @var App\Models\Company $company
     * @var App\Models\SisatActivity $activity
     */
@endphp

@props([
    'module',
    'company',
    'activity',
    'actions' => null,
    'aside' => null,
])

<section
    class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
    {{-- Identificación: empresa › módulo › actividad --}}
    <div class="flex flex-col gap-5 p-5 sm:flex-row sm:items-center sm:justify-between sm:p-6">
        <div class="min-w-0 space-y-3">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('companies.index')" wire:navigate>Empresas</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('companies.show', $company)" wire:navigate>
                    {{ $company->name }}
                </flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <div>
                <flux:text size="sm" class="font-medium">{{ $module->name }}</flux:text>
                <flux:heading size="xl" level="1" class="mt-1">{{ $activity->name }}</flux:heading>
            </div>
        </div>

        {{-- Lado derecho opcional (p. ej. el avance de la actividad) --}}
        @if ($aside)
            <div class="shrink-0 sm:border-l sm:border-zinc-200 sm:pl-6 dark:sm:border-zinc-700">
                {{ $aside }}
            </div>
        @endif
    </div>

    {{-- Franja inferior: responsables y acciones de la actividad --}}
    <div
        class="flex flex-col gap-4 border-t border-zinc-100 bg-zinc-50/70 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6 dark:border-zinc-800 dark:bg-zinc-950/40">
        <dl class="flex flex-wrap gap-x-8 gap-y-3 text-sm">
            <div class="flex items-start gap-2">
                <flux:icon name="user" variant="micro" class="mt-0.5 shrink-0 text-zinc-400" />
                <div>
                    <dt class="text-xs text-zinc-500 dark:text-zinc-400">Responsable</dt>
                    <dd class="font-medium text-zinc-800 dark:text-zinc-200">{{ $activity->responsable->label() }}</dd>
                </div>
            </div>
            <div class="flex items-start gap-2">
                <flux:icon name="users" variant="micro" class="mt-0.5 shrink-0 text-zinc-400" />
                <div>
                    <dt class="text-xs text-zinc-500 dark:text-zinc-400">Apoyo</dt>
                    <dd class="font-medium text-zinc-800 dark:text-zinc-200">{{ $activity->support?->label() ?? '—' }}</dd>
                </div>
            </div>
        </dl>

        <div class="flex shrink-0 flex-wrap items-center gap-2">
            {{-- Destino de <x-sisat-header-action>: las acciones de cada actividad van antes de Exportar --}}
            <div id="sisat-header-actions" class="contents" wire:ignore></div>
            {{ $actions }}
        </div>
    </div>
</section>
