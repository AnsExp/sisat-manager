@use('App\Enums\AccidentInvestigationProcedureStep')
@use('App\Enums\AccidentInvestigationProcedureType')
@use('Illuminate\Support\Carbon')

@php
    $next = $this->stage->next();
@endphp

<div>
    <flux:card body="inset" variant="soft">
        <flux:card.header>
            <div class="flex items-center justify-between gap-2">
                <flux:heading size="lg" level="2">{{ $this->stage->label() }}</flux:heading>
                <flux:badge size="sm">{{ $this->incidents->total() }}</flux:badge>
            </div>
        </flux:card.header>

        <flux:card.body>
            <div class="space-y-4">
                @forelse ($this->incidents as $incident)
                    <flux:card variant="soft" wire:key="incident-{{ $incident->id }}">
                        {{-- Número de caso y fecha del suceso --}}
                        <flux:card.header>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-mono">#{{ $incident->id }}</span>
                                <span title="Fecha del suceso">
                                    {{ Carbon::parse($incident->results['date'])->translatedFormat('d/m/Y') }}
                                </span>
                            </div>
                        </flux:card.header>

                        <flux:card.body>
                            <p class="font-bold text-[9pt]">
                                {{ AccidentInvestigationProcedureType::tryFrom($incident->results['work_incident'] ?? '')?->label() ?? 'Sin tipo' }}
                            </p>
                            <p class="text-[9pt]">
                                {{ $this->employeeOf($incident)?->display_name() ?? 'Trabajador no encontrado' }}
                            </p>

                            {{-- Cuándo alcanzó el caso cada etapa --}}
                            <ul class="mt-3 space-y-1 text-[8pt] text-zinc-500 dark:text-zinc-400">
                                @foreach (AccidentInvestigationProcedureStep::cases() as $stage)
                                    @php $reachedAt = $this->reachedAt($incident, $stage); @endphp
                                    <li class="flex items-center gap-1.5 {{ $reachedAt ? '' : 'opacity-50' }}">
                                        <flux:icon :name="$reachedAt ? 'check-circle' : 'clock'" variant="micro" class="size-3" />
                                        <span>{{ $stage->label() }}:</span>
                                        <span>{{ $reachedAt?->timezone(config('app.timezone'))->translatedFormat('d/m/Y H:i') ?? 'pendiente' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </flux:card.body>

                        @if ($next)
                            <flux:card.footer>
                                <div class="flex justify-end">
                                    <flux:button wire:click="advance({{ $incident->id }})" icon:trailing="arrow-right"
                                        size="xs" variant="ghost">
                                        {{ $next->label() }}
                                    </flux:button>
                                </div>
                            </flux:card.footer>
                        @endif
                    </flux:card>
                @empty
                    <div class="rounded-lg border border-dashed border-zinc-200 px-3 py-6 text-center text-xs text-zinc-400 dark:border-zinc-700 dark:text-zinc-500">Sin casos en esta etapa</div>
                @endforelse

                @if ($this->incidents->hasPages())
                    <flux:pagination :paginator="$this->incidents" />
                @endif
            </div>
        </flux:card.body>
    </flux:card>
</div>
