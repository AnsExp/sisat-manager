@php
    /**
     * @var App\Models\Company $company
     * @var array{total: int, considered: int, diagnosed: int, undiagnosed: int, withdrawn: int, expiring: int} $stats
     */
    $coverage = $stats['considered'] > 0 ? round($stats['diagnosed'] / $stats['considered'] * 100) : 0;
    $coverageColor = match (true) {
        $coverage >= 80 => 'bg-emerald-500',
        $coverage >= 50 => 'bg-amber-500',
        default => 'bg-red-500',
    };
@endphp

<div class="space-y-6">

    <x-sisat-header :company="$company" :module="$module" :activity="$activity" />

    @php
        $indicators = [
            ['label' => 'Considerados', 'value' => $stats['considered'], 'icon' => 'users', 'color' => 'text-zinc-800 dark:text-white', 'iconColor' => 'text-zinc-400',
                'hint' => "De {$stats['total']} registrados" . ($stats['withdrawn'] > 0 ? " · {$stats['withdrawn']} " . ($stats['withdrawn'] === 1 ? 'retirado' : 'retirados') : '')],
            ['label' => 'Diagnosticados', 'value' => $stats['diagnosed'], 'icon' => 'check-badge', 'color' => 'text-emerald-600 dark:text-emerald-400', 'iconColor' => 'text-emerald-500',
                'hint' => 'Examen de hace menos de un año'],
            ['label' => 'Sin diagnosticar', 'value' => $stats['undiagnosed'], 'icon' => 'exclamation-circle', 'color' => 'text-red-600 dark:text-red-400', 'iconColor' => 'text-red-500',
                'hint' => 'Sin examen o con examen vencido'],
            ['label' => 'Por vencer', 'value' => $stats['expiring'], 'icon' => 'clock', 'color' => 'text-amber-600 dark:text-amber-400', 'iconColor' => 'text-amber-500',
                'hint' => 'Vence en los proximos 30 dias'],
        ];
    @endphp

    <flux:card class="p-0! overflow-hidden">
        <div class="grid grid-cols-2 divide-zinc-200 dark:divide-zinc-700 lg:grid-cols-4 lg:divide-x">
            @foreach ($indicators as $indicator)
                <div class="flex items-center gap-3 px-4 py-3" title="{{ $indicator['hint'] }}">
                    <flux:icon :icon="$indicator['icon']" variant="mini" class="size-5 shrink-0 {{ $indicator['iconColor'] }}" />
                    <div class="min-w-0">
                        <p class="text-xl font-bold leading-tight {{ $indicator['color'] }}">{{ $indicator['value'] }}</p>
                        <p class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ $indicator['label'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="flex items-center gap-3 border-t border-zinc-200 px-4 py-2.5 dark:border-zinc-700">
            <span class="shrink-0 text-xs text-zinc-500 dark:text-zinc-400">Cobertura</span>
            <div class="h-1.5 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700">
                <div class="h-full rounded-full transition-all {{ $coverageColor }}" style="width: {{ $coverage }}%"></div>
            </div>
            <span class="shrink-0 text-sm font-semibold text-zinc-800 dark:text-white">{{ $coverage }}%</span>
        </div>
    </flux:card>

    <livewire:pages::sisat.guidance-planning.physical-diagnosis.table :activity="$activity" :company="$company" />
    <livewire:pages::sisat.guidance-planning.physical-diagnosis.documents :activity="$activity" :company="$company" />
    <livewire:pages::sisat.guidance-planning.physical-diagnosis.store :activity="$activity" />

</div>
