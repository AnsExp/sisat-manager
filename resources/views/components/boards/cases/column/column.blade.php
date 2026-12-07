@use('Illuminate\Support\Carbon')
@use('App\Support\Boards\Board')

@php
    $config = $this->config;
    $next = Board::nextStage($config['stages'], $stage);
@endphp

<div>
    <flux:card body="inset" variant="soft">
        <flux:card.header>
            <div class="flex items-center justify-between gap-2">
                <flux:heading size="lg" level="2">{{ $config['stages'][$stage] }}</flux:heading>
                <flux:badge size="sm">{{ $this->cases->total() }}</flux:badge>
            </div>
        </flux:card.header>

        <flux:card.body>
            <div class="space-y-4">
                @forelse ($this->cases as $case)
                    <flux:card variant="soft" wire:key="case-{{ $case->id }}">
                        <flux:card.header>
                            <div class="flex items-center justify-between gap-2 text-xs">
                                <span class="font-mono">#{{ $case->id }}</span>
                                <span title="Fecha">{{ Carbon::parse($case->results['date'])->translatedFormat('d/m/Y') }}</span>
                            </div>
                        </flux:card.header>

                        <flux:card.body>
                            <p class="font-bold text-[9pt]">{{ $config['types'][$case->results['type'] ?? ''] ?? 'Sin tipo' }}</p>
                            @if ($config['employee'])
                                <p class="text-[9pt]">{{ $this->employeeOf($case)?->display_name() ?? 'Trabajador no encontrado' }}</p>
                            @endif
                            @if ($case->results['description'] ?? null)
                                <p class="mt-1 text-[8pt] text-zinc-500 dark:text-zinc-400 line-clamp-2">{{ $case->results['description'] }}</p>
                            @endif

                            {{-- Cuándo alcanzó el caso cada etapa --}}
                            <ul class="mt-3 space-y-1 text-[8pt] text-zinc-500 dark:text-zinc-400">
                                @foreach ($config['stages'] as $key => $label)
                                    @php $reachedAt = $this->reachedAt($case, $key); @endphp
                                    <li class="flex items-center gap-1.5 {{ $reachedAt ? '' : 'opacity-50' }}">
                                        <flux:icon :name="$reachedAt ? 'check-circle' : 'clock'" variant="micro" class="size-3" />
                                        <span>{{ $label }}:</span>
                                        <span>{{ $reachedAt?->timezone(config('app.timezone'))->translatedFormat('d/m/Y H:i') ?? 'pendiente' }}</span>
                                    </li>
                                @endforeach
                            </ul>
                        </flux:card.body>

                        @if ($next)
                            <flux:card.footer>
                                <div class="flex justify-end">
                                    <flux:button wire:click="advance({{ $case->id }})" icon:trailing="arrow-right" size="xs" variant="ghost">
                                        {{ $config['stages'][$next] }}
                                    </flux:button>
                                </div>
                            </flux:card.footer>
                        @endif
                    </flux:card>
                @empty
                    <div class="rounded-lg border border-dashed border-zinc-200 px-3 py-6 text-center text-xs text-zinc-400 dark:border-zinc-700 dark:text-zinc-500">Sin registros en esta etapa</div>
                @endforelse

                @if ($this->cases->hasPages())
                    <flux:pagination :paginator="$this->cases" />
                @endif
            </div>
        </flux:card.body>
    </flux:card>
</div>
