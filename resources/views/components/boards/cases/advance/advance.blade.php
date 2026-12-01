@use('Illuminate\Support\Carbon')

@php $config = $this->config; @endphp

<div>
    <flux:modal name="case-board-advance" class="md:w-120">
        <form class="space-y-4" wire:submit.prevent="submit">
            <flux:heading>
                <div class="flex items-center gap-4">
                    <p>{{ $config['stages'][$from] ?? '' }}</p>
                    <flux:icon.arrow-right class="size-4" />
                    <p>{{ $config['stages'][$to] ?? '' }}</p>
                </div>
            </flux:heading>

            @if ($case)
                <flux:text>
                    {{ $config['item'] }} #{{ $case->id }} ·
                    {{ $config['types'][$case->results['type'] ?? ''] ?? 'Sin tipo' }} ·
                    {{ Carbon::parse($case->results['date'])->translatedFormat('d/m/Y') }}
                </flux:text>
            @endif

            <flux:separator />

            <flux:input label="Fecha" type="date" min="{{ $case?->results['date'] }}" max="{{ date('Y-m-d') }}"
                wire:model="date" />
            <flux:textarea label="Detalle" rows="3" wire:model="details" placeholder="Qué se hizo en esta etapa" />
            <flux:input label="Evidencia (PDF, opcional)" type="file" accept="application/pdf" wire:model="document" />

            <div class="flex justify-end gap-2">
                <flux:modal.close>
                    <flux:button variant="ghost">Cancelar</flux:button>
                </flux:modal.close>
                <flux:button type="submit" variant="primary">Marcar como {{ $config['stages'][$to] ?? '' }}</flux:button>
            </div>
        </form>
    </flux:modal>
</div>
