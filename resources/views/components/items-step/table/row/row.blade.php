@php
    /**
     * @var array<App\Enums\Concerns\StepFlow> $steps
     */
@endphp

<flux:table.row>
    <flux:table.cell>
        {{ $display }}
    </flux:table.cell>
    @foreach ($steps as $step)
        <flux:table.cell wire:key="step-{{ $step->value }}">
            <div class="flex justify-center">
                <flux:checkbox wire:model.live="checks.{{ $step->value }}" :disabled="! $this->canToggle($step)" />
            </div>
        </flux:table.cell>
    @endforeach
</flux:table.row>