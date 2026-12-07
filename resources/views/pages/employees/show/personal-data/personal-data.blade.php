@php
    /**
     * @var App\Models\Employee $employee
     */
    $fields = [
        'Primer nombre' => $employee->first_name,
        'Segundo nombre' => $employee->second_first_name,
        'Primer apellido' => $employee->last_name,
        'Segundo apellido' => $employee->second_last_name,
        'Sexo' => $employee->gender?->label(),
        'Fecha de nacimiento' => $employee->birthday
            ? $employee->birthday->translatedFormat('d M Y') . ' · ' . $employee->birthday->age . ' años'
            : null,
        'Área' => $employee->workspace->name,
        'Cargo' => $employee->position->name,
    ];
@endphp

<section class="overflow-hidden rounded-xl border border-zinc-200/80 bg-white shadow-sm dark:border-zinc-800 dark:bg-zinc-900">
    <div class="border-b border-zinc-100 px-5 py-4 dark:border-zinc-800">
        <flux:heading size="sm">Información personal</flux:heading>
    </div>

    <dl class="grid grid-cols-2 gap-x-4 gap-y-4 px-5 py-5">
        @foreach ($fields as $label => $value)
            <div class="min-w-0">
                <dt class="text-xs text-zinc-500 dark:text-zinc-400">{{ $label }}</dt>
                <dd class="mt-0.5 truncate text-sm font-medium text-zinc-800 dark:text-zinc-200" title="{{ $value }}">
                    {{ $value ?: '—' }}
                </dd>
            </div>
        @endforeach
    </dl>
</section>
