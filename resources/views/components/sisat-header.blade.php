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
])

<div class="relative w-full">
    <flux:heading size="xl" level="1">{{ $company->name }}
    </flux:heading>
    <flux:subheading size="lg" class="font-bold">
        {{ $module->name }}
    </flux:subheading>
    <flux:subheading size="lg">
        {{ $activity->name }}
    </flux:subheading>
    <flux:subheading class="font-bold" size="sm">
        Responsable: {{ $activity->responsable->label() }}
    </flux:subheading>
    <flux:subheading class="font-bold" size="sm">
        Apoyo: {{ $activity->support?->label() ?? '-' }}
    </flux:subheading>
</div>
<flux:separator variant="subtle" />