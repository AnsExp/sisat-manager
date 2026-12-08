@php
    /**
     * @var App\Models\Company $company
     * @var float $progress
     */
@endphp

<div class="space-y-4">
    <flux:breadcrumbs>
        <flux:breadcrumbs.item :href="route('companies.index')" wire:navigate>Empresas</flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $company->name }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
        <div class="flex flex-col gap-5 px-5 py-5 sm:flex-row sm:items-center sm:justify-between">
            <div class="min-w-0 space-y-3">
                <div class="flex flex-wrap items-center gap-3">
                    <flux:heading size="xl" level="1">{{ $company->name }}</flux:heading>
                    <flux:badge size="sm" :color="$company->ciiu->level->color()">
                        Riesgo {{ str($company->ciiu->level->label())->lower() }}
                    </flux:badge>
                    <flux:badge size="sm" color="zinc">
                        {{ $this->category()?->label() ?? 'Sin categoría' }}
                    </flux:badge>
                    <flux:modal.trigger name="form-store">
                        <flux:button size="xs" variant="ghost" icon="pencil" />
                    </flux:modal.trigger>
                </div>

                <flux:text class="max-w-3xl">{{ $company->ciiu->description }}</flux:text>

                <div class="flex flex-wrap gap-x-6 gap-y-1 text-sm text-zinc-500 dark:text-zinc-400">
                    <span class="flex items-center gap-1.5">
                        <flux:icon name="envelope" variant="micro" />
                        {{ $company->email ?? 'Sin correo' }}
                    </span>
                    <span class="flex items-center gap-1.5">
                        <flux:icon name="map-pin" variant="micro" />
                        {{ $company->address ?? 'Sin dirección' }}
                    </span>
                </div>
            </div>

            <div class="shrink-0 sm:border-l sm:border-zinc-200 sm:pl-6 dark:sm:border-zinc-700">
                <livewire:pages::companies.show.compliance-progress :progress="$progress" />
            </div>
        </div>

        <dl
            class="grid grid-cols-2 gap-px border-t border-zinc-200 bg-zinc-200 lg:grid-cols-4 dark:border-zinc-700 dark:bg-zinc-700">
            @foreach ([
                    ['label' => 'RUC', 'value' => $company->ruc, 'mono' => true],
                    ['label' => 'CIIU', 'value' => $company->ciiu->code, 'mono' => true],
                    ['label' => 'Empleados', 'value' => number_format($company->employees()->count()), 'mono' => false],
                    ['label' => 'Áreas de trabajo', 'value' => number_format($company->workspaces()->count()), 'mono' => false],
                ] as $item)
                <div class="bg-white px-5 py-3 dark:bg-zinc-800">
                    <dt class="text-xs text-zinc-500 dark:text-zinc-400">{{ $item['label'] }}</dt>
                    <dd @class(['mt-0.5 font-medium text-zinc-800 tabular-nums dark:text-white', 'font-mono' => $item['mono']])>
                        {{ $item['value'] }}
                    </dd>
                </div>
            @endforeach
        </dl>
    </div>
</div>