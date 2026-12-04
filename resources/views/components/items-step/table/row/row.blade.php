<flux:table.row>
    <flux:table.cell>
        {{ $display }}
    </flux:table.cell>

    @foreach ($steps::cases() as $step)
        @php $reachedAt = $this->reachedAt($step); @endphp
        <flux:table.cell wire:key="step-{{ $step->value }}">
            <div class="flex flex-col items-center gap-1">
                <flux:checkbox wire:model.live="checks.{{ $step->value }}" :disabled="! $this->canToggle($step)" />
                {{-- <span class="text-[8pt] text-zinc-500 dark:text-zinc-400" title="Marcado el">
                    {{ $reachedAt?->timezone(config('app.timezone'))->translatedFormat('d/m/Y H:i') ?? '' }}
                </span> --}}
            </div>
        </flux:table.cell>
    @endforeach

    <flux:table.cell class="flex gap-2" align="end">
        <flux:button size="xs" variant="ghost" icon="document"
            wire:click="$dispatch('document-store',{idResult:{{ $record->id }}})" />
        @if ($removable)
            <flux:button size="xs" variant="ghost" icon="trash" wire:click="remove"
                wire:confirm="¿Eliminar este ítem y sus pasos marcados?" />
        @endif
    </flux:table.cell>
</flux:table.row>