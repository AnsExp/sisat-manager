@php
    /**
     * @var App\Models\Employee $employee
     */
@endphp

<div class="space-y-6">
    {{-- Encabezado del trabajador --}}
    <section class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
        <div class="space-y-4 p-5 sm:p-6">
            <flux:breadcrumbs>
                <flux:breadcrumbs.item :href="route('companies.index')" wire:navigate>Empresas</flux:breadcrumbs.item>
                <flux:breadcrumbs.item :href="route('companies.show', $employee->company)" wire:navigate>
                    {{ $employee->company->name }}
                </flux:breadcrumbs.item>
                <flux:breadcrumbs.item>{{ $employee->display_name() }}</flux:breadcrumbs.item>
            </flux:breadcrumbs>

            <div class="flex items-center gap-4">
                <flux:avatar size="lg" color="auto" :name="$employee->first_name . ' ' . $employee->last_name" />
                <div class="min-w-0">
                    <flux:heading size="xl" level="1" class="truncate">{{ $employee->display_name() }}</flux:heading>
                    <flux:text class="mt-0.5">{{ $employee->position->name }} · {{ $employee->workspace->name }}</flux:text>
                </div>
            </div>
        </div>

        {{-- Franja inferior: contacto y acciones --}}
        <div
            class="flex flex-col gap-4 border-t border-zinc-100 bg-zinc-50/70 px-5 py-4 lg:flex-row lg:items-center lg:justify-between sm:px-6 dark:border-zinc-800 dark:bg-zinc-950/40">
            <dl class="flex flex-wrap gap-x-8 gap-y-3 text-sm">
                @foreach ([
                    ['icon' => 'identification', 'label' => 'Cédula', 'value' => $employee->id_card, 'mono' => true],
                    ['icon' => 'envelope', 'label' => 'Correo', 'value' => $employee->email, 'mono' => false],
                    ['icon' => 'phone', 'label' => 'Teléfono', 'value' => $employee->phone, 'mono' => false],
                ] as $item)
                    <div class="flex items-start gap-2">
                        <flux:icon :name="$item['icon']" variant="micro" class="mt-0.5 shrink-0 text-zinc-400" />
                        <div>
                            <dt class="text-xs text-zinc-500 dark:text-zinc-400">{{ $item['label'] }}</dt>
                            <dd @class(['font-medium text-zinc-800 dark:text-zinc-200', 'font-mono' => $item['mono']])>
                                {{ $item['value'] ?: '—' }}
                            </dd>
                        </div>
                    </div>
                @endforeach
            </dl>

            {{-- <livewire:pages::employees.show.actions :employee="$employee" /> --}}
        </div>
    </section>

    {{-- Detalle: información personal y documentos --}}
    <div class="grid gap-6 lg:grid-cols-3 lg:items-start">
        <livewire:pages::employees.show.personal-data :employee="$employee" />
        <div class="lg:col-span-2">
            <livewire:pages::employees.show.documents :employee="$employee" />
        </div>
    </div>

    <livewire:pages::employees.show.document-store :employee="$employee" />
</div>
