<flux:card class="h-full" body="inset" variant="outline">
    <flux:card.body>
        <div class="flex h-full flex-col justify-between gap-6">
            <div class="flex items-start justify-between gap-3">
                <div class="space-y-1">
                    <flux:heading size="sm" level="2">Avance general</flux:heading>
                    <flux:text size="sm" class="text-zinc-500 dark:text-zinc-400">Promedio de cumplimiento</flux:text>
                </div>
                <flux:badge size="sm" :color="$badgeColor" inset="top bottom">
                    {{ $statusLabel }}
                </flux:badge>
            </div>

            <div class="space-y-3">
                <div class="flex items-baseline gap-1">
                    <flux:heading size="xl" class="font-mono tabular-nums tracking-tight">
                        {{ $formattedProgress }}
                    </flux:heading>
                    <flux:text class="text-zinc-500 dark:text-zinc-400">%</flux:text>
                </div>

                <div class="h-2.5 w-full overflow-hidden rounded-full bg-zinc-200 dark:bg-zinc-700"
                    role="progressbar" aria-label="Avance general" aria-valuemin="0" aria-valuemax="100"
                    aria-valuenow="{{ $clampedProgress }}">
                    <div class="h-full rounded-full {{ $barColor }}" style="width: {{ $clampedProgress }}%"></div>
                </div>
            </div>
        </div>
    </flux:card.body>
</flux:card>