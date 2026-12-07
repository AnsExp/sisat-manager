@php
    /**
     * @var App\Models\Company $company
     * @var App\Models\SisatModule $module
     * @var Illuminate\Support\Collection<int,App\Models\SisatActivity> $activities
     * @var array<int,float> $progress
     */
@endphp

<div>
    @if ($activities->isNotEmpty())
        {{-- search / matches / searching vienen del buscador en show.blade.php --}}
        <div x-data="{ open: false, names: @js($activities->pluck('name')) }"
            x-show="!searching || names.some(name => matches(name))" class="overflow-hidden rounded-lg border border-zinc-200 dark:border-zinc-700">
            {{-- Resumen del módulo --}}
            <button type="button" x-on:click="open = !open"
                class="flex w-full items-center gap-4 px-5 py-4 text-left transition hover:bg-zinc-50 dark:hover:bg-zinc-700/40">
                <div class="min-w-0 flex-1">
                    <div class="flex items-baseline justify-between gap-4">
                        <span class="truncate font-medium text-zinc-800 dark:text-white">{{ $module->name }}</span>
                        <span class="text-sm font-semibold tabular-nums text-zinc-800 dark:text-white">
                            {{ number_format($this->moduleProgress(), 1, ',', '.') }}%
                        </span>
                    </div>

                    <div class="mt-2.5 flex items-center gap-3">
                        {{-- Un segmento por actividad --}}
                        <div class="flex flex-1 gap-1">
                            @foreach ($activities as $activity)
                                @php $value = min(100, $progress[$activity->id]); @endphp
                                <div class="h-1.5 flex-1 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700"
                                    title="{{ $activity->name }}: {{ number_format($value, 1, ',', '.') }}%">
                                    <div @class([
                                        'h-full rounded-full',
                                        'bg-emerald-500' => $value >= 100,
                                        'bg-zinc-800 dark:bg-zinc-200' => $value < 100,
                                    ]) style="width: {{ $value }}%"></div>
                                </div>
                            @endforeach
                        </div>
                        <span class="whitespace-nowrap text-xs tabular-nums text-zinc-500 dark:text-zinc-400">
                            {{ $this->completedCount() }}/{{ $activities->count() }} completadas
                        </span>
                    </div>
                </div>

                <flux:icon name="chevron-down" variant="mini"
                    class="shrink-0 text-zinc-400 transition-transform duration-200" x-bind:class="(open || searching) && 'rotate-180'" />
            </button>

            {{-- Actividades --}}
            <div x-show="open || searching" x-collapse.duration.300ms style="display: none">
                <div class="divide-y divide-zinc-100 border-t border-zinc-200 dark:divide-zinc-700/60 dark:border-zinc-700">
                    @foreach ($activities as $activity)
                        @php $value = min(100, $progress[$activity->id]); @endphp
                        <a href="{{ route('sisat.activity', [$company, $module, $activity]) }}"
                            x-show="matches(@js($activity->name))" class="group flex items-center gap-3 px-5 py-3 transition hover:bg-zinc-50 dark:hover:bg-zinc-700/40">
                            @if ($value >= 100)
                                <flux:icon name="check-circle" variant="mini" class="shrink-0 text-emerald-500" />
                            @elseif ($value > 0)
                                <flux:icon name="clock" variant="mini" class="shrink-0 text-amber-500" />
                            @else
                                <span class="mx-0.5 size-4 shrink-0 rounded-full border-2 border-zinc-300 dark:border-zinc-600"></span>
                            @endif

                            <span class="min-w-0 flex-1 truncate text-sm text-zinc-700 dark:text-zinc-200">
                                {{ $activity->name }}
                            </span>

                            <div class="hidden w-28 sm:block">
                                <div class="h-1 overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700">
                                    <div @class([
                                        'h-full rounded-full',
                                        'bg-emerald-500' => $value >= 100,
                                        'bg-zinc-800 dark:bg-zinc-200' => $value < 100,
                                    ]) style="width: {{ $value }}%"></div>
                                </div>
                            </div>
                            <span class="w-12 text-right font-mono text-xs tabular-nums text-zinc-500">
                                {{ number_format($value, 1, ',', '.') }}%
                            </span>
                            <flux:icon name="chevron-right" variant="micro"
                                class="shrink-0 text-zinc-300 transition group-hover:translate-x-0.5 group-hover:text-zinc-500" />
                        </a>
                    @endforeach
                </div>
            </div>
        </div>
    @endif
</div>
